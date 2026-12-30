<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\StoreSetting;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    public function test_guest_is_redirected_to_login_from_admin(): void
    {
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_cashier_cannot_access_admin_dashboard(): void
    {
        $cashier = User::where('role', 'cashier')->firstOrFail();

        $response = $this->actingAs($cashier)->get('/admin/dashboard');
        $response->assertRedirect('/cashier');
    }

    public function test_admin_can_access_all_admin_pages(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $routes = [
            '/admin/dashboard',
            '/admin/menu',
            '/admin/categories',
            '/admin/tables',
            '/admin/tables/1/print-qr',
            '/admin/reports',
            '/admin/reports?tab=shifts',
            '/admin/staff',
            '/admin/settings',
        ];

        foreach ($routes as $route) {
            $response = $this->actingAs($admin)->get($route);
            $response->assertStatus(200);
        }
    }

    public function test_admin_can_update_custom_tax_settings(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $response = $this->actingAs($admin)->post('/admin/settings/update', [
            'store_name' => 'DNEIGHTT COFFEE',
            'store_tagline' => 'Specialty Coffee & Slow Bar',
            'address' => 'Jl. Supratman No. 8, Bandung',
            'phone' => '0812-3456-7890',
            'wifi_info' => 'D8-GUEST / Pass: dneightt88',
            'receipt_footer' => 'Terima kasih!',
            'tax_enabled' => '1',
            'tax_label' => 'PB1',
            'tax_rate' => 10,
            'service_enabled' => '0',
            'service_rate' => 5,
        ]);

        $response->assertRedirect('/admin/settings');

        $setting = StoreSetting::current()->fresh();
        $this->assertTrue($setting->tax_enabled);
        $this->assertEquals('PB1', $setting->tax_label);
        $this->assertEquals(10.0, $setting->tax_rate);

        // Restore default off state after test
        $setting->update(['tax_enabled' => false]);
    }
}
