<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pendaftaran extends Model
{
    protected $table = 'pendaftaran';
    protected $primaryKey = 'id_pendaftaran';
    public $timestamps = false;

    protected $fillable = ['id_siswa', 'id_kursus', 'tanggal_daftar', 'status_pembayaran'];

    protected $casts = [
        'tanggal_daftar' => 'date',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }

    public function kursus(): BelongsTo
    {
        return $this->belongsTo(Kursus::class, 'id_kursus', 'id_kursus');
    }
}
