<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TableRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $outletId = $this->user()->outlet_id;
        $table = $this->route('table');

        return [
            'table_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('tables', 'table_number')
                    ->where(fn ($query) => $query->where('outlet_id', $outletId))
                    ->ignore($table?->id),
            ],
            'capacity' => ['required', 'integer', 'min:1', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'table_number.required' => 'Nomor meja wajib diisi.',
            'table_number.unique' => 'Nomor meja sudah dipakai di outlet ini.',
            'table_number.max' => 'Nomor meja maksimal 50 karakter.',
            'capacity.required' => 'Kapasitas meja wajib diisi.',
            'capacity.integer' => 'Kapasitas meja harus berupa angka.',
            'capacity.min' => 'Kapasitas meja minimal 1 orang.',
            'capacity.max' => 'Kapasitas meja maksimal 50 orang.',
        ];
    }
}
