<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Tag;
use Illuminate\Http\Request;

class ProductTagController extends Controller
{
    public function edit(Product $product)
    {
        return view('products.tags', ['product' => $product->load('tags'), 'tags' => Tag::all()]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'tags' => ['array'],
            'tags.*' => ['integer', 'exists:tags,id'],
        ]);

        $product->tags()->sync($data['tags'] ?? []);

        return back()->with('success', 'Tag disimpan.');
    }
}
