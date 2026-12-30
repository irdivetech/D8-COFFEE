<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Tests\TestCase;

class OrderTrackingSyncTest extends TestCase
{
    public function test_cashier_and_customer_tracking_stages_are_synchronized(): void
    {
        $cashier = User::where('role', 'cashier')->firstOrFail();

        $order = Order::create([
            'order_code' => 'D8-SYNC-' . rand(1000, 9999),
            'customer_name' => 'Sync Guest',
            'delivery_table' => 'LT1 OUTDOOR/003',
            'subtotal' => 35000,
            'total' => 35000,
            'payment_method' => 'qris',
            'payment_status' => 'paid',
            'order_status' => 'confirmed',
            'paid_at' => now(),
        ]);

        // Cashier KDS renders with delivering filter tab
        $kds = $this->actingAs($cashier)->get('/cashier/orders');
        $kds->assertStatus(200)->assertSee('Sedang Diantar');

        $stages = ['preparing', 'ready', 'delivering', 'completed'];
        foreach ($stages as $stage) {
            $this->actingAs($cashier)
                ->post("/cashier/orders/{$order->id}/update-status", ['order_status' => $stage])
                ->assertRedirect();

            $this->getJson("/order/status/{$order->order_code}")
                ->assertStatus(200)
                ->assertJson([
                    'found' => true,
                    'order_code' => $order->order_code,
                    'order_status' => $stage,
                    'payment_status' => 'paid',
                ]);
        }

        // Cleanup
        $order->delete();
    }
}
