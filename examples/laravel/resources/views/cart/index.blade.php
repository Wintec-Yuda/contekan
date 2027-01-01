<x-layout title="Keranjang">
    @error('items')
        <p role="alert">{{ $message }}</p>
    @enderror

    @forelse ($products as $product)
        <div>
            {{ $product->name }}, Rp {{ number_format($product->price * $cart[$product->id], 0, ',', '.') }}

            <form method="POST" action="{{ route('cart.update', $product) }}">
                @csrf
                @method('PUT')
                <input type="number" name="quantity" value="{{ $cart[$product->id] }}" min="1" aria-label="Jumlah {{ $product->name }}">
                <button>Ubah</button>
            </form>
            <form method="POST" action="{{ route('cart.destroy', $product) }}">
                @csrf
                @method('DELETE')
                <button>Hapus</button>
            </form>
        </div>
    @empty
        <p>Keranjang masih kosong.</p>
    @endforelse

    @if ($products->isNotEmpty())
        <p>Total: Rp {{ number_format($total, 0, ',', '.') }}</p>

        <form method="POST" action="{{ route('orders.store') }}">
            @csrf
            @foreach ($products as $product)
                <input type="hidden" name="items[{{ $loop->index }}][product_id]" value="{{ $product->id }}">
                <input type="hidden" name="items[{{ $loop->index }}][quantity]" value="{{ $cart[$product->id] }}">
            @endforeach
            <button>Buat pesanan</button>
        </form>
    @endif
</x-layout>
