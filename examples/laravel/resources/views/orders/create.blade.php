<x-layout title="Pesanan baru">
    @if ($errors->any())
        <ul role="alert">
            @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('orders.store') }}">
        @csrf
        <div id="rows"></div>
        <button type="button" id="add-row">Tambah baris</button>
        <p>Total: <strong id="total">Rp 0</strong></p>
        <button>Simpan</button>
    </form>

    <template id="row-template">
        <div class="row">
            <select name="items[__INDEX__][product_id]" aria-label="Produk">
                <option value="" data-price="0">Pilih produk</option>
                @foreach ($products as $product)
                    <option value="{{ $product->id }}" data-price="{{ $product->price }}">{{ $product->name }}</option>
                @endforeach
            </select>
            <input type="number" name="items[__INDEX__][quantity]" value="1" min="1" aria-label="Jumlah">
            <button type="button" class="remove-row">Hapus</button>
        </div>
    </template>

    @push('scripts')
        <script>
            const rows = document.querySelector('#rows');
            const template = document.querySelector('#row-template');
            let index = 0;

            function addRow(item = {}) {
                rows.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__INDEX__', index++));
                const row = rows.lastElementChild;
                if (item.product_id) row.querySelector('select').value = item.product_id;
                if (item.quantity) row.querySelector('input').value = item.quantity;
                updateTotal();
            }

            function updateTotal() {
                let total = 0;
                rows.querySelectorAll('.row').forEach((row) => {
                    const price = Number(row.querySelector('select').selectedOptions[0].dataset.price);
                    total += price * Number(row.querySelector('input').value);
                });
                document.querySelector('#total').textContent = 'Rp ' + total.toLocaleString('id-ID');
            }

            document.querySelector('#add-row').addEventListener('click', () => addRow());
            rows.addEventListener('input', updateTotal);
            rows.addEventListener('click', (event) => {
                if (!event.target.matches('.remove-row')) return;
                event.target.closest('.row').remove();
                updateTotal();
            });

            // isi lama muncul lagi kalau validasi gagal
            const oldItems = Object.values(@js(old('items', [])));
            oldItems.length ? oldItems.forEach((item) => addRow(item)) : addRow();
        </script>
    @endpush
</x-layout>
