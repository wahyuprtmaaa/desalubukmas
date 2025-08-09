<?php

namespace App\Http\Controllers\Admin;

use App\Models\Penduduk;
use Illuminate\Http\Request;
use App\Models\PendudukPindah;
use App\Http\Controllers\Controller;
use RealRashid\SweetAlert\Facades\Alert;

class PendudukPindahController extends Controller
{
    public function index()
    {
        $pendudukPindah = PendudukPindah::with('penduduk')->paginate(5);
        return view('admin.penduduk_pindah.index', compact('pendudukPindah'));
    }

    public function create()
    {
        $penduduk = Penduduk::all();
        return view('admin.penduduk_pindah.create', compact('penduduk'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'id_penduduk' => 'required|exists:penduduks,id_penduduk',
            'tanggal_pindah' => 'required|date',
            'alasan_pindah' => 'required',
        ]);

        PendudukPindah::create([
            'id_penduduk' => $request->id_penduduk,
            'tanggal_pindah' => $request->tanggal_pindah,
            'alasan_pindah' => $request->alasan_pindah,
        ]);


        Alert::success('Sukses', 'Data penduduk pindah berhasil ditambahkan.');

        return redirect()->route('admin.penduduk-pindah.index');
    }


    public function edit($id)
    {
        $pendudukPindah = PendudukPindah::findOrFail($id);
        $penduduk = Penduduk::all();
        return view('admin.penduduk_pindah.edit', compact('pendudukPindah', 'penduduk'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_penduduk' => 'required|exists:penduduks,id_penduduk',
            'tanggal_pindah' => 'required|date',
            'alasan_pindah' => 'required',
        ]);

        $pendudukPindah = PendudukPindah::findOrFail($id);
        $pendudukPindah->update([
            'id_penduduk' => $request->id_penduduk,
            'tanggal_pindah' => $request->tanggal_pindah,
            'alasan_pindah' => $request->alasan_pindah,
        ]);

    Alert::success('Sukses', 'Data penduduk pindah berhasil diperbarui.');

    return redirect()->route('admin.penduduk-pindah.index');

    }

    public function destroy($id)
    {
        $pendudukPindah = PendudukPindah::findOrFail($id);
        $pendudukPindah->delete();

    Alert::success('Sukses', 'Data penduduk pindah berhasil dihapus.');

    return redirect()->route('admin.penduduk-pindah.index');
    }
}
