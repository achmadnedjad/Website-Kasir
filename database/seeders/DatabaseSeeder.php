<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin', 'password' => Hash::make('password'), 'role' => 'admin']
        );

        $cashier = User::updateOrCreate(
            ['email' => 'kasir@example.com'],
            ['name' => 'Kasir', 'password' => Hash::make('password'), 'role' => 'kasir']
        );

        $categories = collect([
            ['name' => 'Makanan', 'description' => 'Produk makanan siap jual'],
            ['name' => 'Minuman', 'description' => 'Produk minuman kemasan dan segar'],
            ['name' => 'Kebutuhan Harian', 'description' => 'Barang kebutuhan rumah tangga'],
        ])->map(fn ($category) => Category::updateOrCreate(['name' => $category['name']], $category));

        $products = collect([
            ['name' => 'Nasi Goreng Spesial', 'category_id' => $categories[0]->id, 'price' => 25000, 'stock' => 30, 'description' => 'Menu nasi goreng favorit.'],
            ['name' => 'Air Mineral 600ml', 'category_id' => $categories[1]->id, 'price' => 5000, 'stock' => 100, 'description' => 'Air mineral botol.'],
            ['name' => 'Kopi Susu', 'category_id' => $categories[1]->id, 'price' => 18000, 'stock' => 40, 'description' => 'Kopi susu dingin.'],
            ['name' => 'Sabun Mandi', 'category_id' => $categories[2]->id, 'price' => 12000, 'stock' => 50, 'description' => 'Sabun mandi keluarga.'],
        ])->map(fn ($product) => Product::updateOrCreate(['name' => $product['name']], $product));

        DB::transaction(function () use ($cashier, $products): void {
            if (Transaction::count() > 0) {
                return;
            }

            for ($i = 1; $i <= 8; $i++) {
                $items = $products->random(fake()->numberBetween(1, 3));
                $subtotal = 0;

                $transaction = Transaction::create([
                    'invoice_number' => 'INV-'.now()->format('Ymd').'-'.str_pad((string) $i, 5, '0', STR_PAD_LEFT),
                    'user_id' => $cashier->id,
                    'subtotal' => 0,
                    'total' => 0,
                    'paid_amount' => 0,
                    'change_amount' => 0,
                    'transaction_date' => now()->subDays(fake()->numberBetween(0, 20)),
                ]);

                foreach ($items as $product) {
                    $quantity = fake()->numberBetween(1, 3);
                    $lineSubtotal = $product->price * $quantity;
                    $subtotal += $lineSubtotal;

                    $transaction->details()->create([
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'price' => $product->price,
                        'quantity' => $quantity,
                        'subtotal' => $lineSubtotal,
                    ]);
                }

                $paid = ceil(($subtotal + 1000) / 10000) * 10000;
                $transaction->update([
                    'subtotal' => $subtotal,
                    'total' => $subtotal,
                    'paid_amount' => $paid,
                    'change_amount' => $paid - $subtotal,
                ]);
            }
        });
    }
}
