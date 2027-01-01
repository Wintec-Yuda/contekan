<x-layout title="Laporan penjualan">
    <form method="GET">
        <input type="date" name="from" value="{{ $from }}" aria-label="Dari tanggal">
        <input type="date" name="to" value="{{ $to }}" aria-label="Sampai tanggal">
        <button>Tampilkan</button>
    </form>

    <p>Pesanan: <strong>{{ $orderCount }}</strong></p>
    <p>Pendapatan: <strong>Rp {{ number_format($income, 0, ',', '.') }}</strong></p>

    <div style="height: 300px">
        <canvas id="sales-chart" role="img" aria-label="Grafik pendapatan per hari"></canvas>
    </div>

    <h2>Produk terlaris</h2>
    <ol>
        @forelse ($topProducts as $product)
            <li>{{ $product->name }}: {{ $product->sold }} terjual</li>
        @empty
            <li>Belum ada penjualan.</li>
        @endforelse
    </ol>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
        <script>
            new Chart(document.querySelector('#sales-chart'), {
                type: 'bar', // atau line, pie, doughnut
                data: {
                    labels: @js($labels),
                    datasets: [{ label: 'Pendapatan', data: @js($values) }],
                },
                options: {
                    maintainAspectRatio: false, // ikuti tinggi div pembungkusnya
                    scales: { y: { ticks: { callback: (value) => 'Rp ' + value.toLocaleString('id-ID') } } },
                },
            });
        </script>
    @endpush
</x-layout>
