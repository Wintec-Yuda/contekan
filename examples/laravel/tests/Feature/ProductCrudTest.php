<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCrudTest extends TestCase
{
    use RefreshDatabase;

    private function input(array $changes = []): array
    {
        return ['category_id' => Category::factory()->create()->id, 'name' => 'Kopi Susu', 'price' => '18.000', 'stock' => '5', ...$changes];
    }

    public function test_create_update_delete(): void
    {
        $this->get(route('products.create'))->assertOk()->assertSee('Tambah produk');

        $this->post(route('products.store'), $this->input())->assertRedirect(route('products.index'));
        $product = Product::sole();
        $this->assertSame(18000, $product->price);
        $this->get(route('products.index'))->assertSee('Produk ditambahkan.')->assertSee('Rp 18.000');

        $this->get(route('products.edit', $product))->assertOk()->assertSee('value="Kopi Susu"', false)->assertSee('selected', false);

        $this->put(route('products.update', $product), $this->input(['price' => '20000']))->assertRedirect(route('products.index'));
        $this->assertSame(20000, $product->fresh()->price);

        $this->delete(route('products.destroy', $product))->assertRedirect(route('products.index'));
        $this->assertModelMissing($product);
    }

    public function test_validation_messages(): void
    {
        $this->post(route('products.store'), [])->assertSessionHasErrors([
            'name' => 'Nama wajib diisi.',
            'price' => 'Harga wajib diisi.',
            'category_id' => 'Kategori wajib diisi.',
        ]);

        $this->post(route('products.store'), $this->input(['price' => '-5', 'category_id' => 9999]))->assertSessionHasErrors([
            'price' => 'Harga minimal 0.',
            'category_id' => 'Kategori tidak ditemukan.',
        ]);

        Product::factory()->create(['name' => 'Kopi Susu']);
        $this->post(route('products.store'), $this->input())->assertSessionHasErrors(['name' => 'Nama produk ini sudah ada.']);
    }

    public function test_form_shows_errors_and_old_input(): void
    {
        $this->from(route('products.create'))->followingRedirects()
            ->post(route('products.store'), $this->input(['name' => '', 'stock' => '7']))
            ->assertSee('Nama wajib diisi.')
            ->assertSee('value="7"', false);
    }

    public function test_json_request_gets_422(): void
    {
        $this->postJson(route('products.store'), [])->assertUnprocessable()->assertJsonValidationErrors('name');
    }

    public function test_search_filter_sort_and_pages(): void
    {
        $drinks = Category::factory()->create(['name' => 'Minuman']);
        $food = Category::factory()->create(['name' => 'Makanan']);
        Product::factory(12)->for($drinks)->sequence(fn ($s) => ['name' => "Teh {$s->index}", 'price' => 1000 * ($s->index + 1)])->create();
        Product::factory()->for($food)->create(['name' => 'Roti Bakar', 'price' => 50000]);

        $names = fn (array $query) => $this->get(route('products.index', $query))->assertOk()->viewData('products')->pluck('name')->all();

        $this->assertSame(['Roti Bakar'], $names(['search' => 'roti']));
        $this->assertSame(['Roti Bakar'], $names(['search' => 'Makan']));
        $this->assertSame([], $names(['search' => 'roti', 'category_id' => $drinks->id]));
        $this->assertSame('Roti Bakar', $names(['sort' => 'price', 'direction' => 'desc'])[0]);
        $this->assertSame('Teh 0', $names(['sort' => 'price', 'direction' => 'asc'])[0]);
        $this->assertCount(10, $names(['sort' => 'password; drop table']));
        $this->assertCount(2, $names(['category_id' => $drinks->id, 'page' => 2]));

        $this->get(route('products.index', ['category_id' => $drinks->id]))->assertSee('category_id='.$drinks->id.'&amp;page=2', false);
        $this->get(route('products.index', ['search' => 'zzz']))->assertSee('Produk tidak ditemukan.');
    }
}
