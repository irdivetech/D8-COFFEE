<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\DiningTable;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\StoreSetting;
use App\Models\CashierShift;
use App\Helpers\Format;
use Illuminate\Support\Facades\DB;

class CashierController extends Controller
{
    private function getActiveShift(): ?CashierShift
    {
        return CashierShift::where('user_id', auth()->id())
            ->where('status', 'open')
            ->latest('id')
            ->first();
    }

    private function recordOrderToShift(?CashierShift $shift, Order $order): void
    {
        if (!$shift) {
            return;
        }

        if ($order->payment_method === 'cash') {
            $shift->cash_sales_total += (float) $order->total;
            $shift->expected_cash = (float) $shift->opening_cash + (float) $shift->cash_sales_total;
        } else {
            $shift->qris_sales_total += (float) $order->total;
        }
        $shift->total_orders += 1;
        $shift->save();
    }

    /**
     * Layar POS Kasir Utama (Direct Order Taking)
     */
    public function index(Request $request)
    {
        $categories = Category::with('subcategories')->orderBy('sort_order')->get();
        $selectedCat = $request->get('category', 'all');
        $search = trim($request->get('search', ''));

        $productQuery = Product::where('is_available', true)->with(['category', 'subcategory', 'optionsRelation']);

        if (!empty($search)) {
            $productQuery->where('name', 'like', "%{$search}%");
        } elseif ($selectedCat !== 'all') {
            $productQuery->whereHas('category', function ($q) use ($selectedCat) {
                $q->where('slug', $selectedCat)->orWhere('id', $selectedCat);
            });
        }

        $products = $productQuery->orderBy('category_id')->orderBy('name')->get();
        $tables = DiningTable::where('is_active', true)->orderBy('table_code')->get();
        $setting = StoreSetting::current();
        $activeShift = $this->getActiveShift();

        return view('cashier.pos', [
            'categories' => $categories,
            'selectedCat' => $selectedCat,
            'search' => $search,
            'products' => $products,
            'tables' => $tables,
            'setting' => $setting,
            'activeShift' => $activeShift,
        ]);
    }

