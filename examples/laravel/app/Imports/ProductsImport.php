<?php

namespace App\Imports;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class ProductsImport implements SkipsEmptyRows, ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row): ?Model
    {
        // kunci dari judul kolom: "Nama Produk" jadi nama_produk
        return new Product([
            'category_id' => Category::firstOrCreate(['name' => $row['kategori']])->id,
            'name' => $row['nama'],
            'price' => $row['harga'],
            'stock' => $row['stok'],
        ]);
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'max:100', 'distinct', 'unique:products,name'],
            'kategori' => ['required'],
            'harga' => ['required', 'integer', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
        ];
    }
}
