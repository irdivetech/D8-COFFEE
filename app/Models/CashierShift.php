<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CashierShift extends Model
{
    protected $fillable = [
        'user_id',
        'opening_cash',
        'cash_sales_total',
        'qris_sales_total',
        'expected_cash',
        'actual_cash',
        'cash_difference',
        'total_orders',
        'status',
        'notes',
        'opened_at',
        'closed_at',
    ];

    protected $casts = [
        'opening_cash' => 'float',
        'cash_sales_total' => 'float',
        'qris_sales_total' => 'float',
        'expected_cash' => 'float',
        'actual_cash' => 'float',
        'cash_difference' => 'float',
        'total_orders' => 'integer',
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'shift_id');
    }
}
