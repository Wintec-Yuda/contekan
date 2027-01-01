<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_returns_a_working_token(): void
    {
        $user = User::factory()->create();

        $this->postJson('/api/login', ['email' => $user->email, 'password' => 'salah'])->assertUnauthorized();
        $this->getJson('/api/products')->assertUnauthorized();

        $token = $this->postJson('/api/login', ['email' => $user->email, 'password' => 'password'])->assertOk()->json('token');

        $this->withToken($token)->getJson('/api/user')->assertOk()->assertJsonPath('email', $user->email);
        $this->withToken($token)->postJson('/api/logout')->assertNoContent();
        $this->assertSame(0, $user->tokens()->count());
    }

    public function test_product_endpoints(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $category = Category::factory()->create(['name' => 'Minuman']);

        $id = $this->postJson('/api/products', ['category_id' => $category->id, 'name' => 'Kopi', 'price' => 18000, 'stock' => 5])
            ->assertCreated()->assertJsonPath('data.price', 18000)->json('data.id');

        $this->getJson('/api/products')->assertOk()->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.category', 'Minuman');
        $this->getJson("/api/products/{$id}")->assertOk()->assertJsonPath('data.name', 'Kopi');
        $this->putJson("/api/products/{$id}", ['category_id' => $category->id, 'name' => 'Kopi Susu', 'price' => 20000, 'stock' => 5])->assertOk()->assertJsonPath('data.name', 'Kopi Susu');
        $this->postJson('/api/products', [])->assertUnprocessable()->assertJsonPath('errors.name.0', 'Nama wajib diisi.');
        $this->getJson('/api/products/999')->assertNotFound()->assertJsonStructure(['message']);
        $this->deleteJson("/api/products/{$id}")->assertNoContent();
        $this->assertSame(0, Product::count());
    }

    public function test_products_of_a_category(): void
    {
        $category = Category::factory()->has(Product::factory(2))->create();
        Product::factory()->create();

        $this->getJson(route('categories.products', $category))->assertOk()->assertJsonCount(2);
        $this->get(route('products.picker'))->assertOk()->assertSee($category->name);
    }
}
