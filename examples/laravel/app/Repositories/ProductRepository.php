<?php

namespace App\Repositories;

use Illuminate\Support\Collection;

interface ProductRepository
{
    public function lowStock(int $limit): Collection;
}
