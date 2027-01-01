<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ProductImportTest extends TestCase
{
    use RefreshDatabase;

    private function import(string $csv)
    {
        return $this->post(route('products.import.store'), ['file' => UploadedFile::fake()->createWithContent('produk.csv', $csv)]);
    }

    public function test_import(): void
    {
        $this->get(route('products.import.create'))->assertOk();
        $this->import("Nama,Kategori,Harga,Stok\nKopi,Minuman,18000,5\nTeh,Minuman,8000,0\n")->assertSessionHasNoErrors()->assertRedirect(route('products.index'));

        $this->assertSame(['Kopi', 'Teh'], Product::orderBy('id')->pluck('name')->all());
        $this->assertSame('Minuman', Product::first()->category->name);
        $this->assertSame(0, Product::firstWhere('name', 'Teh')->stock);
    }

    public function test_one_bad_row_cancels_everything(): void
    {
        $this->import("Nama,Kategori,Harga,Stok\nKopi,Minuman,18000,5\nTeh,Minuman,gratis,1\n")->assertSessionHasErrors();

        $this->assertStringStartsWith('Baris 3: ', session('errors')->first());
        $this->assertSame(0, Product::count());
    }
}
