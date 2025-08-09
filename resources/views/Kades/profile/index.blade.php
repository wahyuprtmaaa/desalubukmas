@extends('kades.layouts.app')

@section('title', 'Profile')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Profile {{ auth()->user()->name }}</h4>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4 text-center">
                            <img src="{{ asset('storage/' . (auth()->user()->foto ?? 'default_foto/01.gif')) }}" alt="Foto Profil" class="img-thumbnail rounded-circle" style="width: 150px; height: 150px;">
                        </div>
                        <div class="col-md-8">
                            <h5>Nama Lengkap:</h5>
                            <p>{{ auth()->user()->name }}</p>
                            <h5>Email:</h5>
                            <p>{{ auth()->user()->email }}</p>
                            <h5>Nomor Telepon:</h5>
                            <p>{{ auth()->user()->telepon ?? 'Belum diatur' }}</p>
                        </div>
                    </div>
                    <hr>
                    <h5 class="mb-3">Informasi Tambahan</h5>
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th>Alamat</th>
                                <td>{{ auth()->user()->alamat ?? 'Belum diatur' }}</td>
                            </tr>
                            <tr>
                                <th>Jabatan</th>
                                <td>{{ auth()->user()->name ?? 'Belum diatur' }}</td>
                            </tr>
                        </tbody>
                    </table>
                    <a href="{{ route('kades.profile.edit') }}" class="btn btn-primary">Edit Profile</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
