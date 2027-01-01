<x-layout title="Pilih produk">
    @push('styles')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    @endpush

    <label for="product">Produk</label>
    <select id="product" name="product_id" style="width: 300px">
        <option value=""></option>
        @foreach ($products as $product)
            <option value="{{ $product->id }}">{{ $product->name }}</option>
        @endforeach
    </select>

    @foreach ($products as $product)
        <form method="POST" action="{{ route('products.destroy', $product) }}" data-confirm="Hapus {{ $product->name }}?">
            @csrf
            @method('DELETE')
            <button>Hapus {{ $product->name }}</button>
        </form>
    @endforeach

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            // pilihan yang bisa dicari
            $('#product').select2({ placeholder: 'Ketik nama produk', allowClear: true });

            // tanya dulu sebelum form dengan data-confirm terkirim
            document.querySelectorAll('form[data-confirm]').forEach((form) => {
                form.addEventListener('submit', async (event) => {
                    event.preventDefault();
                    const result = await Swal.fire({
                        title: form.dataset.confirm,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, hapus',
                        cancelButtonText: 'Batal',
                    });
                    if (result.isConfirmed) form.submit();
                });
            });

            // pesan sukses di pojok, hilang sendiri
            @if (session('success'))
                Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: @js(session('success')), timer: 3000, showConfirmButton: false });
            @endif
        </script>
    @endpush
</x-layout>
