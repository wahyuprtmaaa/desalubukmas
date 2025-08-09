<?php

namespace App\Exports;

use App\Models\Penduduk;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PendudukExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{
    /**
     * Mengambil data penduduk
     *
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Penduduk::select(
            'nik',
            'nama',
            'tempat_lahir',
            'tanggal_lahir',
            'kelamin',
            'desa',
            'kadus',
            'agama',
            'status_perkawinan',
            'pekerjaan'
        )->get();
    }

    /**
     * Menentukan heading untuk file Excel
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'NIK',
            'Nama',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Kelamin',
            'Desa',
            'Kadus',
            'Agama',
            'Status Perkawinan',
            'Pekerjaan',
        ];
    }

    /**
     * Memberikan style pada file Excel
     *
     * @param Worksheet $sheet
     * @return array
     */
    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 12]],
            'A:Z' => ['alignment' => ['horizontal' => 'center']],
        ];
    }
}
