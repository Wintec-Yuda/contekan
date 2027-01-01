<x-layout title="Tabel produk">
    @push('styles')
        <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">
    @endpush

    <table id="products">
        <thead>
            <tr><th>No</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
        </thead>
    </table>

    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
        <script>
            new DataTable('#products', {
                processing: true,
                serverSide: true,
                ajax: '{{ route('products.table.data') }}',
                order: [[1, 'asc']],
                columns: [
                    { data: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'name' },
                    { data: 'category', name: 'category.name' },
                    { data: 'price', searchable: false },
                    { data: 'stock', searchable: false },
                    { data: 'action', orderable: false, searchable: false },
                ],
            });
        </script>
    @endpush
</x-layout>
