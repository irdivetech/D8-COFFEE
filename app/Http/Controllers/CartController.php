<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\StoreSetting;

class CartController extends Controller
{
    public function index()
    {
        $items = Cart::getItems();
        $subtotal = Cart::getSubtotal();
        $setting = StoreSetting::current();
        $calc = $setting->calculateBreakdown($subtotal);
        $count = Cart::getItemCount();
        $table = session('active_table', config('dneightt.default_table', 'LT1 OUTDOOR/003'));
        $customerName = session('customer_name', 'AFGAN');

        return view('customer.cart', [
            'items' => $items,
            'subtotal' => $subtotal,
            'taxAmount' => $calc['tax_amount'],
            'serviceAmount' => $calc['service_amount'],
            'total' => $calc['total'],
            'setting' => $setting,
            'count' => $count,
            'table' => $table,
            'customerName' => $customerName
        ]);
    }

    public function checkout()
    {
        $items = Cart::getItems();
        if (empty($items)) {
            return redirect()->route('menu');
        }

        $subtotal = Cart::getSubtotal();
        $setting = StoreSetting::current();
        $calc = $setting->calculateBreakdown($subtotal);
        $table = session('active_table', config('dneightt.default_table', 'LT1 OUTDOOR/003'));
        $customerName = session('customer_name', 'AFGAN');

        return view('customer.checkout', [
            'items' => $items,
            'subtotal' => $subtotal,
            'taxAmount' => $calc['tax_amount'],
            'serviceAmount' => $calc['service_amount'],
            'total' => $calc['total'],
            'setting' => $setting,
            'table' => $table,
            'customerName' => $customerName
        ]);
    }

    public function add(Request $request)
    {
        $productId = (int) $request->input('product_id', 0);
        $quantity = (int) $request->input('quantity', 1);
        $options = $request->input('options', []);
        $notes = trim($request->input('notes', ''));

        if ($productId > 0) {
            Cart::add($productId, $quantity, $options, $notes);
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'cartCount' => Cart::getItemCount(),
                'cartTotal' => Cart::getTotal()
            ]);
        }

        return redirect()->route('cart');
    }

    public function update(Request $request)
    {
        $itemId = $request->input('item_id', '');
        $quantity = (int) $request->input('quantity', 1);
        $notes = $request->has('notes') ? (string) $request->input('notes') : null;

        if ($itemId) {
            Cart::update($itemId, $quantity, $notes);
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'cartCount' => Cart::getItemCount(),
                'cartTotal' => Cart::getTotal()
            ]);
        }

        return redirect()->route('cart');
    }

    public function remove(Request $request)
    {
        $itemId = $request->input('item_id', '');
        if ($itemId) {
            Cart::remove($itemId);
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'cartCount' => Cart::getItemCount(),
                'cartTotal' => Cart::getTotal()
            ]);
        }

        return redirect()->route('cart');
    }
}
