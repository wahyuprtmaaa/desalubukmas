<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KartuKeluarga;
use Illuminate\Http\Request;

class KartuKeluargaController extends Controller
{
    public function index()
    {
        $kartuKeluarga = KartuKeluarga::paginate(5);
        return view('admin.kartu_keluarga.index', compact('kartuKeluarga'));
    }

    public function create()
    {
        return view('admin.kartu_keluarga.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_kk' => 'required|unique:kartu_keluargas,no_kk',
            'kepala_keluarga' => 'required',
            'desa' => 'required',
            'kadus' => 'required|in:1,2,3',
            'kecamatan' => 'required',
            'kabupaten' => 'required',
            'provinsi' => 'required',
        ]);

        KartuKeluarga::create($request->all());

        alert()->success('Sukses', 'Data kartu keluarga berhasil ditambahkan.');

        return redirect()->route('admin.kartu-keluarga.index');
    }

    public function edit($id)
    {
        $kartuKeluarga = KartuKeluarga::findOrFail($id);
        return view('admin.kartu_keluarga.edit', compact('kartuKeluarga'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'no_kk' => 'required|unique:kartu_keluargas,no_kk,' . $id . ',id_kk',
            'kepala_keluarga' => 'required',
            'desa' => 'required',
            'kadus' => 'required|in:1,2,3',
            'kecamatan' => 'required',
            'kabupaten' => 'required',
            'provinsi' => 'required',
        ]);

        $kartuKeluarga = KartuKeluarga::findOrFail($id);
        $kartuKeluarga->update($request->all());

        alert()->success('Sukses', 'Data kartu keluarga berhasil diperbarui.');

        return redirect()->route('admin.kartu-keluarga.index');
    }

    public function destroy($id)
    {
        $kartuKeluarga = KartuKeluarga::findOrFail($id);
        $kartuKeluarga->delete();

        alert()->success('Sukses', 'Data kartu keluarga berhasil dihapus.');

        return redirect()->route('admin.kartu-keluarga.index');
    }
}
