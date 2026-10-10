<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MenuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $outletId = $this->user()->outlet_id;
        $menu = $this->route('menu');

        return [
            'category_id' => ['required', 'exists:categories,id'],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('menus', 'name')
                    ->where(fn ($query) => $query->where('outlet_id', $outletId))
                    ->ignore($menu?->id),
            ],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_available' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori menu wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
            'name.required' => 'Nama menu wajib diisi.',
            'name.unique' => 'Nama menu sudah ada di outlet ini.',
            'price.required' => 'Harga menu wajib diisi.',
            'price.integer' => 'Harga menu harus berupa angka.',
            'price.min' => 'Harga menu tidak boleh negatif.',
            'stock.required' => 'Stok menu wajib diisi.',
            'stock.integer' => 'Stok menu harus berupa angka.',
            'stock.min' => 'Stok menu tidak boleh negatif.',
            'stock.max' => 'Stok menu terlalu besar.',
            'image.image' => 'Foto menu harus berupa gambar.',
            'image.mimes' => 'Foto menu harus berformat JPG, PNG, atau WEBP.',
            'image.max' => 'Foto menu maksimal 2 MB.',
            'is_available.required' => 'Status ketersediaan menu wajib diisi.',
        ];
    }
}
