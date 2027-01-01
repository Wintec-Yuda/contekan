<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        return view('documents.index', [
            'documents' => Document::where('user_id', $request->user()->id)->latest('id')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'files' => ['required', 'array', 'max:5'], // paling banyak 5 file
            'files.*' => ['file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'], // setiap file 5 MB
        ]);

        foreach ($request->file('files') as $file) {
            Document::create([
                'user_id' => $request->user()->id,
                'name' => $file->getClientOriginalName(),
                'path' => $file->store('documents', 'local'), // local: tidak bisa dibuka dari luar
                'size' => $file->getSize(),
            ]);
        }

        return back()->with('success', 'File disimpan.');
    }

    public function show(Request $request, Document $document)
    {
        abort_if($document->user_id !== $request->user()->id, 403);

        return Storage::disk('local')->download($document->path, $document->name);
    }

    public function destroy(Request $request, Document $document)
    {
        abort_if($document->user_id !== $request->user()->id, 403);

        Storage::disk('local')->delete($document->path);
        $document->delete();

        return back()->with('success', 'File dihapus.');
    }
}
