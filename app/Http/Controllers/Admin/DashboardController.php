<?php

namespace App\Http\Controllers\Admin;

use App\Models\Penduduk;
use App\Models\Kelahiran;
use Illuminate\Http\Request;
use App\Models\KartuKeluarga;
use App\Models\PendudukPindah;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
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

        $pendudukTerbaru = Penduduk::orderBy('created_at', 'desc')->limit(5)->get();

        return view('admin.dashboard', compact(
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

    public function profile()
    {
        return view('admin.profile.profile');
    }

    public function editProfile()
    {
        return view('admin.profile.edit-profile', ['user' => auth()->user()]);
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


        return redirect()->route('admin.profile')->with('success', 'Profil berhasil diperbarui!');
    }

}
