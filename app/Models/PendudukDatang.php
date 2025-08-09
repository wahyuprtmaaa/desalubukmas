<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PendudukDatang extends Model
{
    use HasFactory;

    protected $table = 'penduduk_datang';
    protected $primaryKey = 'id_datang';

    protected $fillable = [
        'nama_pendatang',
        'nik',
        'kelamin',
        'tanggal',
        'pelapor',
    ];
}
