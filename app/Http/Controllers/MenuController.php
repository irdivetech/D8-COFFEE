<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Cart;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        if ($request->has('table')) {
            session(['active_table' => trim($request->get('table'))]);
        }

        $category = strtoupper($request->get('category', 'BEVERAGES'));
        $subcategory = $request->get('subcategory', ($category === 'BEVERAGES' ? 'classic' : null));
        $search = trim($request->get('search', ''));

        if (!empty($search)) {
            $products = Product::search($search);
        } else {
            $products = Product::getByCategory($category, $subcategory);
        }

        $table = session('active_table', config('dneightt.default_table', 'LT1 OUTDOOR/003'));
        $customerName = session('customer_name');
        $previousName = session('previous_customer_name', $customerName ?? 'AFGAN');

        $showWelcomeModal = (empty($customerName) && !session()->has('modal_dismissed')) || $request->has('welcome');

        $cartCount = Cart::getItemCount();
        $cartTotal = Cart::getTotal();
        $cartItems = Cart::getItems();

        return view('customer.menu', [
            'category' => $category,
            'subcategory' => $subcategory,
            'search' => $search,
            'products' => $products,
            'table' => $table,
            'customerName' => $customerName,
            'previousName' => $previousName,
            'showWelcomeModal' => $showWelcomeModal,
            'cartCount' => $cartCount,
            'cartTotal' => $cartTotal,
            'cartItems' => $cartItems
        ]);
    }

    public function dismissModal()
    {
        session(['modal_dismissed' => true]);
        return response()->json(['success' => true]);
    }
}
