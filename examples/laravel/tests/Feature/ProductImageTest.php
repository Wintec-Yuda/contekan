<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_upload_replace_and_delete(): void
    {
        Storage::fake('public');
        $product = Product::factory()->create();
        $url = route('products.image.update', $product);

        $this->put($url, ['image' => UploadedFile::fake()->image('foto.jpg')])->assertSessionHasNoErrors();
        $first = $product->fresh()->image;
        Storage::disk('public')->assertExists($first);
        $this->get(route('products.image.edit', $product))->assertSee('/storage/'.$first, false);

        $this->put($url, ['image' => UploadedFile::fake()->image('baru.png')])->assertSessionHasNoErrors();
        $second = $product->fresh()->image;
        Storage::disk('public')->assertMissing($first)->assertExists($second);

        $this->delete(route('products.image.destroy', $product));
        Storage::disk('public')->assertMissing($second);
        $this->assertNull($product->fresh()->image);

        $this->put($url, ['image' => UploadedFile::fake()->image('lagi.png')]);
        $third = $product->fresh()->image;
        $product->fresh()->delete();
        Storage::disk('public')->assertMissing($third);
    }

    public function test_rejects_wrong_files(): void
    {
        Storage::fake('public');
        $url = route('products.image.update', Product::factory()->create());

        $this->put($url, [])->assertSessionHasErrors('image');
        $this->put($url, ['image' => UploadedFile::fake()->create('a.pdf', 10, 'application/pdf')])->assertSessionHasErrors('image');
        $this->put($url, ['image' => UploadedFile::fake()->image('besar.jpg')->size(3000)])->assertSessionHasErrors('image');
    }
}
