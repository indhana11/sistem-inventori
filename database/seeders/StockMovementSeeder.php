<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StockMovement;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;

class StockMovementSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first() ?? User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        $products = Product::all();

        // Buat sample stock movements untuk bulan terakhir dan bulan ini
        foreach ($products as $product) {
            // Random movements untuk bulan lalu
            for ($i = 0; $i < rand(2, 5); $i++) {
                StockMovement::create([
                    'product_id' => $product->id,
                    'type' => rand(0, 1) ? 'in' : 'out',
                    'quantity' => rand(5, 50),
                    'notes' => 'Sample stock movement',
                    'user_id' => $user->id,
                    'created_at' => Carbon::now()->subMonths(1)->subDays(rand(0, 30)),
                    'updated_at' => Carbon::now()->subMonths(1)->subDays(rand(0, 30)),
                ]);
            }

            // Random movements untuk bulan ini
            for ($i = 0; $i < rand(1, 4); $i++) {
                StockMovement::create([
                    'product_id' => $product->id,
                    'type' => rand(0, 1) ? 'in' : 'out',
                    'quantity' => rand(3, 30),
                    'notes' => 'Current month stock movement',
                    'user_id' => $user->id,
                    'created_at' => Carbon::now()->subDays(rand(0, 28)),
                    'updated_at' => Carbon::now()->subDays(rand(0, 28)),
                ]);
            }
        }
    }
}
