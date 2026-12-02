<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PengajarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_pengajar' => ['required', 'string', 'min:3', 'max:100'],
            'spesialisasi'  => ['nullable', 'string', 'max:100'],
            // kolom kontak: varchar(15)
            'kontak'        => ['nullable', 'regex:/^\+?[0-9]{8,14}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'required'      => ':attribute wajib diisi.',
            'min'           => ':attribute minimal :min karakter.',
            'max'           => ':attribute maksimal :max karakter.',
            'kontak.regex'  => 'Kontak harus 8-15 karakter angka (boleh diawali +).',
        ];
    }

    public function attributes(): array
    {
        return [
            'nama_pengajar' => 'Nama pengajar',
            'spesialisasi'  => 'Spesialisasi',
            'kontak'        => 'Kontak',
        ];
    }
}
