<h1>Terima kasih, {{ $order->user->name }}</h1>
<p>Pesanan {{ $order->number }} sudah kami terima.</p>
<p>Total: Rp {{ number_format($order->total, 0, ',', '.') }}</p>
