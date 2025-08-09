<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KartuKeluarga extends Model
{
    use HasFactory;

    protected $table = 'kartu_keluargas';
    protected $primaryKey = 'id_kk';

    protected $fillable = [
        'no_kk',
        'kepala_keluarga',
        'desa',
        'kadus',
        'kecamatan',
        'kabupaten',
        'provinsi',
    ];
}
