<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReturnPeminjamanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isLaboran();
    }

    public function rules(): array
    {
        return [
            'details' => ['required', 'array'],
            'details.*.jumlah_kembali' => ['required', 'integer', 'min:0'],
            'details.*.kondisi_kembali' => ['required', 'in:baik,rusak,hilang'],
        ];
    }

    public function messages(): array
    {
        return [
            'details.*.jumlah_kembali.min' => 'Jumlah kembali minimal 0.',
            'details.*.kondisi_kembali.in' => 'Kondisi kembali harus baik, rusak, atau hilang.',
        ];
    }
}
