<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KursusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('kursus')?->id_kursus;

        return [
            'nama_kursus' => [
                'required', 'string', 'min:3', 'max:100',
                Rule::unique('kursus', 'nama_kursus')->ignore($id, 'id_kursus'),
            ],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            // kolom harga: decimal(10,2)
            'harga'     => ['required', 'numeric', 'min:0', 'max:99999999'],
        ];
    }

    public function messages(): array
    {
        return [
            'required'           => ':attribute wajib diisi.',
            'min'                => ':attribute minimal :min karakter.',
            'max'                => ':attribute maksimal :max.',
            'numeric'            => ':attribute harus berupa angka.',
            'harga.min'          => 'Harga tidak boleh negatif.',
            'nama_kursus.unique' => 'Nama kursus sudah ada.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nama_kursus' => 'Nama kursus',
            'deskripsi'   => 'Deskripsi',
            'harga'       => 'Harga',
        ];
    }
}
