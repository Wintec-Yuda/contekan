<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $tags = collect(['Promo', 'Baru', 'Terlaris'])->map(fn ($name) => Tag::firstOrCreate(['name' => $name]));

        Product::factory(25)
            ->recycle(Category::all()) // pakai kategori yang sudah ada
            ->create()
            ->each(fn ($product) => $product->tags()->attach($tags->random(2)->pluck('id')));
    }
}
