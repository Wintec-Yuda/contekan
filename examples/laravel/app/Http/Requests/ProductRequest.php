<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['price' => str_replace('.', '', (string) $this->input('price'))]); // "15.000" jadi 15000
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:100', Rule::unique('products')->ignore($this->route('product'))],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'integer' => ':attribute harus berupa angka.',
            'min' => ':attribute minimal :min.',
            'max' => ':attribute maksimal :max karakter.',
            'exists' => ':attribute tidak ditemukan.',
            'name.unique' => 'Nama produk ini sudah ada.',
        ];
    }

    public function attributes(): array
    {
        return ['category_id' => 'Kategori', 'name' => 'Nama', 'price' => 'Harga', 'stock' => 'Stok'];
    }
}
