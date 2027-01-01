<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_categories(): void
    {
        $this->post('/categories', ['name' => 'Minuman'])->assertSessionHasNoErrors();
        $this->post('/categories', ['name' => 'Minuman'])->assertSessionHasErrors('name');
        $category = Category::first();
        $this->put("/categories/{$category->id}", ['name' => 'Minuman'])->assertSessionHasNoErrors();
        $this->put("/categories/{$category->id}", ['name' => 'Kopi'])->assertSessionHasNoErrors();
        $this->get('/categories')->assertOk()->assertSee('Kopi');

        $product = Product::factory()->for($category)->create();
        $this->delete("/categories/{$category->id}")->assertSessionHas('error');
        $product->delete();
        $this->delete("/categories/{$category->id}")->assertSessionHas('success');
        $this->assertDatabaseCount('categories', 0);
    }

    public function test_sales_report(): void
    {
        $product = Product::factory()->create(['name' => 'Kopi']);
        foreach ([['2027-01-01', 1000], ['2027-01-31', 2000], ['2027-01-31', 500], ['2027-02-01', 9000]] as [$date, $total]) {
            $order = Order::factory()->create(['ordered_on' => $date, 'total' => $total]);
            $order->items()->create(['product_id' => $product->id, 'quantity' => 2, 'price' => 1]);
        }
        Order::factory()->create(['ordered_on' => '2027-01-05', 'total' => 7777, 'status' => 'draft']);

        $response = $this->get('/reports/sales?from=2027-01-01&to=2027-01-31')->assertOk();

        $this->assertSame(3, $response['orderCount']);
        $this->assertEquals(3500, $response['income']);
        $this->assertSame(['01-01', '31-01'], $response['labels']->all());
        $this->assertSame([1000, 2500], $response['values']->all());
        $response->assertSee('Kopi: 6 terjual');
        $this->get('/reports/sales')->assertOk();
        $this->get('/reports/sales?from=2027-02-01&to=2027-01-01')->assertSessionHasErrors('to');
    }

    public function test_datatable(): void
    {
        $drinks = Category::factory()->create(['name' => 'Minuman']);
        Product::factory()->for($drinks)->create(['name' => '<b>Kopi</b>', 'price' => 18000]);
        Product::factory()->for($drinks)->create(['name' => 'Teh', 'price' => 8000]);
        Product::factory()->for(Category::factory()->create(['name' => 'Makanan']))->create(['name' => 'Roti']);
        $this->get('/products/table')->assertOk();

        $columns = [['data' => 'DT_RowIndex', 'searchable' => 'false', 'orderable' => 'false'], ['data' => 'name', 'searchable' => 'true', 'orderable' => 'true'], ['data' => 'category', 'name' => 'category.name', 'searchable' => 'true', 'orderable' => 'true'], ['data' => 'price', 'searchable' => 'false', 'orderable' => 'true']];
        $query = http_build_query(['draw' => 1, 'start' => 0, 'length' => 10, 'columns' => $columns, 'search' => ['value' => 'minum'], 'order' => [['column' => 3, 'dir' => 'desc']]]);

        $this->getJson("/products/table/data?{$query}")->assertOk()
            ->assertJsonPath('recordsTotal', 3)
            ->assertJsonPath('recordsFiltered', 2)
            ->assertJsonPath('data.0.name', '&lt;b&gt;Kopi&lt;/b&gt;')
            ->assertJsonPath('data.0.price', 'Rp 18.000')
            ->assertJsonPath('data.1.category', 'Minuman');
    }
}
