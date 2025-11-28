<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Elektronik
            ['name' => 'Laptop ASUS VivoBook', 'sku' => 'ASU001', 'category' => 'Elektronik', 'price' => 8500000, 'stock' => 15],
            ['name' => 'Monitor LG 27 Inch', 'sku' => 'LG001', 'category' => 'Elektronik', 'price' => 2500000, 'stock' => 25],
            ['name' => 'Keyboard Mekanik RGB', 'sku' => 'KBD001', 'category' => 'Elektronik', 'price' => 750000, 'stock' => 50],
            ['name' => 'Mouse Wireless Logitech', 'sku' => 'MUS001', 'category' => 'Elektronik', 'price' => 350000, 'stock' => 80],
            ['name' => 'Headphone Soundcore', 'sku' => 'HDP001', 'category' => 'Elektronik', 'price' => 550000, 'stock' => 35],

            // Furniture Kantor
            ['name' => 'Kursi Kantor Ergonomis', 'sku' => 'CHA001', 'category' => 'Furniture Kantor', 'price' => 2800000, 'stock' => 12],
            ['name' => 'Meja Kerja Kayu Jati', 'sku' => 'DES001', 'category' => 'Furniture Kantor', 'price' => 3500000, 'stock' => 8],
            ['name' => 'Rak Penyimpanan Besi', 'sku' => 'RAK001', 'category' => 'Furniture Kantor', 'price' => 1200000, 'stock' => 20],
            ['name' => 'Lemari Arsip Metal', 'sku' => 'CAB001', 'category' => 'Furniture Kantor', 'price' => 1800000, 'stock' => 10],

            // Alat Tulis
            ['name' => 'Pulpen Ballpoint Tinta Hitam', 'sku' => 'PEN001', 'category' => 'Alat Tulis', 'price' => 5000, 'stock' => 500],
            ['name' => 'Kertas A4 Rim (500 lembar)', 'sku' => 'PAP001', 'category' => 'Alat Tulis', 'price' => 45000, 'stock' => 150],
            ['name' => 'Buku Tulis 48 Halaman', 'sku' => 'BOK001', 'category' => 'Alat Tulis', 'price' => 12000, 'stock' => 200],
            ['name' => 'Map Folder Plastik', 'sku' => 'MAP001', 'category' => 'Alat Tulis', 'price' => 8000, 'stock' => 300],
            ['name' => 'Penghapus Pensil Staedtler', 'sku' => 'ERA001', 'category' => 'Alat Tulis', 'price' => 3000, 'stock' => 400],

            // Peralatan Kantor
            ['name' => 'Printer HP LaserJet', 'sku' => 'PRT001', 'category' => 'Peralatan Kantor', 'price' => 2200000, 'stock' => 6],
            ['name' => 'Scanner Canon LIDE', 'sku' => 'SCN001', 'category' => 'Peralatan Kantor', 'price' => 1500000, 'stock' => 5],
            ['name' => 'Mesin Fotokopi Ricoh', 'sku' => 'CPY001', 'category' => 'Peralatan Kantor', 'price' => 12000000, 'stock' => 2],
            ['name' => 'Telepon Meja Panasonic', 'sku' => 'TEL001', 'category' => 'Peralatan Kantor', 'price' => 450000, 'stock' => 15],

            // Perlengkapan Cleaning
            ['name' => 'Sapu Lidi Halus', 'sku' => 'SWP001', 'category' => 'Perlengkapan Cleaning', 'price' => 35000, 'stock' => 100],
            ['name' => 'Lap Microfiber Pack 10pcs', 'sku' => 'CLT001', 'category' => 'Perlengkapan Cleaning', 'price' => 75000, 'stock' => 80],
            ['name' => 'Desinfektan Cair 1 Liter', 'sku' => 'DIS001', 'category' => 'Perlengkapan Cleaning', 'price' => 85000, 'stock' => 120],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
