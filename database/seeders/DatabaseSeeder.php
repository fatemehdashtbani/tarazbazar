<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'مدیر تراز بازار',
            'email' => 'admin@tarazbazar.com',
        ]);

        $store = Store::factory()->pro()->create([
            'name' => 'دیجی‌استور',
            'slug' => 'digistore',
        ]);

        User::factory()->seller($store)->create([
            'name' => 'فروشنده دیجی‌استور',
            'email' => 'seller@tarazbazar.com',
        ]);

        $products = [
            ['title' => 'فرش دستباف تبریز', 'price' => '18500000.00', 'stock' => 6],
            ['title' => 'گلیم دستباف قشقایی', 'price' => '7200000.00', 'stock' => 12],
            ['title' => 'قلم‌زنی روی مس', 'price' => '3450000.00', 'stock' => 9],
            ['title' => 'سفال دست‌ساز لالجین', 'price' => '890000.00', 'stock' => 25],
            ['title' => 'زعفران سرگل قائنات', 'price' => '1250000.00', 'stock' => 40],
        ];

        foreach ($products as $product) {
            Product::factory()->for($store)->create([
                ...$product,
                'is_published' => true,
            ]);
        }

        $suspendedStore = Store::factory()->suspended()->create([
            'name' => 'فروشگاه تعلیق‌شده',
            'slug' => 'suspended-store',
        ]);

        User::factory()->seller($suspendedStore)->create([
            'name' => 'فروشنده تعلیق‌شده',
            'email' => 'suspended@tarazbazar.com',
        ]);

        $this->call(TestimonialSeeder::class);
    }
}
