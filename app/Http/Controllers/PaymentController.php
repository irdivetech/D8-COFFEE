<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Order;
use App\Models\StoreSetting;
use App\Helpers\Format;

class PaymentController extends Controller
{
    public function select()
    {
        $items = Cart::getItems();
        if (empty($items)) {
            return redirect()->route('menu');
        }

        $subtotal = Cart::getSubtotal();
        $calc = StoreSetting::current()->calculateBreakdown($subtotal);
        $table = session('active_table', config('dneightt.default_table', 'LT1 OUTDOOR/003'));
        $customerName = session('customer_name', 'AFGAN');

        return view('customer.payment_select', [
            'total' => $calc['total'],
            'table' => $table,
            'customerName' => $customerName
        ]);
    }

    public function proceed(Request $request)
    {
        $method = $request->input('payment_method', 'qris');
        $items = Cart::getItems();
        if (empty($items)) {
            return redirect()->route('menu');
        }

        $table = session('active_table', config('dneightt.default_table', 'LT1 OUTDOOR/003'));
        $customerName = session('customer_name', 'AFGAN');
        $subtotal = Cart::getSubtotal();
        $calc = StoreSetting::current()->calculateBreakdown($subtotal);

        // Create independent transaction order in MySQL
        $order = Order::createWithItems([
            'order_code' => Format::generateOrderCode(),
            'customer_name' => $customerName,
            'delivery_table' => $table,
            'subtotal' => $calc['subtotal'],
            'tax_amount' => $calc['tax_amount'],
            'service_amount' => $calc['service_amount'],
            'total' => $calc['total'],
            'payment_method' => $method,
            'payment_status' => 'pending',
            'order_status' => 'confirmed'
        ], $items);

        Cart::clear();

        return redirect()->route('payment.detail', ['code' => $order->order_code]);
    }

    public function detail($code)
    {
        $order = Order::find($code);
        if (!$order) {
            return redirect()->route('menu');
        }

        return view('customer.payment_detail', [
            'order' => $order
        ]);
    }

    public function simulate(Request $request, $code)
    {
        $action = $request->input('action', 'success');
        $order = Order::find($code);

        if (!$order) {
            return redirect()->route('menu');
        }

        if ($action === 'success') {
            Order::updateStatus($code, 'confirmed', 'paid');
            return redirect()->route('payment.result', ['code' => $code, 'status' => 'success']);
        } elseif ($action === 'failed') {
            Order::updateStatus($code, 'confirmed', 'failed');
            return redirect()->route('payment.result', ['code' => $code, 'status' => 'failed']);
        } elseif ($action === 'expired') {
            Order::updateStatus($code, 'confirmed', 'expired');
            return redirect()->route('payment.result', ['code' => $code, 'status' => 'expired']);
        }

        return redirect()->route('payment.detail', ['code' => $code]);
    }

    public function result(Request $request, $code)
    {
        $order = Order::find($code);
        if (!$order) {
            return redirect()->route('menu');
        }

        $status = $request->get('status', 'success');

        return view('customer.payment_result', [
            'order' => $order,
            'status' => $status
        ]);
    }
}
