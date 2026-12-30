<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use App\Helpers\Format;

class Order extends Model
{
    protected $fillable = [
        'order_code',
        'customer_name',
        'delivery_table',
        'previous_table',
        'subtotal',
        'tax_amount',
        'service_amount',
        'total',
        'payment_method',
        'payment_status',
        'order_status',
        'shift_id',
        'notes',
        'paid_at'
    ];

    protected $casts = [
        'subtotal' => 'float',
        'tax_amount' => 'float',
        'service_amount' => 'float',
        'total' => 'float',
        'paid_at' => 'datetime',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public static function findByCode(string $code): ?self
    {
        return self::where('order_code', $code)->with('items')->first();
    }

    /**
     * Static helper find that accepts order_code or primary key id
     */
    public static function find($id, $columns = ['*'])
    {
        if (is_string($id) && !is_numeric($id)) {
            return self::findByCode($id);
        }
        return parent::find($id, $columns);
    }

    /**
     * Create order with items in MySQL transaction
     */
    public static function createWithItems(array $orderData, array $cartItems): self
    {
        return DB::transaction(function () use ($orderData, $cartItems) {
            $orderCode = $orderData['order_code'] ?? Format::generateOrderCode();
            $customerName = trim($orderData['customer_name'] ?? (session('customer_name') ?? 'AFGAN'));
            $table = trim($orderData['delivery_table'] ?? ($orderData['table'] ?? (session('active_table') ?? 'LT1 OUTDOOR/003')));
            $subtotal = (float) ($orderData['subtotal'] ?? 0);
            $taxAmount = (float) ($orderData['tax_amount'] ?? 0);
            $serviceAmount = (float) ($orderData['service_amount'] ?? 0);
            $total = (float) ($orderData['total'] ?? ($subtotal + $taxAmount + $serviceAmount));
            $paymentMethod = $orderData['payment_method'] ?? 'qris';
            $paymentStatus = $orderData['payment_status'] ?? 'pending';
            $orderStatus = $orderData['order_status'] ?? 'confirmed';

            $order = self::create([
                'order_code' => $orderCode,
                'customer_name' => $customerName,
                'delivery_table' => $table,
                'previous_table' => null,
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'service_amount' => $serviceAmount,
                'total' => $total,
                'payment_method' => $paymentMethod,
                'payment_status' => $paymentStatus,
                'order_status' => $orderStatus,
                'shift_id' => $orderData['shift_id'] ?? null,
                'notes' => $orderData['notes'] ?? null,
                'paid_at' => ($paymentStatus === 'paid') ? now() : null,
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'] ?? null,
                    'product_name' => $item['name'] ?? 'Custom Item',
                    'unit_price' => (float) ($item['unit_price'] ?? 0),
                    'quantity' => (int) ($item['quantity'] ?? 1),
                    'total_price' => (float) ($item['total_price'] ?? 0),
                    'selected_options' => $item['options'] ?? [],
                    'notes' => $item['notes'] ?? null,
                ]);
            }

            // Record into guest session lookup
            $guestOrders = session('guest_orders', []);
            $guestOrders[] = $orderCode;
            session(['guest_orders' => array_unique($guestOrders)]);

            return $order->load('items');
        });
    }

    /**
     * Update status in MySQL
     */
    public static function updateStatus(string $code, string $orderStatus, ?string $paymentStatus = null): bool
    {
        $order = self::findByCode($code);
        if (!$order) {
            return false;
        }

        $order->order_status = $orderStatus;
        if ($paymentStatus !== null) {
            $order->payment_status = $paymentStatus;
            if ($paymentStatus === 'paid' && !$order->paid_at) {
                $order->paid_at = now();
            }
        }

        return $order->save();
    }

    /**
     * Change delivery table for this specific order only in MySQL
     */
    public static function changeTable(string $code, string $newTable): bool
    {
        $order = self::findByCode($code);
        if (!$order) {
            return false;
        }

        $order->previous_table = $order->delivery_table;
        $order->delivery_table = trim($newTable);
        return $order->save();
    }

    /**
     * Retrieve all orders for current guest
     */
    public static function allForGuest()
    {
        $guestCodes = session('guest_orders', []);
        if (!empty($guestCodes)) {
            return self::whereIn('order_code', $guestCodes)
                ->with('items')
                ->orderBy('id', 'desc')
                ->get();
        }

        // Return latest 5 orders if no session
        return self::with('items')
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get();
    }
}
