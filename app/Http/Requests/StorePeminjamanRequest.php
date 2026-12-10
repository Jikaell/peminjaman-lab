<?php

namespace App\Http\Requests;

use App\Models\Alat;
use App\Services\PeminjamanService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StorePeminjamanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $tglPinjam = $this->input('tgl_pinjam');
        $tglKembali = $this->input('tgl_kembali');
        $jamMulai = $this->input('jam_mulai');
        $jamSelesai = $this->input('jam_selesai');

        $rules = [
            'lab_id' => ['required', 'integer', 'exists:labs,id'],
            'tgl_pinjam' => ['required', 'date', 'after_or_equal:today'],
            'tgl_kembali' => ['required', 'date', "after_or_equal:tgl_pinjam"],
            'tujuan' => ['nullable', 'string', 'max:500'],
            'details' => ['present', 'array'],
            'details.*.alat_id' => ['required', 'integer', 'exists:alat,id'],
            'details.*.jumlah' => ['required', 'integer', 'min:1'],
        ];

        if ($jamMulai && $jamSelesai) {
            $rules['jam_mulai'] = ['nullable', 'date_format:H:i:s'];
            $rules['jam_selesai'] = ['nullable', 'date_format:H:i:s'];
        }

        // BR-04: lama pinjam maksimal 7 hari
        if ($tglPinjam && $tglKembali) {
            $rules['tgl_kembali'][] = function ($attribute, $value, $fail) use ($tglPinjam) {
                $diff = \Illuminate\Support\Carbon::parse($tglPinjam)->diffInDays(\Illuminate\Support\Carbon::parse($value));
                if ($diff > 7) {
                    $fail('Lama peminjaman maksimal 7 hari.');
                }
            };
        }

        // BR-04: jam selesai setelah jam mulai
        if ($jamMulai && $jamSelesai) {
            $rules['jam_selesai'][] = function ($attribute, $value, $fail) use ($jamMulai) {
                if ($value <= $jamMulai) {
                    $fail('Jam selesai harus setelah jam mulai.');
                }
            };
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'lab_id.required' => 'Lab harus dipilih.',
            'tgl_pinjam.required' => 'Tanggal pinjam wajib diisi.',
            'tgl_pinjam.after_or_equal' => 'Tanggal pinjam tidak boleh di masa lalu.',
            'tgl_kembali.required' => 'Tanggal kembali wajib diisi.',
            'tgl_kembali.after_or_equal' => 'Tanggal kembali tidak boleh sebelum tanggal pinjam.',
            'details.required' => 'Pilih minimal 1 alat.',
            'details.*.jumlah.required' => 'Jumlah wajib diisi.',
            'details.*.jumlah.min' => 'Jumlah minimal 1.',
        ];
    }
}
