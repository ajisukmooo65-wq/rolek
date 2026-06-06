<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Tag;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $categories = collect([
            'Electronics',
            'Fashion',
            'Books',
            'Home',
            'Beauty',
        ])->map(fn ($name) => Category::create(['name' => $name]));

        $tags = collect([
            'promo',
            'new',
            'favorite',
            'limited',
            'sale',
            'popular',
            'organic',
            'import',
            'eco',
            'best-seller',
        ])->map(fn ($name) => Tag::create(['name' => $name]));

        foreach (range(1, 20) as $index) {
            $product = Product::create([
                'category_id' => $categories->random()->id,
                'name' => "Product {$index}",
                'description' => "Deskripsi untuk produk {$index}.",
                'price' => mt_rand(10000, 200000) / 100,
                'stock' => mt_rand(0, 20),
            ]);

            $product->tags()->sync(
                $tags->shuffle()->take(rand(1, 3))->pluck('id')->all()
            );
        }
    }
}
