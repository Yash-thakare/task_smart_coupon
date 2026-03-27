<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Coupon::insert([
            [
                'code' => 'SAVE10',
                'type' => 'percentage',
                'value' => 10,
                'max_discount' => null,
                'is_combinable' => false,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'code' => 'FLAT200',
                'type' => 'flat',
                'value' => 200,
                'max_discount' => null,
                'is_combinable' => false,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'code' => 'BIGSALE',
                'type' => 'percentage',
                'value' => 20,
                'max_discount' => 300,
                'is_combinable' => false,
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}
