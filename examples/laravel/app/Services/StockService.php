<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockService
{
    public function move(Product $product, string $type, int $quantity, ?string $note = null): StockMovement
    {
        return DB::transaction(function () use ($product, $type, $quantity, $note) {
            $product = Product::lockForUpdate()->findOrFail($product->id); // baca stok terbaru, yang lain menunggu
            $after = $type === 'in' ? $product->stock + $quantity : $product->stock - $quantity;

            if ($after < 0) {
                throw ValidationException::withMessages(['quantity' => "Stok tinggal {$product->stock}."]);
            }

            $product->update(['stock' => $after]);

            return $product->stockMovements()->create([
                'user_id' => auth()->id(),
                'type' => $type,
                'quantity' => $quantity,
                'stock_after' => $after,
                'note' => $note,
            ]);
        });
    }
}
