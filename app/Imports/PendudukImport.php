<?php

namespace App\Imports;

use App\Models\Penduduk;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PendudukImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        if (empty($row['nik']) || empty($row['nama'])) {
            return null;
        }

        return new Penduduk([
            'nik' => $row['nik'],
            'nama' => $row['nama'],
            'tempat_lahir' => $row['tempat_lahir'],
            'tanggal_lahir' => $row['tanggal_lahir'],
            'kelamin' => $row['kelamin'],
            'desa' => $row['desa'],
            'kadus' => $row['kadus'],
            'agama' => $row['agama'],
            'status_perkawinan' => $row['status_perkawinan'],
            'pekerjaan' => $row['pekerjaan'],
        ]);
    }

}
