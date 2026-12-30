<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreSetting extends Model
{
    protected $fillable = [
        'store_name',
        'store_tagline',
        'address',
        'phone',
        'wifi_info',
        'receipt_footer',
        'tax_enabled',
        'tax_label',
        'tax_rate',
        'service_enabled',
        'service_rate',
    ];

    protected $casts = [
        'tax_enabled' => 'boolean',
        'tax_rate' => 'float',
        'service_enabled' => 'boolean',
        'service_rate' => 'float',
    ];

    public static function current(): self
    {
        return self::firstOrCreate([], [
            'store_name' => 'DNEIGHTT COFFEE',
            'store_tagline' => 'Specialty Coffee & Slow Bar',
            'address' => 'Jl. Supratman No. 8, Bandung',
            'phone' => '0812-3456-7890',
            'wifi_info' => 'D8-GUEST / Pass: dneightt88',
            'receipt_footer' => 'Nikmati racikan kopi terbaik kami!',
            'tax_enabled' => false,
            'tax_label' => 'PB1',
            'tax_rate' => 10.00,
            'service_enabled' => false,
            'service_rate' => 5.00,
        ]);
    }

    public function calculateBreakdown(float $subtotal): array
    {
        $tax = $this->tax_enabled ? round($subtotal * ($this->tax_rate / 100)) : 0.0;
        $service = $this->service_enabled ? round($subtotal * ($this->service_rate / 100)) : 0.0;
        $total = $subtotal + $tax + $service;

        return [
            'subtotal' => $subtotal,
            'tax_amount' => $tax,
            'service_amount' => $service,
            'total' => $total,
        ];
    }
}
