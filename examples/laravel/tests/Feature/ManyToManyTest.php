<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Tag;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ManyToManyTest extends TestCase
{
    use RefreshDatabase;

    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->product = Product::factory()->create();
        Tag::factory(3)->sequence(fn ($sequence) => ['id' => $sequence->index + 1])->create(); // id 1, 2, 3
    }

    private function tagIds(): array
    {
        return $this->product->tags()->orderBy('tags.id')->pluck('tags.id')->all();
    }

    public function test_attach_detach_and_sync(): void
    {
        $product = $this->product;

        $product->tags()->attach([1, 2]);
        $this->assertSame([1, 2], $this->tagIds());

        $product->tags()->detach(1);
        $this->assertSame([2], $this->tagIds());

        $product->tags()->sync([1, 3]);
        $this->assertSame([1, 3], $this->tagIds());

        $product->tags()->syncWithoutDetaching([2, 3]);
        $this->assertSame([1, 2, 3], $this->tagIds());
    }

    public function test_pivot_column(): void
    {
        $product = $this->product;

        $product->tags()->attach(1, ['is_primary' => true]);
        $this->assertEquals(1, $product->tags->first()->pivot->is_primary);

        $product->tags()->updateExistingPivot(1, ['is_primary' => false]);
        $this->assertEquals(0, $product->fresh()->tags->first()->pivot->is_primary);

        $product->tags()->sync([1 => ['is_primary' => true], 2]);
        $this->assertSame([1, 2], $this->tagIds());
        $this->assertSame([1], $product->tags()->wherePivot('is_primary', true)->pluck('tags.id')->all());
    }

    public function test_reading(): void
    {
        $this->product->tags()->attach([1, 2]);
        Product::factory()->create();
        Tag::find(1)->update(['name' => 'Promo']);

        $products = Product::with('tags')->get();
        $this->assertTrue($products->every->relationLoaded('tags'));

        $products = Product::whereHas('tags', fn ($query) => $query->where('name', 'Promo'))->get();
        $this->assertSame([$this->product->id], $products->modelKeys());

        $products = Product::withCount('tags')->get();
        $this->assertSame([2, 0], $products->pluck('tags_count')->all());
    }

    public function test_attaching_twice_fails(): void
    {
        $this->product->tags()->attach(1);

        $this->expectException(UniqueConstraintViolationException::class);
        $this->product->tags()->attach(1);
    }

    public function test_deleting_a_product_clears_the_pivot(): void
    {
        $this->product->tags()->attach([1, 2]);
        $this->product->delete();

        $this->assertSame(0, DB::table('product_tag')->count());
    }

    public function test_form_saves_and_clears_tags(): void
    {
        $url = route('products.tags.update', $this->product);

        $this->put($url, ['tags' => ['1', '3']])->assertRedirect();
        $this->assertSame([1, 3], $this->tagIds());

        $html = $this->get(route('products.tags.edit', $this->product))->assertOk()->getContent();
        $this->assertSame(2, substr_count($html, 'checked'.'>') + substr_count($html, 'checked >'));

        $this->put($url, ['tags' => ['99']])->assertSessionHasErrors('tags.0');
        $this->assertSame([1, 3], $this->tagIds());

        $this->put($url, [])->assertRedirect(); // tidak ada yang dicentang
        $this->assertSame([], $this->tagIds());
    }
}
