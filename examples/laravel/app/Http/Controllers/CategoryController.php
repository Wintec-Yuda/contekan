<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        return view('categories.index', [
            'categories' => Category::withCount('products')->orderBy('name')->paginate(10),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories'],
        ], $this->messages());
        Category::create($data);

        return back()->with('success', 'Kategori ditambahkan.');
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories')->ignore($category)],
        ], $this->messages());
        $category->update($data);

        return back()->with('success', 'Kategori diubah.');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->exists()) {
            return back()->with('error', 'Kategori ini masih punya produk.');
        }
        $category->delete();

        return back()->with('success', 'Kategori dihapus.');
    }

    private function messages(): array
    {
        return ['name.required' => 'Nama wajib diisi.', 'name.unique' => 'Nama ini sudah ada.'];
    }
}
