<?php

namespace App\Http\Controllers\Admin;

use App\Models\Penduduk;
use Illuminate\Http\Request;
use App\Exports\PendudukExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use RealRashid\SweetAlert\Facades\Alert;

class PendudukController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        if ($search) {
            $penduduks = Penduduk::where('nama', 'like', '%' . $search . '%')
                ->orWhere('nik', 'like', '%' . $search . '%')
                ->orWhere('tempat_lahir', 'like', '%' . $search . '%')
                ->orWhere('tanggal_lahir', 'like', '%' . $search . '%')
                ->orWhere('kelamin', 'like', '%' . $search . '%')
                ->orWhere('desa', 'like', '%' . $search . '%')
                ->orWhere('status_perkawinan', 'like', '%' . $search . '%')
                ->orWhere('kadus', 'like', '%' . $search . '%')
                ->paginate(5);
        } else {
            $penduduks = Penduduk::paginate(5);
        }

        return view('admin.penduduk.index', compact('penduduks', 'search'));
    }

    public function create()
    {
        return view('admin.penduduk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|unique:penduduks,nik',
            'nama' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'kelamin' => 'required|in:Laki-laki,Perempuan',
            'desa' => 'required',
            'kadus' => 'required|in:1,2,3',
            'agama' => 'required',
            'status_perkawinan' => 'required',
            'pekerjaan' => 'required',
        ]);

        Penduduk::create($request->all());
        Alert::success('Sukses', 'Data penduduk berhasil ditambahkan');
        return redirect()->route('admin.penduduk.index');
    }

    public function edit($id)
    {
        $penduduk = Penduduk::findOrFail($id);
        return view('admin.penduduk.edit', compact('penduduk'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nik' => 'required|unique:penduduks,nik,' . $id . ',id_penduduk',
            'nama' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'kelamin' => 'required|in:Laki-laki,Perempuan',
            'desa' => 'required',
            'kadus' => 'required|in:1,2,3',
            'agama' => 'required',
            'status_perkawinan' => 'required',
            'pekerjaan' => 'required',
        ]);

        $penduduk = Penduduk::findOrFail($id);
        $penduduk->update($request->all());
        Alert::success('Sukses', 'Data penduduk berhasil diperbarui');
        return redirect()->route('admin.penduduk.index');
    }

    public function show($id)
    {
        $penduduk = Penduduk::findOrFail($id);
        return view('admin.penduduk.show', compact('penduduk'));
    }

    public function destroy($id)
    {
        $penduduk = Penduduk::findOrFail($id);
        $penduduk->delete();
        Alert::success('Sukses', 'Data penduduk berhasil dihapus');
        return redirect()->route('admin.penduduk.index');
    }

    public function exportPDF()
    {
        $penduduks = Penduduk::all();

        $pdf = Pdf::loadView('admin.penduduk.pdf', compact('penduduks'))
                  ->setPaper('a4', 'landscape');

        return $pdf->download('data-penduduk.pdf');
    }

    public function exportExcel()
    {
        return Excel::download(new PendudukExport, 'penduduk-data.xlsx');
    }

    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        try {
            Log::info('Memulai proses impor data...');
            Excel::import(new \App\Imports\PendudukImport, $request->file('file'));
            Log::info('Proses impor selesai.');
        } catch (\Exception $e) {
            Log::error('Error saat impor data: ' . $e->getMessage());
            Alert::error('Gagal', 'Terjadi kesalahan saat mengimpor data: ' . $e->getMessage());
            return redirect()->back();
        }

        Alert::success('Sukses', 'Data penduduk berhasil diimpor');
        return redirect()->route('admin.penduduk.index');
    }

    public function printSuratKeterangan($id)
    {
        $penduduk = Penduduk::findOrFail($id);

        $pdf = Pdf::loadView('admin.penduduk.surat_keterangan', compact('penduduk'))
                  ->setPaper('a4', 'portrait');

        return $pdf->download('surat_keterangan_' . $penduduk->nik . '.pdf');
    }
}
