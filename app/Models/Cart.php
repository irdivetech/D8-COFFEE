<?php

namespace App\Models;

class Cart
{
    private static function generateItemId(int $productId, array $options, string $notes): string
    {
        ksort($options);
        return md5($productId . '_' . json_encode($options) . '_' . trim($notes));
    }

    public static function getItems(): array
    {
        return session('cart', []);
    }

    public static function add(int $productId, int $quantity = 1, array $options = [], string $notes = ''): string
    {
        $product = Product::find($productId);
        if (!$product) {
            throw new \Exception("Product not found");
        }

        $quantity = max(1, $quantity);
        $notes = trim($notes);
        $itemId = self::generateItemId($productId, $options, $notes);

        $cart = session('cart', []);
        $unitPrice = (float) $product['price'];

        if (isset($cart[$itemId])) {
            $cart[$itemId]['quantity'] += $quantity;
            $cart[$itemId]['total_price'] = $cart[$itemId]['quantity'] * $cart[$itemId]['unit_price'];
        } else {
            $cart[$itemId] = [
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

        session(['cart' => $cart]);
        return $itemId;
    }

    public static function update(string $itemId, int $quantity, ?string $notes = null): bool
    {
        $cart = session('cart', []);
        if (!isset($cart[$itemId])) {
            return false;
        }

        if ($quantity <= 0) {
            return self::remove($itemId);
        }

        $cart[$itemId]['quantity'] = $quantity;
        $cart[$itemId]['total_price'] = $cart[$itemId]['quantity'] * $cart[$itemId]['unit_price'];

        if ($notes !== null) {
            $cart[$itemId]['notes'] = trim($notes);
        }

        session(['cart' => $cart]);
        return true;
    }

    public static function remove(string $itemId): bool
    {
        $cart = session('cart', []);
        if (isset($cart[$itemId])) {
            unset($cart[$itemId]);
            session(['cart' => $cart]);
            return true;
        }
        return false;
    }

    public static function clear(): void
    {
        session()->forget('cart');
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
