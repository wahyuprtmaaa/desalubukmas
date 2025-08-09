<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Meninggal extends Model
{
    use HasFactory;

    protected $table = 'meninggal';
    protected $primaryKey = 'id_meninggal';

    protected $fillable = [
        'id_penduduk',
        'tanggal_meninggal',
        'sebab',
    ];

    public function penduduk()
    {
        return $this->belongsTo(Penduduk::class, 'id_penduduk', 'id_penduduk');
    }
}
