<?php

namespace App\Core;

class App
{
    private Router $router;

    public function __construct()
    {
        $this->router = new Router();
        $this->registerRoutes();
    }

    private function registerRoutes(): void
    {
        // Home & Splash
        $this->router->get('/', 'HomeController@index');
        $this->router->get('/splash', 'HomeController@splash');
        $this->router->get('/home', 'HomeController@home');
        $this->router->post('/customer/save', 'HomeController@saveCustomer');
        $this->router->get('/my-orders', 'HomeController@myOrders');

        // Menu
        $this->router->get('/menu', 'MenuController@index');
        $this->router->post('/menu/dismiss-modal', 'MenuController@dismissModal');

        // Product
        $this->router->get('/product/{id}', 'ProductController@show');

        // Cart
        $this->router->get('/cart', 'CartController@index');
        $this->router->post('/cart/add', 'CartController@add');
        $this->router->post('/cart/update', 'CartController@update');
        $this->router->post('/cart/remove', 'CartController@remove');
        $this->router->get('/checkout', 'CartController@checkout');

        // Payment
        $this->router->get('/payment/select', 'PaymentController@select');
        $this->router->post('/payment/proceed', 'PaymentController@proceed');
        $this->router->get('/payment/detail/{code}', 'PaymentController@detail');
        $this->router->post('/payment/simulate/{code}', 'PaymentController@simulate');
        $this->router->get('/payment/result/{code}', 'PaymentController@result');

        // Order Tracking & Change Table
        $this->router->get('/order/track/{code}', 'OrderController@track');
        $this->router->post('/order/advance/{code}', 'OrderController@advanceStage');
        $this->router->get('/order/change-table/{code}', 'OrderController@changeTable');
        $this->router->post('/order/update-table/{code}', 'OrderController@updateTable');
        $this->router->get('/order/completed/{code}', 'OrderController@completed');
    }

    public function run(): void
    {
        Session::start();
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $this->router->dispatch($uri, $method);
    }
}
