<?php

namespace Tests\Feature;

use App\Models\CashierShift;
use App\Models\Order;
use App\Models\StoreSetting;
use App\Models\User;
use Tests\TestCase;

class TaxAndShiftFlowTest extends TestCase
{
    public function test_custom_tax_and_cashier_shift_lifecycle(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $cashier = User::where('role', 'cashier')->firstOrFail();

        // 1. Admin configures 10% PB1 + 5% Service
        $setting = StoreSetting::current();
        $origTax = $setting->tax_enabled;
        $origSvc = $setting->service_enabled;

        $this->actingAs($admin)->post('/admin/settings/update', [
            'store_name' => $setting->store_name,
            'store_tagline' => $setting->store_tagline,
            'address' => $setting->address,
            'phone' => $setting->phone,
            'wifi_info' => $setting->wifi_info,
            'receipt_footer' => $setting->receipt_footer,
            'tax_enabled' => '1',
            'tax_label' => 'PB1',
            'tax_rate' => 10,
            'service_enabled' => '1',
            'service_rate' => 5,
        ])->assertRedirect('/admin/settings');

        // Ensure cashier has no open shift before test
        CashierShift::where('user_id', $cashier->id)->where('status', 'open')->update(['status' => 'closed']);

        // 2. Direct order blocked when no open shift
        $blocked = $this->actingAs($cashier)->postJson('/cashier/direct-order', [
            'order_type' => 'takeaway',
            'payment_method' => 'cash',
            'cash_received' => 120000,
            'items' => [
                ['id' => 1, 'name' => 'Cafe Latte', 'price' => 50000, 'qty' => 2],
            ],
        ]);
        $blocked->assertStatus(422);

        // 3. Cashier opens shift with 300.000
        $this->actingAs($cashier)->post('/cashier/shift/open', [
            'opening_cash' => 300000,
            'notes' => 'Test Shift',
        ])->assertRedirect();

        $shift = CashierShift::where('user_id', $cashier->id)->where('status', 'open')->latest('id')->firstOrFail();

        // 4. Cashier submits direct order (subtotal 100.000 -> tax 10.000 + service 5.000 = 115.000)
        $orderResp = $this->actingAs($cashier)->postJson('/cashier/direct-order', [
            'order_type' => 'takeaway',
            'customer_name' => 'Test Tax Guest',
            'payment_method' => 'cash',
            'cash_received' => 120000,
            'items' => [
                ['id' => 1, 'name' => 'Cafe Latte', 'price' => 50000, 'qty' => 2],
            ],
        ]);
        $orderResp->assertStatus(200)->assertJson([
            'success' => true,
            'total' => 115000,
            'change' => 5000,
        ]);

        $orderCode = $orderResp->json('order_code');
        $order = Order::where('order_code', $orderCode)->firstOrFail();
        $this->assertEquals(100000.0, $order->subtotal);
        $this->assertEquals(10000.0, $order->tax_amount);
        $this->assertEquals(5000.0, $order->service_amount);
        $this->assertEquals(115000.0, $order->total);
        $this->assertEquals($shift->id, $order->shift_id);

        $shift->refresh();
        $this->assertEquals(115000.0, $shift->cash_sales_total);
        $this->assertEquals(415000.0, $shift->expected_cash);

        // 5. Cashier closes shift with 410.000 (-5.000 difference)
        $this->actingAs($cashier)->post('/cashier/shift/close', [
            'actual_cash' => 410000,
            'notes' => 'Test Close',
        ])->assertRedirect();

        $shift->refresh();
        $this->assertEquals('closed', $shift->status);
        $this->assertEquals(-5000.0, $shift->cash_difference);

        // Cleanup test records & restore StoreSetting
        $order->items()->delete();
        $order->delete();
        $shift->delete();
        $setting->update([
            'tax_enabled' => $origTax,
            'service_enabled' => $origSvc,
        ]);
    }
}
