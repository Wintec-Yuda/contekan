<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = $request->session()->get('cart', []); // [id produk => jumlah]
        $products = Product::whereIn('id', array_keys($cart))->orderBy('name')->get();

        return view('cart.index', [
            'cart' => $cart,
            'products' => $products,
            'total' => $products->sum(fn ($product) => $product->price * $cart[$product->id]),
        ]);
    }

    public function store(Request $request, Product $product)
    {
        $cart = $request->session()->get('cart', []);
        $cart[$product->id] = ($cart[$product->id] ?? 0) + 1; // sudah ada: tambah satu
        $request->session()->put('cart', $cart);

        return back()->with('success', "{$product->name} masuk keranjang.");
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:1000']]);
        $request->session()->put("cart.{$product->id}", (int) $data['quantity']);

        return redirect()->route('cart.index');
    }

    public function destroy(Request $request, Product $product)
    {
        $request->session()->forget("cart.{$product->id}");

        return redirect()->route('cart.index');
    }
}
