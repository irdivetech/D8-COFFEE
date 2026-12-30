<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\DiningTable;
use App\Helpers\Format;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OwnerController extends Controller
{
    /**
     * Executive Dashboard & Analytics
     */
    public function dashboard()
    {
        $today = now()->format('Y-m-d');
        $thisMonth = now()->format('Y-m');

        // Revenue metrics
        $todayRevenue = Order::whereDate('created_at', $today)->where('payment_status', 'paid')->sum('total');
        $todayOrdersCount = Order::whereDate('created_at', $today)->count();

        $monthRevenue = Order::where('created_at', 'like', "{$thisMonth}%")->where('payment_status', 'paid')->sum('total');
        $monthOrdersCount = Order::where('created_at', 'like', "{$thisMonth}%")->count();

        $totalRevenueAll = Order::where('payment_status', 'paid')->sum('total');
        $totalOrdersAll = Order::count();

        // Payment breakdown
        $qrisTotal = Order::where('payment_method', 'qris')->where('payment_status', 'paid')->sum('total');
        $cashTotal = Order::where('payment_method', 'cash')->where('payment_status', 'paid')->sum('total');

        // Top Selling Products
        $topProducts = OrderItem::select('product_name', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(total_price) as total_sales'))
            ->groupBy('product_name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        // Recent orders
        $recentOrders = Order::with('items')->orderBy('id', 'desc')->limit(8)->get();

        return view('owner.dashboard', [
            'todayRevenue' => $todayRevenue,
            'todayOrdersCount' => $todayOrdersCount,
            'monthRevenue' => $monthRevenue,
            'monthOrdersCount' => $monthOrdersCount,
            'totalRevenueAll' => $totalRevenueAll,
            'totalOrdersAll' => $totalOrdersAll,
            'qrisTotal' => $qrisTotal,
            'cashTotal' => $cashTotal,
            'topProducts' => $topProducts,
            'recentOrders' => $recentOrders,
        ]);
    }

    /**
     * Master Menu Management
     */
    public function menu(Request $request)
    {
        $categories = Category::all();
        $subcategories = Subcategory::all();
        $products = Product::with(['category', 'subcategory'])->orderBy('category_id')->orderBy('name')->get();

        return view('owner.menu', [
            'products' => $products,
            'categories' => $categories,
            'subcategories' => $subcategories,
        ]);
    }

    /**
     * Toggle Product Availability
     */
    public function toggleProduct($id)
    {
        $product = Product::findOrFail($id);
        $product->is_available = !$product->is_available;
        $product->save();

        return redirect()->back()->with('success', "Status produk '{$product->name}' diperbarui menjadi: " . ($product->is_available ? 'Tersedia' : 'Habis / Sold Out'));
    }

    /**
     * Store New Product
     */
    public function storeProduct(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:subcategories,id',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'badge' => 'nullable|string',
        ]);

        $data['slug'] = Str::slug($data['name']) . '-' . time();
        $data['is_available'] = true;
        $data['image'] = 'products/cappuccino.jpg'; // Default fallback

        Product::create($data);

        return redirect()->route('owner.menu')->with('success', "Produk baru '{$data['name']}' berhasil ditambahkan ke menu.");
    }

    /**
     * Master Tables & Printable QR Code Generator
     */
    public function tables()
    {
        $tables = DiningTable::orderBy('table_code')->get();
        return view('owner.tables', ['tables' => $tables]);
    }

    /**
     * Store New Dining Table
     */
    public function storeTable(Request $request)
    {
        $data = $request->validate([
            'table_code' => 'required|string|unique:dining_tables,table_code',
            'area' => 'required|string',
        ]);

        $data['qr_slug'] = Str::slug($data['table_code']);
        $data['is_active'] = true;

        DiningTable::create($data);

        return redirect()->back()->with('success', "Meja '{$data['table_code']}' berhasil ditambahkan.");
    }

    /**
     * Printable QR Code Sheet for a Table
     */
    public function printTableQr($id)
    {
        $table = DiningTable::findOrFail($id);
        $qrUrl = url('/menu?table=' . urlencode($table->table_code));

        return view('owner.print_table_qr', [
            'table' => $table,
            'qrUrl' => $qrUrl,
        ]);
    }

    /**
     * Financial & Sales Reports with Date Filtering
     */
    public function reports(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        $paymentMethod = $request->get('payment_method', 'all');

        $query = Order::whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->with('items')
            ->orderBy('id', 'desc');

        if ($paymentMethod !== 'all') {
            $query->where('payment_method', $paymentMethod);
        }

        $orders = $query->paginate(20);

        // Aggregate statistics for the filtered range
        $statQuery = Order::whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate);
        if ($paymentMethod !== 'all') {
            $statQuery->where('payment_method', $paymentMethod);
        }

        $filteredTotalRevenue = (clone $statQuery)->where('payment_status', 'paid')->sum('total');
        $filteredTotalOrders = (clone $statQuery)->count();
        $filteredPaidOrders = (clone $statQuery)->where('payment_status', 'paid')->count();

        return view('owner.reports', [
            'orders' => $orders,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'paymentMethod' => $paymentMethod,
            'filteredTotalRevenue' => $filteredTotalRevenue,
            'filteredTotalOrders' => $filteredTotalOrders,
            'filteredPaidOrders' => $filteredPaidOrders,
        ]);
    }

    /**
     * Export Reports to CSV
     */
    public function exportCsv(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));

        $orders = Order::whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->orderBy('id', 'desc')
            ->get();

        $filename = "dneightt_sales_{$startDate}_to_{$endDate}.csv";
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename={$filename}",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $columns = ['Order Code', 'Date', 'Customer Name', 'Table', 'Subtotal', 'Total', 'Payment Method', 'Payment Status', 'Order Status'];

        $callback = function () use ($orders, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($orders as $o) {
                fputcsv($file, [
                    $o->order_code,
                    $o->created_at ? $o->created_at->format('Y-m-d H:i:s') : '',
                    $o->customer_name,
                    $o->delivery_table,
                    $o->subtotal,
                    $o->total,
                    $o->payment_method,
                    $o->payment_status,
                    $o->order_status,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
