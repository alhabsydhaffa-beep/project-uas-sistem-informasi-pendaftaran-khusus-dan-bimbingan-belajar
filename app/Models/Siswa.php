<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Siswa extends Model
{
    protected $table = 'siswa';
    protected $primaryKey = 'id_siswa';
    public $timestamps = false;

    protected $fillable = ['nama', 'email', 'telepon', 'alamat'];

    public function pendaftaran(): HasMany
    {
        return $this->hasMany(Pendaftaran::class, 'id_siswa', 'id_siswa');
    }
}
