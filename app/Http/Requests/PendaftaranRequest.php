<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PendaftaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $idPendaftaran = $this->route('pendaftaran')?->id_pendaftaran;

        return [
            'id_siswa'  => ['required', 'integer', 'exists:siswa,id_siswa'],
            'id_kursus' => [
                'required', 'integer', 'exists:kursus,id_kursus',
                // Siswa yang sama tidak boleh mendaftar kursus yang sama dua kali
                Rule::unique('pendaftaran', 'id_kursus')
                    ->where('id_siswa', $this->input('id_siswa'))
                    ->ignore($idPendaftaran, 'id_pendaftaran'),
            ],
            'tanggal_daftar'    => ['required', 'date_format:Y-m-d'],
            'status_pembayaran' => ['required', Rule::in(['Pending', 'Lunas'])],
        ];
    }

    public function messages(): array
    {
        return [
            'required'            => ':attribute wajib diisi.',
            'exists'              => ':attribute tidak valid.',
            'id_kursus.unique'    => 'Siswa ini sudah terdaftar di kursus tersebut.',
            'date_format'         => 'Format :attribute harus YYYY-MM-DD.',
            'status_pembayaran.in' => 'Status pembayaran harus Pending atau Lunas.',
        ];
    }

    public function attributes(): array
    {
        return [
            'id_siswa'          => 'Siswa',
            'id_kursus'         => 'Kursus',
            'tanggal_daftar'    => 'Tanggal daftar',
            'status_pembayaran' => 'Status pembayaran',
        ];
    }
}
