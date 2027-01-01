<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Order;
use App\Models\Product;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RelationTest extends TestCase
{
    use RefreshDatabase;

    public function test_one_to_one(): void
    {
        $user = User::factory()->create();
        $this->assertNull($user->profile->phone);

        $user->profile()->updateOrCreate([], ['phone' => '0812345', 'address' => 'Malang']); // belum ada: dibuat, sudah ada: diubah
        $phone = $user->fresh()->profile->phone;
        $this->assertSame('0812345', $phone);

        $user->profile()->updateOrCreate([], ['phone' => '0899']);
        $this->assertDatabaseCount('profiles', 1);
        $this->assertSame('0899', $user->fresh()->profile->phone);
    }

    public function test_parent_and_children(): void
    {
        $food = Category::create(['name' => 'Makanan']);
        $food->children()->create(['name' => 'Kue']);
        $food->children()->create(['name' => 'Gorengan']);

        // hanya yang paling atas, sekalian anaknya
        $categories = Category::whereNull('parent_id')->with('children')->get();

        $this->assertCount(1, $categories);
        $this->assertSame(['Kue', 'Gorengan'], $categories[0]->children->pluck('name')->all());
        $this->assertSame('Makanan', Category::firstWhere('name', 'Kue')->parent->name);
    }

    public function test_through(): void
    {
        $product = Product::factory()->create();
        $order = Order::factory()->create();
        $order->items()->create(['product_id' => $product->id, 'quantity' => 3, 'price' => 1000]);
        $category = $product->category;

        $sold = $category->orderItems()->sum('quantity'); // semua barang terjual di kategori ini

        $this->assertEquals(3, $sold);
    }

    public function test_polymorphic_and_model_event(): void
    {
        $product = Product::factory()->create();
        $user = User::factory()->create();
        $this->actingAs($user);

        $product->comments()->create(['body' => 'Enak']);
        $comments = $product->comments()->with('user')->latest()->get();
        $owner = Comment::first()->commentable; // kembali ke produknya

        $this->assertSame($user->name, $comments[0]->user->name);
        $this->assertTrue($owner->is($product));
    }

    public function test_accessor_mutator_and_scope(): void
    {
        $product = Product::factory()->create(['price' => 18000, 'stock' => 0]);
        Product::factory()->create(['stock' => 3]);

        $this->assertSame('Rp 18.000', $product->price_label);
        $this->assertSame('Promo', Tag::create(['name' => '  promo'])->name);
        $this->assertSame(1, Product::available()->count());

        $product->stock = 9;
        $this->assertTrue($product->isDirty('stock'));
        $this->assertSame(0, $product->getOriginal('stock'));
        $product->save();
        $this->assertTrue($product->wasChanged('stock'));
    }
}
