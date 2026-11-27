<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        if ($request->has('table')) {
            session(['active_table' => trim($request->get('table'))]);
        }

        if (!session()->has('splash_seen')) {
            session(['splash_seen' => true]);
            return view('customer.splash', ['pageClass' => 'splash']);
        }

        return redirect()->route('home', $request->all());
    }

    public function splash()
    {
        return view('customer.splash', ['pageClass' => 'splash']);
    }

    public function home(Request $request)
    {
        if ($request->has('table')) {
            session(['active_table' => trim($request->get('table'))]);
        }

        $table = session('active_table', config('dneightt.default_table', 'LT1 OUTDOOR/003'));
        $customerName = session('customer_name');

        return view('customer.home', [
            'table' => $table,
            'customerName' => $customerName,
            'pageClass' => 'home'
        ]);
    }

    public function saveCustomer(Request $request)
    {
        $name = trim($request->input('customer_name', ''));
        $table = trim($request->input('table', ''));

        if (!empty($name)) {
            $prev = session('customer_name');
            if ($prev) {
                session(['previous_customer_name' => $prev]);
            }
            session(['customer_name' => $name]);
        }

        if (!empty($table)) {
            session(['active_table' => $table]);
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'name' => session('customer_name'),
                'table' => session('active_table')
            ]);
        }

        return redirect()->route('menu');
    }

    public function myOrders(Request $request)
    {
        $orders = Order::allForGuest();
        $searchCode = trim($request->get('code', ''));
        $searchedOrder = null;
        if ($searchCode) {
            $searchedOrder = Order::find($searchCode);
        }

        return view('customer.my_orders', [
            'orders' => $orders,
            'searchCode' => $searchCode,
            'searchedOrder' => $searchedOrder,
            'table' => session('active_table', config('dneightt.default_table', 'LT1 OUTDOOR/003'))
        ]);
    }
}
