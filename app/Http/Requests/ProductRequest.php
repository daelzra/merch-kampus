<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    /**
     * Akses sudah dijaga middleware auth, jadi di sini cukup diizinkan.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi dipakai bersama oleh store dan update.
     */
    public function rules(): array
    {
        // Saat update, {product} terisi model; saat store, nilainya null.
        $product = $this->route('product');

        return [
            'name' => ['required', 'string', 'max:100', Rule::unique('products', 'name')->ignore($product?->id)],
            'category' => ['required', Rule::in(array_keys(Product::CATEGORIES))],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Pesan validasi dalam bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama produk wajib diisi.',
            'name.unique' => 'Nama produk sudah dipakai, gunakan nama lain.',
            'name.max' => 'Nama produk maksimal :max karakter.',
            'category.required' => 'Kategori wajib dipilih.',
            'category.in' => 'Kategori yang dipilih tidak valid.',
            'price.required' => 'Harga wajib diisi.',
            'price.integer' => 'Harga harus berupa bilangan bulat.',
            'price.min' => 'Harga tidak boleh kurang dari :min.',
            'stock.required' => 'Stok wajib diisi.',
            'stock.integer' => 'Stok harus berupa bilangan bulat.',
            'stock.min' => 'Stok tidak boleh kurang dari :min.',
            'description.max' => 'Deskripsi maksimal :max karakter.',
        ];
    }
}