<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class QueryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $drinks = Category::factory()->create(['name' => 'Minuman']);
        $food = Category::factory()->create(['name' => 'Makanan']);
        Category::factory()->create(['name' => 'Kosong']);
        Product::factory()->for($drinks)->create(['name' => 'Kopi', 'price' => 18000, 'stock' => 5]);
        Product::factory()->for($drinks)->create(['name' => 'Teh', 'price' => 8000, 'stock' => 10]);
        Product::factory()->for($food)->create(['name' => 'Roti', 'price' => 15000, 'stock' => 0]);
        Order::factory()->create(['ordered_on' => '2027-01-05', 'total' => 10000]);
        Order::factory()->create(['ordered_on' => '2027-01-20', 'total' => 20000]);
        Order::factory()->create(['ordered_on' => '2027-02-01', 'total' => 5000]);
        Order::factory()->create(['ordered_on' => '2026-12-31', 'total' => 99000]);
    }

    public function test_finding(): void
    {
        $id = Product::firstWhere('name', 'Kopi')->id;

        $product = Product::find($id); // null kalau tidak ada
        $product = Product::findOrFail($id); // 404 kalau tidak ada
        $product = Product::firstWhere('name', 'Kopi');
        $exists = Product::where('name', 'Kopi')->exists();
        $names = Product::orderBy('name')->pluck('name', 'id'); // [id => nama], pas untuk pilihan

        $this->assertSame('Kopi', $product->name);
        $this->assertTrue($exists);
        $this->assertSame('Kopi', $names[$id]);
    }

    public function test_conditions(): void
    {
        $products = Product::where('stock', '>', 0)->where('price', '<=', 10000)->get();
        $this->assertSame(['Teh'], $products->pluck('name')->all());

        $products = Product::whereIn('name', ['Kopi', 'Roti'])->get();
        $this->assertCount(2, $products);

        $products = Product::whereBetween('price', [10000, 20000])->get();
        $this->assertCount(2, $products);

        $products = Product::whereNull('image')->get();
        $this->assertCount(3, $products);

        $products = Product::where('stock', 0)->orWhere('price', '<', 10000)->get();
        $this->assertCount(2, $products);

        $orders = Order::whereDate('ordered_on', '2027-01-05')->get();
        $this->assertCount(1, $orders);

        $orders = Order::whereYear('ordered_on', 2027)->whereMonth('ordered_on', 1)->get();
        $this->assertCount(2, $orders);

        $orders = Order::whereBetween('ordered_on', ['2027-01-01', '2027-01-31'])->get();
        $this->assertCount(2, $orders);
    }

    public function test_saving(): void
    {
        $category = Category::updateOrCreate(['name' => 'Minuman'], ['name' => 'Minuman Dingin']);
        $this->assertSame(3, Category::count());

        Product::where('stock', 0)->update(['stock' => 20]); // banyak baris sekaligus
        $this->assertSame(20, Product::firstWhere('name', 'Roti')->stock);

        $product = Product::first();
        $product->increment('stock', 5);
        $product->decrement('stock', 2);
        $this->assertSame(8, $product->fresh()->stock);

        $seen = 0;
        Product::chunkById(200, function ($products) use (&$seen) {
            foreach ($products as $product) {
                $seen++; // data besar diproses per 200 baris
            }
        });
        $this->assertSame(3, $seen);
    }

    public function test_totals(): void
    {
        $count = Product::count();
        $total = Order::whereYear('ordered_on', 2027)->sum('total');
        $average = Product::avg('price');
        $highest = Product::max('price');

        $this->assertSame(3, $count);
        $this->assertEquals(35000, $total);
        $this->assertEqualsWithDelta(13666.67, $average, 0.01);
        $this->assertEquals(18000, $highest);

        $rows = Category::query()
            ->leftJoin('products', 'products.category_id', '=', 'categories.id')
            ->groupBy('categories.id', 'categories.name')
            ->select('categories.name')
            ->selectRaw('COUNT(products.id) AS product_count')
            ->selectRaw('COALESCE(SUM(products.stock * products.price), 0) AS stock_value')
            ->orderByDesc('stock_value')
            ->get();

        $this->assertSame(['Minuman', 'Makanan', 'Kosong'], $rows->pluck('name')->all());
        $this->assertEquals([170000, 0, 0], $rows->pluck('stock_value')->all());
        $this->assertEquals([2, 1, 0], $rows->pluck('product_count')->all());

        $rows = Category::query()
            ->join('products', 'products.category_id', '=', 'categories.id')
            ->groupBy('categories.id', 'categories.name')
            ->select('categories.name')
            ->selectRaw('SUM(products.stock) AS total_stock')
            ->havingRaw('SUM(products.stock) > ?', [10])
            ->get();

        $this->assertSame(['Minuman'], $rows->pluck('name')->all());
    }

    public function test_monthly_report(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            $this->markTestSkipped('MONTH() hanya ada di MySQL.');
        }

        $rows = Order::query()
            ->whereYear('ordered_on', 2027)
            ->selectRaw('MONTH(ordered_on) AS month, COUNT(*) AS order_count, SUM(total) AS income')
            ->groupByRaw('MONTH(ordered_on)')
            ->orderBy('month')
            ->get()
            ->keyBy('month');

        $report = collect(range(1, 12))->map(fn ($month) => [
            'month' => $month,
            'income' => (int) ($rows[$month]->income ?? 0),
        ]);

        $this->assertSame([30000, 5000, 0], $report->take(3)->pluck('income')->all());
        $this->assertCount(12, $report);
    }

    public function test_raw_sql(): void
    {
        $rows = DB::select('SELECT name, price FROM products WHERE price > ? ORDER BY price DESC', [10000]);

        $this->assertSame(['Kopi', 'Roti'], array_column($rows, 'name'));
    }
}
