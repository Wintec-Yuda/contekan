<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SqlTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $drinks = Category::factory()->create(['name' => 'Minuman']);
        $food = Category::factory()->create(['name' => 'Makanan']);
        Category::factory()->create(['name' => 'Kosong']);
        $coffee = Product::factory()->for($drinks)->create(['name' => 'Kopi', 'price' => 18000, 'stock' => 5]);
        $tea = Product::factory()->for($drinks)->create(['name' => 'Teh', 'price' => 8000, 'stock' => 10]);
        Product::factory()->for($food)->create(['name' => 'Roti', 'price' => 15000, 'stock' => 0]);
        $order = Order::factory()->create();
        $order->items()->create(['product_id' => $coffee->id, 'quantity' => 2, 'price' => 18000]);
        $order->items()->create(['product_id' => $tea->id, 'quantity' => 5, 'price' => 8000]);
    }

    private function names(string $sql, string $column = 'name'): array
    {
        return array_column(DB::select($sql), $column);
    }

    public function test_joins(): void
    {
        $this->assertSame(['Kopi', 'Roti', 'Teh'], $this->names('
            SELECT products.name, categories.name AS category
            FROM products
            JOIN categories ON categories.id = products.category_id
            ORDER BY products.name
        '));

        // produk yang belum pernah terjual
        $this->assertSame(['Roti'], $this->names('
            SELECT products.name
            FROM products
            LEFT JOIN order_items ON order_items.product_id = products.id
            WHERE order_items.id IS NULL
        '));
    }

    public function test_groups(): void
    {
        $rows = DB::select('
            SELECT categories.name, COUNT(products.id) AS product_count, SUM(products.stock) AS stock
            FROM categories
            LEFT JOIN products ON products.category_id = categories.id
            GROUP BY categories.id, categories.name
            ORDER BY product_count DESC
        ');
        $this->assertSame(['Minuman', 'Makanan', 'Kosong'], array_column($rows, 'name'));
        $this->assertEquals([15, 0, null], array_column($rows, 'stock'));

        $this->assertSame(['Minuman'], $this->names('
            SELECT categories.name
            FROM categories
            JOIN products ON products.category_id = categories.id
            WHERE products.price > 5000
            GROUP BY categories.id, categories.name
            HAVING COUNT(*) > 1
        '));

        $this->assertSame(['Teh', 'Kopi'], $this->names('
            SELECT products.name, SUM(order_items.quantity) AS sold
            FROM order_items
            JOIN products ON products.id = order_items.product_id
            GROUP BY products.id, products.name
            ORDER BY sold DESC
            LIMIT 3
        '));
    }

    public function test_subqueries(): void
    {
        // di atas harga rata-rata
        $this->assertSame(['Kopi', 'Roti'], $this->names('
            SELECT name
            FROM products
            WHERE price > (SELECT AVG(price) FROM products)
            ORDER BY price DESC
        '));

        // harga tertinggi kedua
        $this->assertSame([15000], array_map('intval', $this->names('
            SELECT MAX(price) AS price
            FROM products
            WHERE price < (SELECT MAX(price) FROM products)
        ', 'price')));

        // termahal di setiap kategori
        $this->assertSame(['Kopi', 'Roti'], $this->names('
            SELECT name
            FROM (
                SELECT name, RANK() OVER (PARTITION BY category_id ORDER BY price DESC) AS position
                FROM products
            ) AS ranked
            WHERE position = 1
            ORDER BY name
        '));
    }

    public function test_case_and_duplicates(): void
    {
        $this->assertSame(['Tersedia', 'Habis', 'Tersedia'], $this->names("
            SELECT name,
                CASE
                    WHEN stock = 0 THEN 'Habis'
                    WHEN stock < 5 THEN 'Hampir habis'
                    ELSE 'Tersedia'
                END AS stock_label
            FROM products
            ORDER BY name
        ", 'stock_label'));

        Product::factory()->create(['name' => 'Kopi']);
        $this->assertSame(['Kopi'], $this->names('
            SELECT name, COUNT(*) AS total
            FROM products
            GROUP BY name
            HAVING COUNT(*) > 1
        '));
    }

    public function test_writing(): void
    {
        DB::statement("
            INSERT INTO categories (name) VALUES ('Camilan'), ('Buah')
        ");
        DB::statement("
            UPDATE products SET stock = stock + 10 WHERE name = 'Roti'
        ");
        DB::statement("
            DELETE FROM categories WHERE name = 'Buah'
        ");

        $this->assertSame(4, Category::count());
        $this->assertSame(10, Product::firstWhere('name', 'Roti')->stock);
    }
}
