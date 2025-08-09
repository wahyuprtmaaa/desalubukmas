<?php

namespace App\Http\Controllers\Kades;

use App\Models\Penduduk;
use App\Models\Kelahiran;
use Illuminate\Http\Request;
use App\Models\KartuKeluarga;
use App\Models\PendudukPindah;
use App\Exports\PendudukExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\User;


class HomeController extends Controller
{
    public function index()
    {
        $totalPenduduk = Penduduk::count();

        $statistikJenisKelamin = Penduduk::select(DB::raw('kelamin, count(*) as total'))
            ->groupBy('kelamin')
            ->pluck('total', 'kelamin')
            ->toArray();

        $statistikStatusPerkawinan = Penduduk::select(DB::raw('status_perkawinan, count(*) as total'))
            ->groupBy('status_perkawinan')
            ->get();

        $statistikAgama = Penduduk::select(DB::raw('agama, count(*) as total'))
            ->groupBy('agama')
            ->get();

        $totalPendudukPindah = PendudukPindah::count();
        $totalPendudukLahir = Kelahiran::count();
        $totalKartuKeluarga = KartuKeluarga::count();
        $jumlahKadus1 = Penduduk::where('kadus', '1')->count();
        $jumlahKadus2 = Penduduk::where('kadus', '2')->count();
        $jumlahKadus3 = Penduduk::where('kadus', '3')->count();

        $pendudukTerbaru = Penduduk::orderBy('tanggal_lahir', 'desc')->limit(5)->get();

        return view('kades.home', compact(
            'totalPenduduk',
            'statistikJenisKelamin',
            'statistikStatusPerkawinan',
            'statistikAgama',
            'totalPendudukPindah',
            'totalPendudukLahir',
            'totalKartuKeluarga',
            'pendudukTerbaru',
             'jumlahKadus1',
             'jumlahKadus2',
             'jumlahKadus3'
        ));
    }

    public function pendudukIndex(Request $request)
    {
        $search = $request->input('search', '');
        $penduduks = Penduduk::where('nama', 'like', "%{$search}%")
            ->orWhere('nik', 'like', "%{$search}%")
            ->orWhere('tempat_lahir', 'like', "%{$search}%")
            ->paginate(10);

        return view('kades.penduduk.index', compact('penduduks', 'search'));
    }

    public function exportPendudukPdf()
    {
        $penduduks = Penduduk::all();

        $pdf = Pdf::loadView('kades.penduduk.pdf', compact('penduduks'))
                  ->setPaper('a4', 'landscape');

        return $pdf->download('data-penduduk.pdf');
    }

    public function exportPendudukExcel()
    {
        return Excel::download(new PendudukExport, 'data-penduduk.xlsx');
    }

    public function profile()
    {
        return view('Kades.profile.index');
    }

    public function search(Request $request)
    {
        $search = $request->input('search');
        $penduduks = Penduduk::where('nama', 'like', "%{$search}%")
            ->orWhere('nik', 'like', "%{$search}%")
            ->orWhere('tempat_lahir', 'like', "%{$search}%")
            ->get();

        return response()->json($penduduks);
    }

    public function editProfile()
    {
        $user = auth()->user();
        return view('kades.profile.edit', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8|confirmed',
            'foto' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'alamat' => 'nullable|string|max:255',
            'telepon' => 'nullable|string|max:15',
        ]);

        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('users/foto', 'public');
            $user->foto = $fotoPath;
        }

        $user->name = $validatedData['name'];
        $user->email = $validatedData['email'];
        $user->alamat = $validatedData['alamat'];
        $user->telepon = $validatedData['telepon'];

        if (!empty($validatedData['password'])) {
            $user->password = bcrypt($validatedData['password']);
        }

        $user->save();

        return redirect()->route('kades.home')->with('success', 'Profil berhasil diperbarui.');
    }

    public function show($id)
    {
        $penduduk = Penduduk::findOrFail($id);
        return view('kades.penduduk.show', compact('penduduk'));
    }

}
