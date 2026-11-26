<?php

namespace App\Models;

use App\Core\Session;

class Cart
{
    /**
     * Generate unique item hash based on product id, options, and notes
     */
    private static function generateItemId(int $productId, array $options, string $notes): string
    {
        ksort($options);
        return md5($productId . '_' . json_encode($options) . '_' . trim($notes));
    }

    public static function getItems(): array
    {
        Session::start();
        return $_SESSION['cart'] ?? [];
    }

    public static function add(int $productId, int $quantity = 1, array $options = [], string $notes = ''): string
    {
        Session::start();
        $product = Product::find($productId);
        if (!$product) {
            throw new \Exception("Product not found");
        }

        $quantity = max(1, $quantity);
        $notes = trim($notes);
        $itemId = self::generateItemId($productId, $options, $notes);

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$itemId])) {
            $_SESSION['cart'][$itemId]['quantity'] += $quantity;
            $_SESSION['cart'][$itemId]['total_price'] = $_SESSION['cart'][$itemId]['quantity'] * $_SESSION['cart'][$itemId]['unit_price'];
        } else {
            // Calculate unit price including options addon
            $unitPrice = (float) $product['price'];

            $_SESSION['cart'][$itemId] = [
                'item_id' => $itemId,
                'product_id' => $productId,
                'name' => $product['name'],
                'category' => $product['category'],
                'subcategory' => $product['subcategory'] ?? null,
                'image' => $product['image'],
                'unit_price' => $unitPrice,
                'quantity' => $quantity,
                'options' => $options,
                'notes' => $notes,
                'total_price' => $unitPrice * $quantity
            ];
        }

        return $itemId;
    }

    public static function update(string $itemId, int $quantity, ?string $notes = null): bool
    {
        Session::start();
        if (!isset($_SESSION['cart'][$itemId])) {
            return false;
        }

        if ($quantity <= 0) {
            return self::remove($itemId);
        }

        $_SESSION['cart'][$itemId]['quantity'] = $quantity;
        $_SESSION['cart'][$itemId]['total_price'] = $_SESSION['cart'][$itemId]['quantity'] * $_SESSION['cart'][$itemId]['unit_price'];

        if ($notes !== null) {
            $_SESSION['cart'][$itemId]['notes'] = trim($notes);
        }

        return true;
    }

    public static function remove(string $itemId): bool
    {
        Session::start();
        if (isset($_SESSION['cart'][$itemId])) {
            unset($_SESSION['cart'][$itemId]);
            return true;
        }
        return false;
    }

    public static function clear(): void
    {
        Session::start();
        $_SESSION['cart'] = [];
    }

    public static function getSubtotal(): float
    {
        $items = self::getItems();
        $subtotal = 0.0;
        foreach ($items as $item) {
            $subtotal += (float) ($item['total_price'] ?? 0);
        }
        return $subtotal;
    }

    public static function getTotal(): float
    {
        return self::getSubtotal();
    }

    public static function getItemCount(): int
    {
        $items = self::getItems();
        $count = 0;
        foreach ($items as $item) {
            $count += (int) ($item['quantity'] ?? 0);
        }
        return $count;
    }
}
