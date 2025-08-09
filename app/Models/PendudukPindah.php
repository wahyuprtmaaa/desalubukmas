<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PendudukPindah extends Model
{
    use HasFactory;

    protected $table = 'penduduk_pindah';
    protected $primaryKey = 'id_pindah';
    protected $fillable = ['id_penduduk', 'tanggal_pindah', 'alasan_pindah'];

    public function penduduk()
    {
        return $this->belongsTo(Penduduk::class, 'id_penduduk', 'id_penduduk');
    }

}
