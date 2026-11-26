<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Product;
use App\Models\Cart;
use App\Helpers\Url;

class ProductController extends Controller
{
    public function show(string $id): void
    {
        $product = Product::find((int) $id);
        if (!$product) {
            $this->redirect(Url::to('/menu'));
            return;
        }

        $table = Session::getTable();
        $customerName = Session::getCustomerName();
        $cartCount = Cart::getItemCount();
        $cartTotal = Cart::getTotal();

        $this->view('customer.product_detail', [
            'product' => $product,
            'table' => $table,
            'customerName' => $customerName,
            'cartCount' => $cartCount,
            'cartTotal' => $cartTotal
        ]);
    }
}
