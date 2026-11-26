<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Cart;
use App\Helpers\Url;

class CartController extends Controller
{
    public function index(): void
    {
        $items = Cart::getItems();
        $total = Cart::getTotal();
        $count = Cart::getItemCount();
        $table = Session::getTable();
        $customerName = Session::getCustomerName() ?? 'AFGAN';

        $this->view('customer.cart', [
            'items' => $items,
            'total' => $total,
            'count' => $count,
            'table' => $table,
            'customerName' => $customerName
        ]);
    }

    public function checkout(): void
    {
        $items = Cart::getItems();
        if (empty($items)) {
            $this->redirect(Url::to('/menu'));
            return;
        }

        $total = Cart::getTotal();
        $table = Session::getTable();
        $customerName = Session::getCustomerName() ?? 'AFGAN';

        $this->view('customer.checkout', [
            'items' => $items,
            'total' => $total,
            'table' => $table,
            'customerName' => $customerName
        ]);
    }

    public function add(): void
    {
        $productId = (int) ($_POST['product_id'] ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 1);
        $options = $_POST['options'] ?? [];
        $notes = trim($_POST['notes'] ?? '');

        if ($productId > 0) {
            Cart::add($productId, $quantity, $options, $notes);
        }

        if (isset($_POST['ajax'])) {
            $this->json([
                'success' => true,
                'cartCount' => Cart::getItemCount(),
                'cartTotal' => Cart::getTotal()
            ]);
            return;
        }

        $this->redirect(Url::to('/cart'));
    }

    public function update(): void
    {
        $itemId = $_POST['item_id'] ?? '';
        $quantity = (int) ($_POST['quantity'] ?? 1);
        $notes = isset($_POST['notes']) ? (string) $_POST['notes'] : null;

        if ($itemId) {
            Cart::update($itemId, $quantity, $notes);
        }

        if (isset($_POST['ajax'])) {
            $this->json([
                'success' => true,
                'cartCount' => Cart::getItemCount(),
                'cartTotal' => Cart::getTotal()
            ]);
            return;
        }

        $this->redirect(Url::to('/cart'));
    }

    public function remove(): void
    {
        $itemId = $_POST['item_id'] ?? '';
        if ($itemId) {
            Cart::remove($itemId);
        }

        if (isset($_POST['ajax'])) {
            $this->json([
                'success' => true,
                'cartCount' => Cart::getItemCount(),
                'cartTotal' => Cart::getTotal()
            ]);
            return;
        }

        $this->redirect(Url::to('/cart'));
    }
}
