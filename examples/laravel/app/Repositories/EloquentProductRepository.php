<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Support\Collection;

class EloquentProductRepository implements ProductRepository
{
    public function lowStock(int $limit): Collection
    {
        return Product::where('stock', '<=', $limit)->orderBy('stock')->get(['id', 'name', 'stock']);
    }
}
