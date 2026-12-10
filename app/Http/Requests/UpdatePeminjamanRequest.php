<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePeminjamanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:disetujui,ditolak'],
            'alasan_tolak' => ['nullable', 'string', 'max:500', 'required_if:status,ditolak'],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Status baru wajib dipilih.',
            'alasan_tolak.required_if' => 'Alasan wajib diisi saat menolak peminjaman.',
            'alasan_tolak.max' => 'Alasan maksimal 500 karakter.',
        ];
    }
}
