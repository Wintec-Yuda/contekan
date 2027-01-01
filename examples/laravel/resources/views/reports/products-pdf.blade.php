<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 1.5cm; }
        body { font-family: sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 5px; text-align: left; }
        .number { text-align: right; }
    </style>
</head>
<body>
    <img src="{{ public_path('images/logo.png') }}" height="40">
    <h2>Laporan Produk</h2>
    <p>Dicetak {{ now()->format('d-m-Y H:i') }}</p>

    <table>
        <thead>
            <tr><th>No</th><th>Nama</th><th>Kategori</th><th class="number">Harga</th><th class="number">Stok</th></tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name }}</td>
                    <td class="number">{{ number_format($product->price, 0, ',', '.') }}</td>
                    <td class="number">{{ $product->stock }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
