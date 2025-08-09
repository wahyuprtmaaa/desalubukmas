<?php

namespace App\Http\Controllers\Admin;

use App\Models\Kelahiran;
use Illuminate\Http\Request;
use App\Models\KartuKeluarga;
use App\Http\Controllers\Controller;

class KelahiranController extends Controller
{
    public function index()
    {
        $kelahiran = Kelahiran::paginate(5);
        return view('admin.kelahiran.index', compact('kelahiran'));
    }

    public function create()
    {
        $kartuKeluarga = KartuKeluarga::all();
        return view('admin.kelahiran.create', compact('kartuKeluarga'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_anak' => 'required',
            'tanggal_lahir' => 'required|date',
            'kelamin' => 'required|in:Laki-laki,Perempuan',
            'id_kk' => 'required|exists:kartu_keluargas,id_kk',
        ]);

        Kelahiran::create($request->all());
        alert()->success('Sukses', 'Data Kelahiran berhasil ditambahkan.');
        return redirect()->route('admin.kelahiran.index');
    }

    public function edit($id)
    {
        $kelahiran = Kelahiran::findOrFail($id);
        $kartuKeluarga = KartuKeluarga::all();
        return view('admin.kelahiran.edit', compact('kelahiran', 'kartuKeluarga'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_anak' => 'required',
            'tanggal_lahir' => 'required|date',
            'kelamin' => 'required|in:Laki-laki,Perempuan',
            'id_kk' => 'required|exists:kartu_keluargas,id_kk',
        ]);

        $kelahiran = Kelahiran::findOrFail($id);
        $kelahiran->update($request->all());
        alert()->success('Sukses', 'Data Kelahiran berhasil diupdate.');
        return redirect()->route('admin.kelahiran.index');
    }

    public function destroy($id)
    {
        $kelahiran = Kelahiran::findOrFail($id);
        $kelahiran->delete();
        alert()->success('Sukses', 'Data Kelahiran berhasil dihapus.');
        return redirect()->route('admin.kelahiran.index');
    }
}
