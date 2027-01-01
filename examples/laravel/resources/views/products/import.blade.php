<x-layout title="Impor produk">
    @if ($errors->any())
        <ul role="alert">
            @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('products.import.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="file" name="file" accept=".xlsx,.csv" aria-label="File Excel">
        <button>Impor</button>
    </form>
</x-layout>
