<?php

namespace App\Http\Controllers;

use App\Repositories\ProductRepository;

class LowStockController extends Controller
{
    public function __invoke(ProductRepository $products)
    {
        return $products->lowStock(5);
    }
}
