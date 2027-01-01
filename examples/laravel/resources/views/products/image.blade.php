<x-layout :title="'Gambar: '.$product->name">
    @if ($product->image)
        <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" width="200">
    @endif

    <form method="POST" action="{{ route('products.image.update', $product) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" aria-label="Gambar">
        @error('image')
            <p role="alert">{{ $message }}</p>
        @enderror
        <button>Simpan</button>
    </form>
</x-layout>
