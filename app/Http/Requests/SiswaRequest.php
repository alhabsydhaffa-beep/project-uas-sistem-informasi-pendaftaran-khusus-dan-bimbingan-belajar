<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Saat ubah data, route('siswa') berisi model Siswa; saat tambah bernilai null.
        $idSiswa = $this->route('siswa')?->id_siswa;

        return [
            'nama'    => ['required', 'string', 'min:3', 'max:100'],
            'email'   => [
                'required', 'email', 'max:100',
                Rule::unique('siswa', 'email')->ignore($idSiswa, 'id_siswa'),
            ],
            'telepon' => ['nullable', 'regex:/^\+?[0-9]{8,14}$/'],
            'alamat'  => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'required'       => ':attribute wajib diisi.',
            'min'            => ':attribute minimal :min karakter.',
            'max'            => ':attribute maksimal :max karakter.',
            'email.email'    => 'Format email tidak valid.',
            'email.unique'   => 'Email sudah dipakai siswa lain.',
            'telepon.regex'  => 'Telepon harus 8-15 karakter angka (boleh diawali +).',
        ];
    }

    public function attributes(): array
    {
        return [
            'nama'    => 'Nama',
            'email'   => 'Email',
            'telepon' => 'Telepon',
            'alamat'  => 'Alamat',
        ];
    }
}
