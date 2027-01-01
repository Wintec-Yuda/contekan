<x-layout title="Pilih produk">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <select id="category" aria-label="Kategori">
        <option value="">Pilih kategori</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
        @endforeach
    </select>

    <select id="product" aria-label="Produk" disabled>
        <option value="">Pilih produk</option>
    </select>

    <p id="message" role="status"></p>

    @push('scripts')
        <script>
            const category = document.querySelector('#category');
            const product = document.querySelector('#product');
            const message = document.querySelector('#message');

            category.addEventListener('change', async () => {
                product.replaceChildren(new Option('Pilih produk', ''));
                product.disabled = true;
                message.textContent = '';
                if (!category.value) return;

                try {
                    const response = await fetch(`/categories/${category.value}/products`, { headers: { Accept: 'application/json' } });
                    if (!response.ok) throw new Error(response.status);

                    for (const item of await response.json()) product.add(new Option(item.name, item.id));
                    product.disabled = false;
                } catch {
                    message.textContent = 'Gagal memuat produk. Coba lagi.';
                }
            });

            // POST: token CSRF wajib ikut
            async function postJson(url, data) {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify(data),
                });
                const body = await response.json();
                if (response.status === 422) return { errors: body.errors }; // { name: ['...'] }
                if (!response.ok) throw new Error(body.message);
                return body;
            }
        </script>
    @endpush
</x-layout>
