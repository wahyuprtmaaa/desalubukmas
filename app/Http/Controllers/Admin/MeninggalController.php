<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Meninggal;
use App\Models\Penduduk;
use Illuminate\Http\Request;

class MeninggalController extends Controller
{
    public function index()
    {
        $meninggal = Meninggal::paginate(5);
        return view('admin.meninggal.index', compact('meninggal'));
    }

    public function create()
    {
        $penduduks = Penduduk::all();
        return view('admin.meninggal.create', compact('penduduks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_penduduk' => 'required|exists:penduduks,id_penduduk',
            'tanggal_meninggal' => 'required|date',
            'sebab' => 'required|string',
        ]);

        Meninggal::create($request->all());

        alert()->success('Sukses', 'Data meninggal berhasil ditambahkan.');

        return redirect()->route('admin.meninggal.index');
    }

    public function edit($id)
    {
        $meninggal = Meninggal::findOrFail($id);
        $penduduks = Penduduk::all();
        return view('admin.meninggal.edit', compact('meninggal', 'penduduks'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_penduduk' => 'required|exists:penduduks,id_penduduk',
            'tanggal_meninggal' => 'required|date',
            'sebab' => 'required|string',
        ]);

        $meninggal = Meninggal::findOrFail($id);
        $meninggal->update($request->all());

        alert()->success('Sukses', 'Data meninggal berhasil diperbarui.');

        return redirect()->route('admin.meninggal.index');
    }

    public function destroy($id)
    {
        $meninggal = Meninggal::findOrFail($id);
        $meninggal->delete();

        alert()->success('Sukses', 'Data meninggal berhasil dihapus.');

        return redirect()->route('admin.meninggal.index');
    }
}
