<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kursus extends Model
{
    protected $table = 'kursus';
    protected $primaryKey = 'id_kursus';
    public $timestamps = false;

    protected $fillable = ['nama_kursus', 'deskripsi', 'harga'];

    public function jadwal(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'id_kursus', 'id_kursus');
    }

    public function pendaftaran(): HasMany
    {
        return $this->hasMany(Pendaftaran::class, 'id_kursus', 'id_kursus');
    }
}
