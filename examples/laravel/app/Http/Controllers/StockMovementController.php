<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\StockService;
use Illuminate\Http\Request;

class StockMovementController extends Controller
{
    public function index(Product $product)
    {
        return view('products.stock', [
            'product' => $product,
            'movements' => $product->stockMovements()->with('user')->latest('id')->paginate(20),
        ]);
    }

    public function store(Request $request, Product $product, StockService $stock)
    {
        $data = $request->validate([
            'type' => ['required', 'in:in,out'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100000'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $stock->move($product, $data['type'], $data['quantity'], $data['note'] ?? null);

        return back()->with('success', 'Stok dicatat.');
    }
}
