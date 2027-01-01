<?php

namespace App\Http\Controllers;

use App\Jobs\SendOrderEmail;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function create()
    {
        return view('orders.create', ['products' => Product::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'distinct', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $order = DB::transaction(function () use ($request, $data) {
            $order = Order::create([
                'user_id' => $request->user()->id,
                'number' => Order::nextNumber(),
                'ordered_on' => now(),
                'quantity' => 0,
                'total' => 0,
            ]);

            foreach ($data['items'] as $item) {
                $product = Product::lockForUpdate()->find($item['product_id']); // pembeli lain menunggu

                if ($product->stock < $item['quantity']) {
                    throw ValidationException::withMessages(['items' => "Stok {$product->name} tinggal {$product->stock}."]);
                }

                $product->decrement('stock', $item['quantity']);
                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                ]);
            }

            $order->update([
                'quantity' => $order->items->sum('quantity'),
                'total' => $order->items->sum(fn ($item) => $item->quantity * $item->price),
            ]);

            return $order;
        });

        SendOrderEmail::dispatch($order);
        $request->session()->forget('cart'); // kosongkan keranjang

        return redirect()->route('orders.create')->with('success', "Pesanan {$order->number} tersimpan.");
    }
}
