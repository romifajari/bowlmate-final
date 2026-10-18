<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StockInRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $outletId = $this->user()->outlet_id;

        return [
            'received_date' => ['required', 'date', 'before_or_equal:today'],
            'note' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => [
                'required',
                'distinct',
                Rule::exists('menus', 'id')->where(fn ($query) => $query->where('outlet_id', $outletId)),
            ],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:10000'],
        ];
    }

    public function messages(): array
    {
        return [
            'received_date.required' => 'Tanggal stok masuk wajib diisi.',
            'received_date.date' => 'Tanggal stok masuk tidak valid.',
            'received_date.before_or_equal' => 'Tanggal stok masuk tidak boleh melewati hari ini.',
            'items.required' => 'Tambahkan minimal satu menu.',
            'items.min' => 'Tambahkan minimal satu menu.',
            'items.*.menu_id.required' => 'Menu wajib dipilih.',
            'items.*.menu_id.distinct' => 'Menu yang sama tidak boleh dipilih dua kali.',
            'items.*.menu_id.exists' => 'Menu yang dipilih bukan milik outlet ini.',
            'items.*.quantity.required' => 'Jumlah stok wajib diisi.',
            'items.*.quantity.integer' => 'Jumlah stok harus berupa angka.',
            'items.*.quantity.min' => 'Jumlah stok minimal 1.',
            'items.*.quantity.max' => 'Jumlah stok terlalu besar.',
        ];
    }
}
