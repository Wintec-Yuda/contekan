<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductImageController extends Controller
{
    public function edit(Product $product)
    {
        return view('products.image', ['product' => $product]);
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'], // maksimal 2 MB
        ]);

        $old = $product->image;
        $product->update(['image' => $request->file('image')->store('products', 'public')]);

        if ($old) {
            Storage::disk('public')->delete($old);
        }

        return back()->with('success', 'Gambar disimpan.');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
            $product->update(['image' => null]);
        }

        return back()->with('success', 'Gambar dihapus.');
    }
}
