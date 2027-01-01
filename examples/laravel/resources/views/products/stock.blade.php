<x-layout title="Stok {{ $product->name }}">
    <p>Stok sekarang: {{ $product->stock }}</p>

    <form method="POST" action="{{ route('products.stock.store', $product) }}">
        @csrf
        <label>Jenis
            <select name="type">
                <option value="in" @selected(old('type') === 'in')>Masuk</option>
                <option value="out" @selected(old('type') === 'out')>Keluar</option>
            </select>
        </label>
        <x-input name="quantity" label="Jumlah" type="number" min="1" />
        <x-input name="note" label="Catatan" />
        <button>Simpan</button>
    </form>

    <table>
        <tr><th>Tanggal</th><th>Masuk</th><th>Keluar</th><th>Sisa</th><th>Catatan</th><th>Oleh</th></tr>
        @forelse ($movements as $movement)
            <tr>
                <td>{{ $movement->created_at->format('d-m-Y H:i') }}</td>
                <td>{{ $movement->type === 'in' ? $movement->quantity : '' }}</td>
                <td>{{ $movement->type === 'out' ? $movement->quantity : '' }}</td>
                <td>{{ $movement->stock_after }}</td>
                <td>{{ $movement->note }}</td>
                <td>{{ $movement->user?->name }}</td>
            </tr>
        @empty
            <tr><td colspan="6">Belum ada catatan.</td></tr>
        @endforelse
    </table>
    {{ $movements->links() }}
</x-layout>
