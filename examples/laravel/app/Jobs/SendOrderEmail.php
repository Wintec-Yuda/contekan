<?php

namespace App\Jobs;

use App\Mail\OrderCreated;
use App\Models\Order;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendOrderEmail implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $backoff = 30; // detik sebelum dicoba lagi

    public function __construct(public Order $order) {}

    public function handle(): void
    {
        Mail::to($this->order->user->email)->send(new OrderCreated($this->order));
    }
}
