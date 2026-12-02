<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Jadwal extends Model
{
    public const HARI = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    protected $table = 'jadwal';
    protected $primaryKey = 'id_jadwal';
    public $timestamps = false;

    protected $fillable = ['id_kursus', 'id_pengajar', 'hari', 'jam_mulai', 'jam_selesai'];

    public function kursus(): BelongsTo
    {
        return $this->belongsTo(Kursus::class, 'id_kursus', 'id_kursus');
    }

    public function pengajar(): BelongsTo
    {
        return $this->belongsTo(Pengajar::class, 'id_pengajar', 'id_pengajar');
    }
}
