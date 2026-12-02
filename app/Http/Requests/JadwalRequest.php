<?php

namespace App\Http\Requests;

use App\Models\Jadwal;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class JadwalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_kursus'   => ['required', 'integer', 'exists:kursus,id_kursus'],
            'id_pengajar' => ['nullable', 'integer', 'exists:pengajar,id_pengajar'],
            'hari'        => ['required', Rule::in(Jadwal::HARI)],
            'jam_mulai'   => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        // Cegah pengajar yang sama mengajar dua jadwal yang jamnya bertumpuk di hari yang sama
        $validator->after(function (Validator $v) {
            if ($v->errors()->isNotEmpty() || !$this->filled('id_pengajar')) {
                return;
            }

            $idJadwal = $this->route('jadwal')?->id_jadwal;

            $bentrok = Jadwal::where('id_pengajar', $this->input('id_pengajar'))
                ->where('hari', $this->input('hari'))
                ->when($idJadwal, fn ($q) => $q->where('id_jadwal', '!=', $idJadwal))
                ->where('jam_mulai', '<', $this->input('jam_selesai') . ':00')
                ->where('jam_selesai', '>', $this->input('jam_mulai') . ':00')
                ->exists();

            if ($bentrok) {
                $v->errors()->add('id_pengajar', 'Pengajar ini sudah punya jadwal yang bentrok pada hari dan jam tersebut.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'required'             => ':attribute wajib diisi.',
            'exists'               => ':attribute tidak valid.',
            'date_format'          => 'Format :attribute harus JJ:MM.',
            'hari.in'              => 'Hari tidak valid.',
            'jam_selesai.after'    => 'Jam selesai harus setelah jam mulai.',
        ];
    }

    public function attributes(): array
    {
        return [
            'id_kursus'   => 'Kursus',
            'id_pengajar' => 'Pengajar',
            'hari'        => 'Hari',
            'jam_mulai'   => 'Jam mulai',
            'jam_selesai' => 'Jam selesai',
        ];
    }
}
