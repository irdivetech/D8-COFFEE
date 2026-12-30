<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductOption;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\DiningTable;
use App\Models\CashierShift;
use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    /**
     * 1. Executive Dashboard & Analytics
     */
    public function dashboard()
    {
        $today = now()->format('Y-m-d');
        $thisMonth = now()->format('Y-m');

        $todayRevenue = Order::whereDate('created_at', $today)->where('payment_status', 'paid')->sum('total');
        $todayOrdersCount = Order::whereDate('created_at', $today)->count();

        $monthRevenue = Order::where('created_at', 'like', "{$thisMonth}%")->where('payment_status', 'paid')->sum('total');
        $monthOrdersCount = Order::where('created_at', 'like', "{$thisMonth}%")->count();

        $totalRevenueAll = Order::where('payment_status', 'paid')->sum('total');
        $totalOrdersAll = Order::count();

        $qrisTotal = Order::where('payment_method', 'qris')->where('payment_status', 'paid')->sum('total');
        $cashTotal = Order::where('payment_method', 'cash')->where('payment_status', 'paid')->sum('total');

        $openShiftsCount = CashierShift::where('status', 'open')->count();
        $activeProductsCount = Product::where('is_available', true)->count();
        $totalProductsCount = Product::count();

        // 7-Day Revenue Trend
        $dailyTrend = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = now()->subDays($i);
            $rev = (float) Order::whereDate('created_at', $d->format('Y-m-d'))
                ->where('payment_status', 'paid')
                ->sum('total');
            $dailyTrend[] = [
                'label' => $d->format('d M'),
                'revenue' => $rev,
            ];
        }
        $maxTrendRevenue = max(1, collect($dailyTrend)->max('revenue'));

        $topProducts = OrderItem::select('product_name', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(total_price) as total_sales'))
            ->groupBy('product_name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        $recentOrders = Order::with('items')->orderBy('id', 'desc')->limit(8)->get();

        return view('admin.dashboard', [
            'pageTitle' => 'Dashboard Analytics',
            'todayRevenue' => $todayRevenue,
            'todayOrdersCount' => $todayOrdersCount,
            'monthRevenue' => $monthRevenue,
            'monthOrdersCount' => $monthOrdersCount,
            'totalRevenueAll' => $totalRevenueAll,
            'totalOrdersAll' => $totalOrdersAll,
            'qrisTotal' => $qrisTotal,
            'cashTotal' => $cashTotal,
            'openShiftsCount' => $openShiftsCount,
            'activeProductsCount' => $activeProductsCount,
            'totalProductsCount' => $totalProductsCount,
            'dailyTrend' => $dailyTrend,
            'maxTrendRevenue' => $maxTrendRevenue,
            'topProducts' => $topProducts,
            'recentOrders' => $recentOrders,
        ]);
    }

    /**
     * 2. Master Menu Management & Custom Options
     */
    public function menu(Request $request)
    {
        $categories = Category::orderBy('sort_order')->get();
        $subcategories = Subcategory::orderBy('sort_order')->get();

        $selectedCat = $request->get('category', 'all');
        $search = trim($request->get('search', ''));

        $query = Product::with(['category', 'subcategory', 'optionsRelation']);
        if ($selectedCat !== 'all') {
            $query->where('category_id', $selectedCat);
        }
        if (!empty($search)) {
            $query->where('name', 'like', "%{$search}%");
        }

        $products = $query->orderBy('category_id')->orderBy('name')->get();

        return view('admin.menu', [
            'pageTitle' => 'Master Menu & Opsi',
            'products' => $products,
            'categories' => $categories,
            'subcategories' => $subcategories,
            'selectedCat' => $selectedCat,
            'search' => $search,
        ]);
    }

    public function storeProduct(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:subcategories,id',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'badge' => 'nullable|string|max:40',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = 'products/cappuccino.jpg';
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = Str::slug($data['name']) . '-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('assets/images/products'), $filename);
            $imagePath = 'products/' . $filename;
        }

        Product::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']) . '-' . time(),
            'category_id' => $data['category_id'],
            'subcategory_id' => $data['subcategory_id'] ?? null,
            'price' => $data['price'],
            'description' => $data['description'] ?? null,
            'badge' => $data['badge'] ?? null,
            'image' => $imagePath,
            'is_available' => true,
        ]);

        return redirect()->route('admin.menu')->with('success', "Produk baru '{$data['name']}' berhasil ditambahkan.");
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:subcategories,id',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'badge' => 'nullable|string|max:40',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = Str::slug($data['name']) . '-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('assets/images/products'), $filename);
            $product->image = 'products/' . $filename;
        }

        $product->name = $data['name'];
        $product->category_id = $data['category_id'];
        $product->subcategory_id = $data['subcategory_id'] ?? null;
        $product->price = $data['price'];
        $product->description = $data['description'] ?? null;
        $product->badge = $data['badge'] ?? null;
        $product->save();

        return redirect()->route('admin.menu')->with('success', "Produk '{$product->name}' berhasil diperbarui.");
    }

    public function toggleProduct($id)
    {
        $product = Product::findOrFail($id);
        $product->is_available = !$product->is_available;
        $product->save();

        return redirect()->back()->with('success', "Status '{$product->name}' diubah menjadi: " . ($product->is_available ? 'Tersedia' : 'Habis / Sold Out'));
    }

    public function deleteProduct($id)
    {
        $product = Product::findOrFail($id);
        $name = $product->name;
        $product->delete();

        return redirect()->route('admin.menu')->with('success', "Produk '{$name}' berhasil dihapus.");
    }

    public function storeProductOption(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $data = $request->validate([
            'option_type' => 'required|string|max:40',
            'option_name' => 'required|string|max:80',
            'extra_price' => 'nullable|numeric|min:0',
        ]);

        ProductOption::create([
            'product_id' => $product->id,
            'option_type' => strtolower($data['option_type']),
            'option_name' => $data['option_name'],
            'extra_price' => $data['extra_price'] ?? 0,
            'is_default' => false,
        ]);

        return redirect()->back()->with('success', "Opsi '{$data['option_name']}' ditambahkan ke {$product->name}.");
    }

    public function deleteProductOption($optionId)
    {
        $opt = ProductOption::findOrFail($optionId);
        $opt->delete();

        return redirect()->back()->with('success', 'Opsi kustomisasi berhasil dihapus.');
    }

    /**
     * 3. Categories & Subcategories Management
     */
    public function categories()
    {
        $categories = Category::with(['subcategories' => function ($q) {
            $q->withCount('products');
        }])->withCount('products')->orderBy('sort_order')->get();

        return view('admin.categories', [
            'pageTitle' => 'Kategori & Subkategori',
            'categories' => $categories,
        ]);
    }

    public function storeSubcategory(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:60',
            'icon_svg' => 'nullable|string|max:60',
        ]);

        Subcategory::create([
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'slug' => Str::slug($data['name'], '_'),
            'icon_svg' => $data['icon_svg'] ?: 'cat_classic.svg',
            'sort_order' => Subcategory::max('sort_order') + 1,
        ]);

        return redirect()->route('admin.categories')->with('success', "Subkategori '{$data['name']}' berhasil ditambahkan.");
    }

    public function deleteSubcategory($id)
    {
        $sub = Subcategory::findOrFail($id);
        $sub->delete();

        return redirect()->route('admin.categories')->with('success', 'Subkategori berhasil dihapus.');
    }

    /**
     * 4. Master Tables & Real Scannable QR Code
     */
    public function tables()
    {
        $tables = DiningTable::orderBy('table_code')->get();

        return view('admin.tables', [
            'pageTitle' => 'Master Meja & QR Code',
            'tables' => $tables,
        ]);
    }

    public function storeTable(Request $request)
    {
        $data = $request->validate([
            'table_code' => 'required|string|unique:dining_tables,table_code',
            'area' => 'required|string|max:60',
        ]);

        DiningTable::create([
            'table_code' => strtoupper(trim($data['table_code'])),
            'area' => strtoupper(trim($data['area'])),
            'qr_slug' => Str::slug($data['table_code']),
            'is_active' => true,
        ]);

        return redirect()->route('admin.tables')->with('success', "Meja '{$data['table_code']}' berhasil ditambahkan.");
    }

    public function toggleTable($id)
    {
        $table = DiningTable::findOrFail($id);
        $table->is_active = !$table->is_active;
        $table->save();

        return redirect()->route('admin.tables')->with('success', "Meja '{$table->table_code}' sekarang " . ($table->is_active ? 'Aktif' : 'Nonaktif') . '.');
    }

    public function deleteTable($id)
    {
        $table = DiningTable::findOrFail($id);
        $table->delete();

        return redirect()->route('admin.tables')->with('success', 'Meja berhasil dihapus.');
    }

    public function printTableQr($id)
    {
        $table = DiningTable::findOrFail($id);
        $qrUrl = url('/menu?table=' . urlencode($table->table_code));

        return view('admin.print_table_qr', [
            'table' => $table,
            'qrUrl' => $qrUrl,
        ]);
    }

    /**
     * 5. Sales Reports & Cashier Shift Audit
     */
    public function reports(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        $paymentMethod = $request->get('payment_method', 'all');
        $tab = $request->get('tab', 'transactions');

        $query = Order::whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->with('items')
            ->orderBy('id', 'desc');

        if ($paymentMethod !== 'all') {
            $query->where('payment_method', $paymentMethod);
        }

        $orders = $query->paginate(20);

        $statQuery = Order::whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate);
        if ($paymentMethod !== 'all') {
            $statQuery->where('payment_method', $paymentMethod);
        }

        $filteredTotalRevenue = (clone $statQuery)->where('payment_status', 'paid')->sum('total');
        $filteredTotalTax = (clone $statQuery)->where('payment_status', 'paid')->sum('tax_amount');
        $filteredTotalOrders = (clone $statQuery)->count();
        $filteredPaidOrders = (clone $statQuery)->where('payment_status', 'paid')->count();

        $shifts = CashierShift::with('user')->orderBy('id', 'desc')->paginate(15, ['*'], 'shift_page');

        return view('admin.reports', [
            'pageTitle' => 'Laporan Keuangan & Audit Shift',
            'orders' => $orders,
            'shifts' => $shifts,
            'tab' => $tab,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'paymentMethod' => $paymentMethod,
            'filteredTotalRevenue' => $filteredTotalRevenue,
            'filteredTotalTax' => $filteredTotalTax,
            'filteredTotalOrders' => $filteredTotalOrders,
            'filteredPaidOrders' => $filteredPaidOrders,
        ]);
    }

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

        $columns = ['Order Code', 'Date', 'Customer Name', 'Table', 'Subtotal', 'Tax', 'Service', 'Total', 'Payment Method', 'Payment Status', 'Order Status'];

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
                    $o->tax_amount ?? 0,
                    $o->service_amount ?? 0,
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

    /**
     * 6. Staff / Cashier Account Management
     */
    public function staff()
    {
        $users = User::orderBy('role')->orderBy('name')->get();

        return view('admin.staff', [
            'pageTitle' => 'Kelola Staff & Kasir',
            'users' => $users,
        ]);
    }

    public function storeStaff(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:admin,cashier',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'is_active' => true,
            'password' => Hash::make($data['password']),
        ]);

        return redirect()->route('admin.staff')->with('success', "Akun staff '{$data['name']}' berhasil dibuat.");
    }

    public function toggleStaff($id)
    {
        $user = User::findOrFail($id);
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $user->is_active = !$user->is_active;
        $user->save();

        return redirect()->route('admin.staff')->with('success', "Status akun '{$user->name}' diperbarui.");
    }

    public function resetStaffPassword(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $data = $request->validate([
            'password' => 'required|string|min:6',
        ]);

        $user->password = Hash::make($data['password']);
        $user->save();

        return redirect()->route('admin.staff')->with('success', "Password untuk '{$user->name}' berhasil direset.");
    }

    /**
     * 7. Store & Custom Tax Settings
     */
    public function settings()
    {
        $setting = StoreSetting::current();

        return view('admin.settings', [
            'pageTitle' => 'Pengaturan Toko & Pajak',
            'setting' => $setting,
        ]);
    }

    public function updateSettings(Request $request)
    {
        $data = $request->validate([
            'store_name' => 'required|string|max:100',
            'store_tagline' => 'nullable|string|max:120',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:40',
            'wifi_info' => 'nullable|string|max:100',
            'receipt_footer' => 'nullable|string|max:200',
            'tax_label' => 'required|string|max:30',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'service_rate' => 'required|numeric|min:0|max:100',
        ]);

        $setting = StoreSetting::current();
        $setting->update([
            'store_name' => $data['store_name'],
            'store_tagline' => $data['store_tagline'] ?? '',
            'address' => $data['address'] ?? '',
            'phone' => $data['phone'] ?? '',
            'wifi_info' => $data['wifi_info'] ?? '',
            'receipt_footer' => $data['receipt_footer'] ?? '',
            'tax_enabled' => $request->boolean('tax_enabled'),
            'tax_label' => $data['tax_label'],
            'tax_rate' => $data['tax_rate'],
            'service_enabled' => $request->boolean('service_enabled'),
            'service_rate' => $data['service_rate'],
        ]);

        return redirect()->route('admin.settings')->with('success', 'Pengaturan toko, struk, dan pajak khusus berhasil disimpan.');
    }
}
