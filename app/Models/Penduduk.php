<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penduduk extends Model
{
    use HasFactory;

    protected $table = 'penduduks';
    protected $primaryKey = 'id_penduduk';

    protected $fillable = [
        'nik',
        'nama',
        'tempat_lahir',
        'tanggal_lahir',
        'kelamin',
        'desa',
        'kadus',
        'agama',
        'status_perkawinan',
        'pekerjaan',
    ];

    public function pendudukPindah()
    {
        return $this->hasMany(PendudukPindah::class, 'id_penduduk', 'id_penduduk');
    }

}

