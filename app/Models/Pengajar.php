<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengajar extends Model
{
    protected $table = 'pengajar';
    protected $primaryKey = 'id_pengajar';
    public $timestamps = false;

    protected $fillable = ['nama_pengajar', 'spesialisasi', 'kontak'];

    public function jadwal(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'id_pengajar', 'id_pengajar');
    }
}
