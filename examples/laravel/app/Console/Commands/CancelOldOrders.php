<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;

class CancelOldOrders extends Command
{
    protected $signature = 'orders:cancel-old {--days=3}';

    protected $description = 'Batalkan pesanan yang belum dibayar';

    public function handle(): int
    {
        $count = Order::where('status', 'draft')
            ->where('created_at', '<', now()->subDays((int) $this->option('days')))
            ->update(['status' => 'cancelled']);

        $this->info("{$count} pesanan dibatalkan.");

        return self::SUCCESS;
    }
}
