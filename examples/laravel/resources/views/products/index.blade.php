<x-layout title="Produk">
    <form method="GET">
        <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari produk" aria-label="Cari produk">
        <select name="category_id" aria-label="Kategori">
            <option value="">Semua kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <button>Cari</button>
    </form>

    <p>
        <a href="{{ route('products.create') }}">Tambah produk</a>
        <a href="{{ route('reports.products.pdf', request()->query()) }}" target="_blank">PDF</a>
        <a href="{{ route('reports.products.excel', request()->query()) }}">Excel</a>
    </p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th><a href="{{ request()->fullUrlWithQuery(['sort' => 'price', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc']) }}">Harga</a></th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>{{ $products->firstItem() + $loop->index }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name }}</td>
                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>
                        <a href="{{ route('products.edit', $product) }}">Ubah</a>
                        <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button>Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Produk tidak ditemukan.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $products->links() }}
</x-layout>
