<?php

namespace App\Core;

class Session
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Initialize session containers
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        if (!isset($_SESSION['guest_orders'])) {
            $_SESSION['guest_orders'] = [];
        }

        // Detect and store table from URL query if provided
        if (isset($_GET['table']) && !empty(trim($_GET['table']))) {
            $_SESSION['active_table'] = trim($_GET['table']);
        } elseif (empty($_SESSION['active_table'])) {
            $_SESSION['active_table'] = 'LT1 OUTDOOR/003';
        }
    }

    public static function get(string $key, $default = null)
    {
        self::start();
        return $_SESSION[$key] ?? $default;
    }

    public static function set(string $key, $value): void
    {
        self::start();
        $_SESSION[$key] = $value;
    }

    public static function remove(string $key): void
    {
        self::start();
        unset($_SESSION[$key]);
    }

    public static function getTable(): string
    {
        self::start();
        return $_SESSION['active_table'] ?? 'LT1 OUTDOOR/003';
    }

    public static function setTable(string $table): void
    {
        self::start();
        $_SESSION['active_table'] = trim($table);
    }

    public static function getCustomerName(): ?string
    {
        self::start();
        return $_SESSION['customer_name'] ?? null;
    }

    public static function setCustomerName(string $name): void
    {
        self::start();
        if (!empty($_SESSION['customer_name'])) {
            $_SESSION['previous_customer_name'] = $_SESSION['customer_name'];
        }
        $_SESSION['customer_name'] = trim($name);
    }

    public static function getPreviousCustomerName(): ?string
    {
        self::start();
        return $_SESSION['previous_customer_name'] ?? ($_SESSION['customer_name'] ?? 'AFGAN');
    }

    public static function addGuestOrder(string $orderCode): void
    {
        self::start();
        if (!in_array($orderCode, $_SESSION['guest_orders'])) {
            array_unshift($_SESSION['guest_orders'], $orderCode);
        }
    }

    public static function getGuestOrders(): array
    {
        self::start();
        return $_SESSION['guest_orders'] ?? [];
    }
}
