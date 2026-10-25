<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ComplaintUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:in_progress,resolved,rejected'],
            'response' => ['nullable', 'string', 'max:2000', 'required_if:status,resolved,rejected'],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Status komplain wajib dipilih.',
            'status.in' => 'Status komplain tidak valid.',
            'response.max' => 'Tanggapan maksimal 2000 karakter.',
            'response.required_if' => 'Tanggapan wajib diisi saat komplain diselesaikan atau ditolak.',
        ];
    }
}
