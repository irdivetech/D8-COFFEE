<?php

namespace App\Models;

use App\Helpers\Format;

class Order
{
    private static function storagePath(): string
    {
        return database_path('orders.json');
    }

    private static function loadOrders(): array
    {
        $path = self::storagePath();
        if (file_exists($path)) {
            $json = file_get_contents($path);
            $data = json_decode($json, true);
            if (is_array($data)) {
                return $data;
            }
        }
        return [];
    }

    private static function saveOrders(array $orders): void
    {
        $path = self::storagePath();
        $dir = dirname($path);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents($path, json_encode($orders, JSON_PRETTY_PRINT));
    }

    public static function create(array $orderData): array
    {
        $orders = self::loadOrders();
        
        $orderCode = $orderData['order_code'] ?? Format::generateOrderCode();
        $customerName = trim($orderData['customer_name'] ?? (session('customer_name') ?? 'AFGAN'));
        $table = trim($orderData['table'] ?? (session('active_table') ?? 'LT1 OUTDOOR/003'));
        $items = $orderData['items'] ?? Cart::getItems();
        $subtotal = (float) ($orderData['subtotal'] ?? Cart::getSubtotal());
        $total = $subtotal;
        $paymentMethod = $orderData['payment_method'] ?? 'qris';
        $paymentStatus = $orderData['payment_status'] ?? 'pending';
        $orderStatus = $orderData['order_status'] ?? 'confirmed';

        $order = [
            'order_code' => $orderCode,
            'customer_name' => $customerName,
            'delivery_table' => $table,
            'items' => array_values($items),
            'subtotal' => $subtotal,
            'total' => $total,
            'payment_method' => $paymentMethod,
            'payment_status' => $paymentStatus,
            'order_status' => $orderStatus,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $orders[$orderCode] = $order;
        self::saveOrders($orders);

        // Track in current guest session
        $guestOrders = session('guest_orders', []);
        if (!in_array($orderCode, $guestOrders)) {
            array_unshift($guestOrders, $orderCode);
            session(['guest_orders' => $guestOrders]);
        }

        return $order;
    }

    public static function find(string $orderCode): ?array
    {
        $orders = self::loadOrders();
        return $orders[$orderCode] ?? null;
    }

    public static function updateStatus(string $orderCode, string $orderStatus, ?string $paymentStatus = null): ?array
    {
        $orders = self::loadOrders();
        if (!isset($orders[$orderCode])) {
            return null;
        }

        $orders[$orderCode]['order_status'] = $orderStatus;
        if ($paymentStatus !== null) {
            $orders[$orderCode]['payment_status'] = $paymentStatus;
        }
        $orders[$orderCode]['updated_at'] = date('Y-m-d H:i:s');

        self::saveOrders($orders);
        return $orders[$orderCode];
    }

    public static function changeTable(string $orderCode, string $newTable): ?array
    {
        $orders = self::loadOrders();
        if (!isset($orders[$orderCode])) {
            return null;
        }

        $orders[$orderCode]['previous_table'] = $orders[$orderCode]['delivery_table'];
        $orders[$orderCode]['delivery_table'] = trim($newTable);
        $orders[$orderCode]['updated_at'] = date('Y-m-d H:i:s');

        self::saveOrders($orders);
        return $orders[$orderCode];
    }

    public static function allForGuest(): array
    {
        $guestCodes = session('guest_orders', []);
        $orders = self::loadOrders();
        $result = [];

        foreach ($guestCodes as $code) {
            if (isset($orders[$code])) {
                $result[] = $orders[$code];
            }
        }

        return $result;
    }

    public static function getAll(): array
    {
        return array_values(self::loadOrders());
    }
}
