<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function track($code)
    {
        $order = Order::find($code);
        if (!$order) {
            return redirect()->route('menu');
        }

        return view('customer.order_track', [
            'order' => $order
        ]);
    }

    public function advanceStage($code)
    {
        $order = Order::find($code);
        if (!$order) {
            return redirect()->route('menu');
        }

        $stages = ['confirmed', 'preparing', 'ready', 'delivering', 'completed'];
        $current = $order['order_status'];
        $idx = array_search($current, $stages);
        $next = ($idx !== false && isset($stages[$idx + 1])) ? $stages[$idx + 1] : 'completed';

        Order::updateStatus($code, $next, $order['payment_status']);

        if ($next === 'completed') {
            return redirect()->route('order.completed', ['code' => $code]);
        }

        return redirect()->route('order.track', ['code' => $code]);
    }

    public function changeTable($code)
    {
        $order = Order::find($code);
        if (!$order) {
            return redirect()->route('menu');
        }

        return view('customer.change_table', [
            'order' => $order
        ]);
    }

    public function updateTable(Request $request, $code)
    {
        $order = Order::find($code);
        if (!$order) {
            return redirect()->route('menu');
        }

        $newTable = trim($request->input('new_table', ''));
        if (!empty($newTable)) {
            Order::changeTable($code, $newTable);
        }

        return redirect()->route('order.track', ['code' => $code, 'table_changed' => 1]);
    }

    public function completed($code)
    {
        $order = Order::find($code);
        if (!$order) {
            return redirect()->route('menu');
        }

        return view('customer.order_completed', [
            'order' => $order
        ]);
    }
}
