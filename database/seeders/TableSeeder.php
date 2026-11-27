<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TableSeeder extends Seeder
{
    public function run(): void
    {
        $tables = [
            ['table_code' => 'LT1 OUTDOOR/001', 'area' => 'LT1 OUTDOOR', 'qr_slug' => 'lt1-out-001', 'is_active' => true],
            ['table_code' => 'LT1 OUTDOOR/002', 'area' => 'LT1 OUTDOOR', 'qr_slug' => 'lt1-out-002', 'is_active' => true],
            ['table_code' => 'LT1 OUTDOOR/003', 'area' => 'LT1 OUTDOOR', 'qr_slug' => 'lt1-out-003', 'is_active' => true],
            ['table_code' => 'LT1 OUTDOOR/004', 'area' => 'LT1 OUTDOOR', 'qr_slug' => 'lt1-out-004', 'is_active' => true],
            ['table_code' => 'LT1 OUTDOOR/005', 'area' => 'LT1 OUTDOOR', 'qr_slug' => 'lt1-out-005', 'is_active' => true],
            ['table_code' => 'LT2 INDOOR/010', 'area' => 'LT2 INDOOR', 'qr_slug' => 'lt2-in-010', 'is_active' => true],
            ['table_code' => 'LT2 INDOOR/011', 'area' => 'LT2 INDOOR', 'qr_slug' => 'lt2-in-011', 'is_active' => true],
            ['table_code' => 'LT2 INDOOR/012', 'area' => 'LT2 INDOOR', 'qr_slug' => 'lt2-in-012', 'is_active' => true],
            ['table_code' => 'LT2 INDOOR/014', 'area' => 'LT2 INDOOR', 'qr_slug' => 'lt2-in-014', 'is_active' => true],
            ['table_code' => 'LT2 INDOOR/015', 'area' => 'LT2 INDOOR', 'qr_slug' => 'lt2-in-015', 'is_active' => true],
            ['table_code' => 'BAR COUNTER/001', 'area' => 'BAR COUNTER', 'qr_slug' => 'bar-001', 'is_active' => true],
            ['table_code' => 'BAR COUNTER/002', 'area' => 'BAR COUNTER', 'qr_slug' => 'bar-002', 'is_active' => true],
        ];

        foreach ($tables as $t) {
            DB::table('dining_tables')->updateOrInsert(
                ['table_code' => $t['table_code']],
                array_merge($t, ['created_at' => now(), 'updated_at' => now()])
            );
        }
    }
}
