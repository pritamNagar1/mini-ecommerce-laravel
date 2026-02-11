<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'iPhone 15',
            'description' => 'Latest Apple Phone',
            'price' => 80000,
            'image' => 'images/products/iphone.jpeg'
        ]);

        Product::create([
            'name' => 'Samsung S24',
            'description' => 'Flagship Samsung Phone',
            'price' => 70000,
            'image' => 'images/products/samsung_s24.jpg'
        ]);

        Product::create([
            'name' => 'MacBook Pro',
            'description' => 'Apple Laptop',
            'price' => 150000,
            'image' => 'images/products/macBook.jpeg'
        ]);

        Product::create([
            'name' => 'Dell XPS',
            'description' => 'Dell Premium Laptop',
            'price' => 120000,
            'image' => 'images/products/dell.jpeg'
        ]);

        Product::create([
            'name' => 'AirPods',
            'description' => 'Apple Wireless Earbuds',
            'price' => 15000,
            'image' => 'images/products/download.jpeg'
        ]);
    }
}
