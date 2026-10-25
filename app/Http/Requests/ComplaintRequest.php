<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ComplaintRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'order_id' => ['required', 'exists:orders,id'],
            'subject' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'order_id.required' => 'Pesanan wajib dipilih.',
            'order_id.exists' => 'Pesanan tidak ditemukan.',
            'subject.required' => 'Judul komplain wajib diisi.',
            'subject.max' => 'Judul komplain maksimal 255 karakter.',
            'description.required' => 'Isi komplain wajib diisi.',
            'description.max' => 'Isi komplain maksimal 2000 karakter.',
        ];
    }
}
