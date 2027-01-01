<x-layout title="Dokumen saya">
    <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="file" name="files[]" multiple accept=".pdf,.jpg,.jpeg,.png" aria-label="Pilih file">
        @foreach ($errors->all() as $message)
            <p role="alert">{{ $message }}</p>
        @endforeach
        <button>Unggah</button>
    </form>

    @forelse ($documents as $document)
        <div>
            <a href="{{ route('documents.show', $document) }}">{{ $document->name }}</a>
            ({{ number_format($document->size / 1024, 0, ',', '.') }} KB)
            <form method="POST" action="{{ route('documents.destroy', $document) }}">
                @csrf
                @method('DELETE')
                <button>Hapus</button>
            </form>
        </div>
    @empty
        <p>Belum ada file.</p>
    @endforelse
</x-layout>
