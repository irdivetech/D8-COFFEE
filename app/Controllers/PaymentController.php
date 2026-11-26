<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Cart;
use App\Models\Order;
use App\Helpers\Url;
use App\Helpers\Format;

class PaymentController extends Controller
{
    public function select(): void
    {
        $items = Cart::getItems();
        if (empty($items)) {
            $this->redirect(Url::to('/menu'));
            return;
        }

        $total = Cart::getTotal();
        $table = Session::getTable();
        $customerName = Session::getCustomerName() ?? 'AFGAN';

        $this->view('customer.payment_select', [
            'total' => $total,
            'table' => $table,
            'customerName' => $customerName
        ]);
    }

    public function proceed(): void
    {
        $method = $_POST['payment_method'] ?? 'qris';
        $items = Cart::getItems();
        if (empty($items)) {
            $this->redirect(Url::to('/menu'));
            return;
        }

        $table = Session::getTable();
        $customerName = Session::getCustomerName() ?? 'AFGAN';
        $total = Cart::getTotal();

        // Create initial pending order
        $order = Order::create([
            'order_code' => Format::generateOrderCode(),
            'customer_name' => $customerName,
            'table' => $table,
            'items' => $items,
            'subtotal' => $total,
            'payment_method' => $method,
            'payment_status' => 'pending',
            'order_status' => 'confirmed'
        ]);

        // Cart is cleared after order creation
        Cart::clear();

        $this->redirect(Url::to('/payment/detail/' . $order['order_code']));
    }

    public function detail(string $code): void
    {
        $order = Order::find($code);
        if (!$order) {
            $this->redirect(Url::to('/menu'));
            return;
        }

        $this->view('customer.payment_detail', [
            'order' => $order
        ]);
    }

    public function simulate(string $code): void
    {
        $action = $_POST['action'] ?? 'success'; // success, failed, expired
        $order = Order::find($code);

        if (!$order) {
            $this->redirect(Url::to('/menu'));
            return;
        }

        if ($action === 'success') {
            Order::updateStatus($code, 'confirmed', 'paid');
            $this->redirect(Url::to('/payment/result/' . $code . '?status=success'));
        } elseif ($action === 'failed') {
            Order::updateStatus($code, 'confirmed', 'failed');
            $this->redirect(Url::to('/payment/result/' . $code . '?status=failed'));
        } elseif ($action === 'expired') {
            Order::updateStatus($code, 'confirmed', 'expired');
            $this->redirect(Url::to('/payment/result/' . $code . '?status=expired'));
        } else {
            $this->redirect(Url::to('/payment/detail/' . $code));
        }
    }

    public function result(string $code): void
    {
        $order = Order::find($code);
        if (!$order) {
            $this->redirect(Url::to('/menu'));
            return;
        }

        $status = $_GET['status'] ?? ($order['payment_status'] ?? 'success');

        $this->view('customer.payment_result', [
            'order' => $order,
            'status' => $status
        ]);
    }
}
