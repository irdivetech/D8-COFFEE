<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Helpers\Url;
use App\Models\Order;

class HomeController extends Controller
{
    public function index(): void
    {
        // Table parameter handling
        if (isset($_GET['table'])) {
            Session::setTable($_GET['table']);
        }

        // Show splash screen on initial landing
        if (!isset($_SESSION['splash_seen'])) {
            $_SESSION['splash_seen'] = true;
            $this->view('customer.splash', ['pageClass' => 'splash'], 'blank');
            return;
        }

        $this->redirect(Url::to('/home'));
    }

    public function splash(): void
    {
        $this->view('customer.splash', ['pageClass' => 'splash'], 'blank');
    }

    public function home(): void
    {
        $table = Session::getTable();
        $customerName = Session::getCustomerName();
        $this->view('customer.home', [
            'table' => $table,
            'customerName' => $customerName,
            'pageClass' => 'home'
        ]);
    }

    public function saveCustomer(): void
    {
        $name = trim($_POST['customer_name'] ?? '');
        $table = trim($_POST['table'] ?? '');

        if (!empty($name)) {
            Session::setCustomerName($name);
        }
        if (!empty($table)) {
            Session::setTable($table);
        }

        if (isset($_POST['ajax'])) {
            $this->json(['success' => true, 'name' => Session::getCustomerName(), 'table' => Session::getTable()]);
            return;
        }

        $this->redirect(Url::to('/menu'));
    }

    public function myOrders(): void
    {
        $orders = Order::allForGuest();
        $searchCode = trim($_GET['code'] ?? '');
        $searchedOrder = null;
        if ($searchCode) {
            $searchedOrder = Order::find($searchCode);
        }

        $this->view('customer.my_orders', [
            'orders' => $orders,
            'searchCode' => $searchCode,
            'searchedOrder' => $searchedOrder,
            'table' => Session::getTable()
        ]);
    }
}
