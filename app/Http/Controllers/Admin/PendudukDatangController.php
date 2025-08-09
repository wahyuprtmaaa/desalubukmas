<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PendudukDatang;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class PendudukDatangController extends Controller
{
    public function index()
    {
        $pendudukDatang = PendudukDatang::paginate(5);
        return view('admin.penduduk_datang.index', compact('pendudukDatang'));
    }

    public function create()
    {
        return view('admin.penduduk_datang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pendatang' => 'required',
            'nik' => 'required|unique:penduduk_datang,nik',
            'kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal' => 'required|date',
            'pelapor' => 'required',
        ]);

        PendudukDatang::create($request->all());

        Alert::success('Sukses', 'Data penduduk datang berhasil ditambahkan.');

        return redirect()->route('admin.penduduk-datang.index');
    }

    public function edit($id)
    {
        $pendudukDatang = PendudukDatang::findOrFail($id);
        return view('admin.penduduk_datang.edit', compact('pendudukDatang'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_pendatang' => 'required',
            'nik' => 'required|unique:penduduk_datang,nik,' . $id . ',id_datang',
            'kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal' => 'required|date',
            'pelapor' => 'required',
        ]);

        $pendudukDatang = PendudukDatang::findOrFail($id);
        $pendudukDatang->update($request->all());

        Alert::success('Sukses', 'Data penduduk datang berhasil diperbarui.');

        return redirect()->route('admin.penduduk-datang.index');
    }

    public function destroy($id)
    {
        $pendudukDatang = PendudukDatang::findOrFail($id);
        $pendudukDatang->delete();

        Alert::success('Sukses', 'Data penduduk datang berhasil dihapus.');

        return redirect()->route('admin.penduduk-datang.index');
    }
}
