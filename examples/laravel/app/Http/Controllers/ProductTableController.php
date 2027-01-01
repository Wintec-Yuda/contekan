<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Yajra\DataTables\Facades\DataTables;

class ProductTableController extends Controller
{
    public function index()
    {
        return view('products.table');
    }

    public function data()
    {
        $products = Product::with('category')->select('products.*');

        return DataTables::eloquent($products)
            ->addIndexColumn()
            ->addColumn('category', fn (Product $product) => $product->category->name)
            ->editColumn('price', fn (Product $product) => 'Rp '.number_format($product->price, 0, ',', '.'))
            ->addColumn('action', fn (Product $product) => '<a href="'.route('products.edit', $product).'">Ubah</a>')
            ->rawColumns(['action']) // hanya kolom ini yang boleh berisi HTML
            ->toJson();
    }
}
