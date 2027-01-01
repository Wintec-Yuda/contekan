<x-layout :title="'Tag: '.$product->name">
    <form method="POST" action="{{ route('products.tags.update', $product) }}">
        @csrf
        @method('PUT')

        @foreach ($tags as $tag)
            <label>
                <input type="checkbox" name="tags[]" value="{{ $tag->id }}" @checked($product->tags->contains($tag))>
                {{ $tag->name }}
            </label>
        @endforeach

        <button>Simpan</button>
    </form>
</x-layout>
