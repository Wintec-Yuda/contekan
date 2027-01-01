<x-layout :title="$product->exists ? 'Ubah produk' : 'Tambah produk'">
    <form method="POST" action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}">
        @csrf
        @method($product->exists ? 'PUT' : 'POST')

        <x-input name="name" label="Nama" :value="$product->name" />
        <x-input name="price" label="Harga" :value="$product->price" inputmode="numeric" />
        <x-input name="stock" label="Stok" :value="$product->stock" type="number" min="0" />

        <label for="category_id">Kategori</label>
        <select id="category_id" name="category_id">
            <option value="">Pilih kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <p role="alert">{{ $message }}</p>
        @enderror

        <button>Simpan</button>
    </form>
</x-layout>