    /**
     * Buka Shift Kasir (Modal Awal)
     */
    public function openShift(Request $request)
    {
        if ($this->getActiveShift()) {
            return redirect()->back()->with('error', 'Anda sudah memiliki shift yang sedang terbuka.');
        }

        $data = $request->validate([
            'opening_cash' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:255',
        ]);

        CashierShift::create([
            'user_id' => auth()->id(),
            'opening_cash' => (float) $data['opening_cash'],
            'cash_sales_total' => 0,
            'qris_sales_total' => 0,
            'expected_cash' => (float) $data['opening_cash'],
            'total_orders' => 0,
            'status' => 'open',
            'notes' => $data['notes'] ?? null,
            'opened_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Shift kasir dibuka dengan modal awal ' . Format::rupiah((float) $data['opening_cash']));
    }

    /**
     * Tutup Shift Kasir (Rekap & Selisih Laci)
     */
    public function closeShift(Request $request)
    {
        $shift = $this->getActiveShift();
        if (!$shift) {
            return redirect()->back()->with('error', 'Tidak ada shift aktif untuk ditutup.');
        }

        $data = $request->validate([
            'actual_cash' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:255',
        ]);

        $actualCash = (float) $data['actual_cash'];
        $expectedCash = (float) $shift->opening_cash + (float) $shift->cash_sales_total;
        $diff = $actualCash - $expectedCash;

        $shift->expected_cash = $expectedCash;
        $shift->actual_cash = $actualCash;
        $shift->cash_difference = $diff;
        $shift->status = 'closed';
        $shift->closed_at = now();
        if (!empty($data['notes'])) {
            $shift->notes = trim(($shift->notes ? $shift->notes . ' | ' : '') . $data['notes']);
        }
        $shift->save();

        return redirect()->back()->with('success', 'Shift kasir berhasil ditutup. Selisih kas: ' . Format::rupiah($diff));
    }

    /**
     * Submit Direct Order dari Kasir
     */
    public function submitDirectOrder(Request $request)
    {
        $data = $request->validate([
            'order_type' => 'required|in:dine_in,takeaway',
            'table_code' => 'nullable|string',
            'customer_name' => 'nullable|string',
            'payment_method' => 'required|in:cash,qris',
            'cash_received' => 'nullable|numeric',
            'items' => 'required|array|min:1',
        ]);

        $shift = $this->getActiveShift();
        if (!$shift) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Silakan Buka Shift terlebih dahulu sebelum melakukan transaksi.',
                ], 422);
            }
            return redirect()->back()->with('error', 'Silakan Buka Shift terlebih dahulu.');
        }

        $orderType = $data['order_type'];
        $tableCode = $orderType === 'dine_in' ? ($data['table_code'] ?? 'BAR COUNTER/001') : 'TAKEAWAY';
        $customerName = !empty(trim($data['customer_name'] ?? '')) ? trim($data['customer_name']) : 'Direct Guest';
        $paymentMethod = $data['payment_method'];

        $subtotal = 0;
        foreach ($data['items'] as $it) {
            $subtotal += ((float) $it['price']) * ((int) $it['qty']);
        }

        $calc = StoreSetting::current()->calculateBreakdown($subtotal);
        $taxAmount = $calc['tax_amount'];
        $serviceAmount = $calc['service_amount'];
        $total = $calc['total'];

        $cashReceived = (float) ($data['cash_received'] ?? $total);
        $change = max(0, $cashReceived - $total);

        $order = DB::transaction(function () use ($tableCode, $customerName, $paymentMethod, $subtotal, $taxAmount, $serviceAmount, $total, $shift, $data) {
            $order = Order::create([
                'order_code' => Format::generateOrderCode(),
                'customer_name' => $customerName,
                'delivery_table' => $tableCode,
                'previous_table' => null,
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'service_amount' => $serviceAmount,
                'total' => $total,
                'payment_method' => $paymentMethod,
                'payment_status' => 'paid',
                'order_status' => 'confirmed',
                'shift_id' => $shift->id,
                'paid_at' => now(),
            ]);

            foreach ($data['items'] as $it) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $it['id'] ?? null,
                    'product_name' => $it['name'],
                    'unit_price' => (float) $it['price'],
                    'quantity' => (int) $it['qty'],
                    'total_price' => ((float) $it['price']) * ((int) $it['qty']),
                    'selected_options' => $it['options'] ?? [],
                    'notes' => $it['notes'] ?? null,
                ]);
            }

            $this->recordOrderToShift($shift, $order);

            return $order;
        });

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'order_code' => $order->order_code,
                'total' => $total,
                'cash_received' => $cashReceived,
                'change' => $change,
                'print_url' => route('cashier.orders.print', $order->id),
            ]);
        }

        return redirect()->route('cashier.orders.print', $order->id)->with('success', 'Order created successfully.');
    }

    /**
     * Live Orders Monitor / Kitchen Display System (KDS)
     */
    public function orders(Request $request)
    {
        $status = $request->get('status', 'all');
        $query = Order::with('items')->orderBy('id', 'desc');

        if ($status === 'unpaid_cash') {
            $query->where('payment_method', 'cash')->where('payment_status', 'pending');
        } elseif ($status === 'active') {
            $query->whereIn('order_status', ['confirmed', 'preparing', 'ready', 'delivering']);
        } elseif ($status !== 'all') {
            $query->where('order_status', $status);
        }

        $orders = $query->paginate(15);
        $counts = [
            'all' => Order::count(),
            'unpaid_cash' => Order::where('payment_method', 'cash')->where('payment_status', 'pending')->count(),
            'confirmed' => Order::where('order_status', 'confirmed')->count(),
            'preparing' => Order::where('order_status', 'preparing')->count(),
            'ready' => Order::where('order_status', 'ready')->count(),
            'delivering' => Order::where('order_status', 'delivering')->count(),
            'completed' => Order::where('order_status', 'completed')->count(),
        ];

        return view('cashier.orders', [
            'orders' => $orders,
            'currentStatus' => $status,
            'counts' => $counts,
        ]);
    }

    /**
     * Konfirmasi Pembayaran Cash dari Tamu
     */
    public function confirmPayment(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $cashReceived = (float) $request->input('cash_received', $order->total);
        $change = max(0, $cashReceived - $order->total);
        $shift = $this->getActiveShift();

        $wasPending = ($order->payment_status !== 'paid');
        $order->payment_status = 'paid';
        $order->paid_at = now();
        if ($shift && !$order->shift_id) {
            $order->shift_id = $shift->id;
        }
        if ($order->order_status === 'pending') {
            $order->order_status = 'confirmed';
        }
        $order->save();

        if ($wasPending && $shift) {
            $this->recordOrderToShift($shift, $order);
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'change' => $change,
                'message' => 'Payment confirmed. Change: ' . Format::rupiah($change),
            ]);
        }

        return redirect()->back()->with('success', "Payment for order {$order->order_code} confirmed successfully. Change: " . Format::rupiah($change));
    }

    /**
     * Majukan status pesanan (Kitchen progression)
     */
    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $nextStatus = $request->input('order_status');

        $validStatuses = ['confirmed', 'preparing', 'ready', 'delivering', 'completed'];
        if (in_array($nextStatus, $validStatuses)) {
            $order->order_status = $nextStatus;
            $order->save();
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'new_status' => $nextStatus]);
        }

        return redirect()->back()->with('success', "Order {$order->order_code} status updated to " . strtoupper($nextStatus));
    }

    /**
     * Cetak Struk Nota Kasir (Thermal Receipt Preview)
     */
    public function printReceipt($id)
    {
        $order = Order::with('items')->findOrFail($id);
        $setting = StoreSetting::current();

        return view('cashier.receipt', [
            'order' => $order,
            'setting' => $setting,
        ]);
    }

    /**
     * Status Meja & Denah Meja Kasir
     */
    public function tables()
    {
        $tables = DiningTable::where('is_active', true)->orderBy('table_code')->get();

        $activeOrders = Order::whereIn('order_status', ['confirmed', 'preparing', 'ready', 'delivering'])
            ->with('items')
            ->get()
            ->groupBy('delivery_table');

        return view('cashier.tables', [
            'tables' => $tables,
            'activeOrders' => $activeOrders,
        ]);
    }
}
