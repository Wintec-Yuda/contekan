<?php

namespace App\Exports;

use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use PhpOffice\PhpSpreadsheet\Cell\StringValueBinder;

class ProductsExport extends StringValueBinder implements FromQuery, ShouldAutoSize, WithColumnFormatting, WithCustomValueBinder, WithHeadings, WithMapping, WithStrictNullComparison
{
    public function __construct(private array $filters = [])
    {
        $this->setNumericConversion(false); // angka tetap angka, teks tetap teks
    }

    public function query(): Builder
    {
        return Product::with('category')->filter($this->filters)->orderBy('name');
    }

    public function headings(): array
    {
        return ['Nama', 'Kategori', 'Harga', 'Stok', 'Dibuat'];
    }

    public function map(mixed $product): array
    {
        return [
            $product->name,
            $product->category->name,
            $product->price,
            $product->stock,
            $product->created_at->format('d-m-Y'),
        ];
    }

    public function columnFormats(): array
    {
        return ['C' => '#,##0'];
    }
}
