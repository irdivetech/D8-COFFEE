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
        $product = Product::with(['category', 'subcategory'])->find($productId);
        if (!$product) {
            throw new \Exception("Product not found");
        }

        $quantity = max(1, $quantity);
        $notes = trim($notes);
        $itemId = self::generateItemId($productId, $options, $notes);

        $cart = session('cart', []);
        
        // Calculate extra option prices from MySQL product_options
        $extraPrice = 0.0;
        if (!empty($options)) {
            $optModels = ProductOption::where('product_id', $productId)->get();
            foreach ($options as $optType => $optVal) {
                // Remove price suffix if present e.g. "(+Rp 10.000)"
                $cleanVal = trim(preg_replace('/\s*\(\+Rp.*?\)/i', '', $optVal));
                $matched = $optModels->first(function ($m) use ($optType, $cleanVal) {
                    return $m->option_type === $optType && $m->option_name === $cleanVal;
                });
                if ($matched) {
                    $extraPrice += (float) $matched->extra_price;
                }
            }
        }

        $unitPrice = (float) $product->price + $extraPrice;

        if (isset($cart[$itemId])) {
            $cart[$itemId]['quantity'] += $quantity;
            $cart[$itemId]['total_price'] = $cart[$itemId]['quantity'] * $cart[$itemId]['unit_price'];
        } else {
            $cart[$itemId] = [
                'item_id' => $itemId,
                'product_id' => $productId,
                'name' => $product->name,
                'category' => $product->category ? $product->category->name : 'BEVERAGES',
                'subcategory' => $product->subcategory ? $product->subcategory->slug : null,
                'image' => $product->image,
                'unit_price' => $unitPrice,
                'base_price' => (float) $product->price,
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
            unset($cart[$itemId]);
        } else {
            $cart[$itemId]['quantity'] = $quantity;
            $cart[$itemId]['total_price'] = $quantity * $cart[$itemId]['unit_price'];
            if ($notes !== null) {
                $cart[$itemId]['notes'] = trim($notes);
            }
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

    public static function getCount(): int
    {
        $cart = self::getItems();
        $total = 0;
        foreach ($cart as $item) {
            $total += (int) $item['quantity'];
        }
        return $total;
    }

    public static function getItemCount(): int
    {
        return self::getCount();
    }

    public static function getSubtotal(): float
    {
        $cart = self::getItems();
        $subtotal = 0.0;
        foreach ($cart as $item) {
            $subtotal += (float) $item['total_price'];
        }
        return $subtotal;
    }

    public static function getTotal(): float
    {
        return self::getSubtotal();
    }
}
