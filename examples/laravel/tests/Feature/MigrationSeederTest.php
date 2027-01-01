<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class MigrationSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_columns_after_all_migrations(): void
    {
        $this->assertTrue(Schema::hasColumns('orders', ['number', 'status', 'note', 'deleted_at']));
        $this->assertFalse(Schema::hasColumn('orders', 'notes'));
        $this->assertFalse(Schema::hasColumn('orders', 'address'));
        $this->assertTrue(Schema::hasColumn('users', 'role'));
    }

    public function test_seeders(): void
    {
        $this->seed();
        $this->seed(CategorySeeder::class);

        $this->assertSame(3, Category::count());
        $this->assertSame(25, Product::count());
        $this->assertSame('admin', User::firstWhere('email', 'admin@example.com')->role);
    }

    public function test_factory(): void
    {
        Product::factory()->create();
        Product::factory(10)->create();
        Product::factory()->create(['stock' => 0]);
        Category::factory()->has(Product::factory(3))->create();

        $this->assertSame(15, Product::count());
        $this->assertSame(13, Category::count());
    }
}
