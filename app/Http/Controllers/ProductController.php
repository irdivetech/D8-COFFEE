<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Cart;

class ProductController extends Controller
{
    public function show(string $id)
    {
        $product = Product::with(['category', 'subcategory', 'optionsRelation'])->find((int) $id);
        if (!$product) {
            return redirect()->route('menu');
        }

        $table = session('active_table', config('dneightt.default_table', 'LT1 OUTDOOR/003'));
        $customerName = session('customer_name');
        $cartCount = Cart::getItemCount();
        $cartTotal = Cart::getTotal();

        return view('customer.product_detail', [
            'product' => $product,
            'table' => $table,
            'customerName' => $customerName,
            'cartCount' => $cartCount,
            'cartTotal' => $cartTotal
        ]);
    }
}
