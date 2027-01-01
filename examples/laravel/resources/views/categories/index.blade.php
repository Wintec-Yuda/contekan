<x-admin-layout title="Kategori">
    <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#category-modal">Tambah kategori</button>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr><th>Nama</th><th>Produk</th><th class="text-end">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>{{ $category->name }}</td>
                            <td>{{ $category->products_count }}</td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#category-modal" data-id="{{ $category->id }}" data-name="{{ $category->name }}">Ubah</button>
                                <form class="d-inline" method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-secondary py-4">Belum ada kategori.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $categories->links() }}</div>

    <div class="modal fade" id="category-modal" tabindex="-1" aria-labelledby="category-modal-title" aria-hidden="true">
        <div class="modal-dialog">
            <form class="modal-content" id="category-form" method="POST">
                @csrf
                <input type="hidden" name="_method" value="POST">
                <input type="hidden" name="category_id">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="category-modal-title">Kategori</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label" for="name">Nama</label>
                    <input id="name" name="name" @class(['form-control', 'is-invalid' => $errors->has('name')])>
                    <div class="invalid-feedback">{{ $errors->first('name') }}</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            const modal = document.querySelector('#category-modal');
            const form = document.querySelector('#category-form');

            function fillForm(id, name) {
                form.action = id ? `{{ route('categories.index') }}/${id}` : '{{ route('categories.store') }}';
                form.elements._method.value = id ? 'PUT' : 'POST';
                form.elements.category_id.value = id ?? '';
                form.elements.name.value = name ?? '';
                modal.querySelector('.modal-title').textContent = id ? 'Ubah kategori' : 'Tambah kategori';
            }

            modal.addEventListener('show.bs.modal', (event) => {
                if (!event.relatedTarget) return; // dibuka lewat kode, bukan tombol
                form.elements.name.classList.remove('is-invalid');
                fillForm(event.relatedTarget.dataset.id, event.relatedTarget.dataset.name);
            });

            @if ($errors->any())
                fillForm(@js(old('category_id')), @js(old('name')));
                new bootstrap.Modal(modal).show(); // validasi gagal: buka lagi
            @endif
        </script>
    @endpush
</x-admin-layout>
