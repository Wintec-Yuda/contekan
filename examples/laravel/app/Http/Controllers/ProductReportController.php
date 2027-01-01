<?php

namespace App\Http\Controllers;

use App\Exports\ProductsExport;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ProductReportController extends Controller
{
    public function pdf(Request $request)
    {
        $products = Product::with('category')
            ->filter($request->only(['search', 'category_id']))
            ->orderBy('name')
            ->get();

        $pdf = Pdf::loadView('reports.products-pdf', ['products' => $products])->setPaper('a4', 'portrait');

        return $request->boolean('download')
            ? $pdf->download('produk.pdf')
            : $pdf->stream('produk.pdf'); // tampil di browser
    }

    public function excel(Request $request)
    {
        $filters = $request->only(['search', 'category_id']);

        return Excel::download(new ProductsExport($filters), 'produk.xlsx');
    }
}
