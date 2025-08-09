<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelahiran extends Model
{
    use HasFactory;

    protected $table = 'kelahiran';
    protected $primaryKey = 'id_lahir';

    protected $fillable = [
        'nama_anak',
        'tanggal_lahir',
        'kelamin',
        'id_kk',
    ];

    public function kartuKeluarga()
    {
        return $this->belongsTo(KartuKeluarga::class, 'id_kk', 'id_kk');
    }
}
