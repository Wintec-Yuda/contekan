<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class ProductReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_pdf(): void
    {
        Product::factory(3)->create();

        $response = $this->get(route('reports.products.pdf'))->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $response->getContent());
        $this->assertStringContainsString('inline', $response->headers->get('content-disposition'));

        $response = $this->get(route('reports.products.pdf', ['download' => 1]));
        $this->assertStringContainsString('attachment', $response->headers->get('content-disposition'));
    }

    public function test_excel_follows_the_filter_and_keeps_types(): void
    {
        $category = Category::factory()->create(['name' => 'Minuman']);
        Product::factory()->for($category)->create(['name' => '=1+1', 'price' => 18000, 'stock' => 0]);
        Product::factory()->for($category)->create(['name' => '0812345678901234', 'price' => 5000]);
        Product::factory()->create(['name' => 'Roti']);

        $response = $this->get(route('reports.products.excel', ['category_id' => $category->id]))->assertDownload('produk.xlsx');
        $sheet = IOFactory::load($response->getFile()->getPathname())->getActiveSheet();

        $this->assertSame(3, $sheet->getHighestRow());
        $this->assertSame(['Nama', 'Kategori', 'Harga', 'Stok', 'Dibuat'], $sheet->rangeToArray('A1:E1')[0]);

        // urutan simbol beda di SQLite dan MySQL, jadi barisnya dicari dulu
        $row = $sheet->getCell('A2')->getValue() === '=1+1' ? 2 : 3;
        $other = $row === 2 ? 3 : 2;
        $this->assertSame('=1+1', $sheet->getCell("A{$row}")->getValue());
        $this->assertSame('s', $sheet->getCell("A{$row}")->getDataType());
        $this->assertSame(18000, $sheet->getCell("C{$row}")->getValue());
        $this->assertSame('18,000', $sheet->getCell("C{$row}")->getFormattedValue());
        $this->assertSame(0, $sheet->getCell("D{$row}")->getValue());
        $this->assertSame('0812345678901234', $sheet->getCell("A{$other}")->getValue());
    }
}
