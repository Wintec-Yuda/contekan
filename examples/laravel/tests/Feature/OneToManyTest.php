<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class OneToManyTest extends TestCase
{
    use RefreshDatabase;

    public function test_saving(): void
    {
        $category = Category::factory()->create();

        $category->products()->create(['name' => 'Kopi Susu', 'price' => 18000]);

        $category->products()->createMany([
            ['name' => 'Teh Melati', 'price' => 8000],
            ['name' => 'Es Jeruk', 'price' => 10000],
        ]);

        $this->assertSame(3, $category->products()->count());

        $product = Product::first();
        $other = Category::factory()->create();
        $product->category()->associate($other)->save();

        $this->assertSame($other->id, $product->fresh()->category_id);
    }

    public function test_reading(): void
    {
        $category = Category::factory()->create(['name' => 'Minuman']);
        $empty = Category::factory()->create();
        Product::factory(2)->for($category)->create(['stock' => 5]);
        $product = Product::first();

        $name = $product->category->name;
        $this->assertSame('Minuman', $name);

        DB::enableQueryLog();
        $products = Product::with('category')->get();
        $products->map(fn ($product) => $product->category->name);
        $this->assertCount(2, DB::getQueryLog());

        $categories = Category::with('products')->get();
        $this->assertCount(2, $categories->firstWhere('id', $category->id)->products);

        $categories = Category::withCount('products')->withSum('products', 'stock')->get();
        $this->assertSame(2, $categories->firstWhere('id', $category->id)->products_count);
        $this->assertEquals(10, $categories->firstWhere('id', $category->id)->products_sum_stock);

        $categories = Category::has('products')->get();
        $this->assertSame([$category->id], $categories->modelKeys());

        $categories = Category::doesntHave('products')->get();
        $this->assertSame([$empty->id], $categories->modelKeys());
    }

    public function test_deleting_the_category_deletes_its_products(): void
    {
        $product = Product::factory()->create();
        $product->category->delete();

        $this->assertModelMissing($product);
    }
}
