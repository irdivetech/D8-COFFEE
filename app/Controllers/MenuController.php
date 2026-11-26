<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Product;
use App\Models\Cart;

class MenuController extends Controller
{
    public function index(): void
    {
        $category = strtoupper($_GET['category'] ?? 'BEVERAGES');
        $subcategory = $_GET['subcategory'] ?? ($category === 'BEVERAGES' ? 'classic' : null);
        $search = trim($_GET['search'] ?? '');

        if (!empty($search)) {
            $products = Product::search($search);
        } else {
            $products = Product::getByCategory($category, $subcategory);
        }

        $table = Session::getTable();
        $customerName = Session::getCustomerName();
        $previousName = Session::getPreviousCustomerName();

        // Welcome modal triggers if customer name is not yet provided or explicitly opened
        $showWelcomeModal = (empty($customerName) && !isset($_SESSION['modal_dismissed'])) || isset($_GET['welcome']);

        $cartCount = Cart::getItemCount();
        $cartTotal = Cart::getTotal();

        $this->view('customer.menu', [
            'category' => $category,
            'subcategory' => $subcategory,
            'search' => $search,
            'products' => $products,
            'table' => $table,
            'customerName' => $customerName,
            'previousName' => $previousName,
            'showWelcomeModal' => $showWelcomeModal,
            'cartCount' => $cartCount,
            'cartTotal' => $cartTotal
        ]);
    }

    public function dismissModal(): void
    {
        Session::start();
        $_SESSION['modal_dismissed'] = true;
        $this->json(['success' => true]);
    }
}
