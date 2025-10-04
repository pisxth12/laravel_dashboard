<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->truncate();
            $products = [
    [
        'desc' => 'Latest Apple smartphone',
        'image' => 'iphone15.jpg',
        'name' => 'iPhone 15',
        'price' => 1200.00,
        'qty' => 10,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'desc' => 'Flagship Samsung smartphone',
        'image' => 'samsung_s24.jpg',
        'name' => 'Samsung Galaxy S24',
        'price' => 1100.00,
        'qty' => 15,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'desc' => 'Latest Google phone',
        'image' => 'pixel9.jpg',
        'name' => 'Google Pixel 9',
        'price' => 950.00,
        'qty' => 12,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'desc' => 'High performance Android phone',
        'image' => 'oneplus12.jpg',
        'name' => 'OnePlus 12',
        'price' => 900.00,
        'qty' => 8,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'desc' => 'Affordable flagship phone',
        'image' => 'xiaomi14pro.jpg',
        'name' => 'Xiaomi 14 Pro',
        'price' => 700.00,
        'qty' => 20,
        'created_at' => now(),
        'updated_at' => now(),
    ],
];

        DB::table('products')->insert($products);
    }
}
