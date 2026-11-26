<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Order;
use App\Helpers\Url;

class OrderController extends Controller
{
    public function track(string $code): void
    {
        $order = Order::find($code);
        if (!$order) {
            $this->redirect(Url::to('/menu'));
            return;
        }

        $this->view('customer.order_track', [
            'order' => $order
        ]);
    }

    public function advanceStage(string $code): void
    {
        $order = Order::find($code);
        if (!$order) {
            $this->redirect(Url::to('/menu'));
            return;
        }

        $stages = ['confirmed', 'preparing', 'ready', 'delivering', 'completed'];
        $current = $order['order_status'];
        $idx = array_search($current, $stages);
        $next = ($idx !== false && isset($stages[$idx + 1])) ? $stages[$idx + 1] : 'completed';

        Order::updateStatus($code, $next, $order['payment_status']);

        if ($next === 'completed') {
            $this->redirect(Url::to('/order/completed/' . $code));
            return;
        }

        $this->redirect(Url::to('/order/track/' . $code));
    }

    public function changeTable(string $code): void
    {
        $order = Order::find($code);
        if (!$order) {
            $this->redirect(Url::to('/menu'));
            return;
        }

        $this->view('customer.change_table', [
            'order' => $order
        ]);
    }

    public function updateTable(string $code): void
    {
        $order = Order::find($code);
        if (!$order) {
            $this->redirect(Url::to('/menu'));
            return;
        }

        $newTable = trim($_POST['new_table'] ?? '');
        if (!empty($newTable)) {
            // Update this order ONLY!
            Order::changeTable($code, $newTable);
        }

        $this->redirect(Url::to('/order/track/' . $code . '?table_changed=1'));
    }

    public function completed(string $code): void
    {
        $order = Order::find($code);
        if (!$order) {
            $this->redirect(Url::to('/menu'));
            return;
        }

        $this->view('customer.order_completed', [
            'order' => $order
        ]);
    }
}
