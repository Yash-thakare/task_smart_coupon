<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Wireless Headphones',
                'price' => 499,
                'stock' => 20,
                'description' => 'Premium sound quality'
            ],
            [
                'name' => 'Smart Watch',
                'price' => 999,
                'stock' => 15,
                'description' => 'Health & fitness tracker'
            ],
            [
                'name' => 'USB-C Hub',
                'price' => 349,
                'stock' => 0,
                'description' => '7-in-1 hub'
            ],
            [
                'name' => 'Mechanical Keyboard',
                'price' => 1299,
                'stock' => 8,
                'description' => 'Cherry MX switches'
            ],
            [
                'name' => 'LED Desk Lamp',
                'price' => 249,
                'stock' => 30,
                'description' => 'Adjustable brightness'
            ],
            [
                'name' => 'Portable Charger',
                'price' => 599,
                'stock' => 25,
                'description' => '20000mAh power bank'
            ],
        ];


        foreach ($products as $p) {
            Product::create($p);
        }
    }
}
