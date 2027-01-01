<?php

namespace App\Http\Controllers;

use App\Imports\ProductsImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;

class ProductImportController extends Controller
{
    public function create()
    {
        return view('products.import');
    }

    public function store(Request $request)
    {
        $request->validate(['file' => ['required', 'file', 'mimes:xlsx,csv,txt', 'max:5120']]);

        try {
            Excel::import(new ProductsImport, $request->file('file'));
        } catch (ValidationException $e) {
            $messages = collect($e->failures())->map(fn ($failure) => "Baris {$failure->row()}: ".implode(', ', $failure->errors()));

            return back()->withErrors($messages->all());
        }

        return redirect()->route('products.index')->with('success', 'Data berhasil diimpor.');
    }
}
