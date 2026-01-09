<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Laptop Pro 15',
                'description' => 'High-performance laptop with 16GB RAM and 512GB SSD',
                'price' => 1299.99,
                'sku' => 'LAP-001',
                'stock' => 50,
            ],
            [
                'name' => 'Wireless Mouse',
                'description' => 'Ergonomic wireless mouse with long battery life',
                'price' => 29.99,
                'sku' => 'MOU-001',
                'stock' => 200,
            ],
            [
                'name' => 'Mechanical Keyboard',
                'description' => 'RGB mechanical keyboard with Cherry MX switches',
                'price' => 149.99,
                'sku' => 'KEY-001',
                'stock' => 75,
            ],
            [
                'name' => '4K Monitor 27"',
                'description' => 'Ultra HD monitor with HDR support',
                'price' => 399.99,
                'sku' => 'MON-001',
                'stock' => 30,
            ],
            [
                'name' => 'USB-C Hub',
                'description' => 'Multi-port USB-C hub with HDMI and SD card reader',
                'price' => 49.99,
                'sku' => 'HUB-001',
                'stock' => 150,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}

