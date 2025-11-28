<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductsSeeder extends Seeder
{
    public function run(): void
    {
        Product::create(['name' => 'Pens', 'sku' => 'PEN001', 'price' => 1.50, 'stock' => 100, 'category' => 'Alat Tulis']);
        Product::create(['name' => 'Notebook', 'sku' => 'NB001', 'price' => 3.75, 'stock' => 50, 'category' => 'Kertas']);
        Product::create(['name' => 'Stapler', 'sku' => 'STP001', 'price' => 5.00, 'stock' => 20, 'category' => 'Alat Tulis']);
    }
}
