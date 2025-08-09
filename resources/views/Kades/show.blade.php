@extends('kades.layouts.app')

@section('title', 'Detail Data Penduduk')

@section('content')
<div class="card shadow-lg border-0 rounded-lg">
    <div class="card-body">
        <div class="container py-4">
            <h1 class="text-center text-secondary mb-4">Detail Data Penduduk</h1>
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <h5 class="card-title text-center text-primary mb-3"><strong>{{ $penduduk->nama }}</strong></h5>
                    <div class="row">
                        <div class="col-md-6">
                            <p class="card-text"><strong>Alamat:</strong> {{ $penduduk->alamat }}</p>
                            <p class="card-text"><strong>Telepon:</strong> {{ $penduduk->telepon }}</p>
                            <p class="card-text"><strong>NIK:</strong> {{ $penduduk->nik }}</p>
                            <p class="card-text"><strong>Kartu Keluarga:</strong> {{ $penduduk->kartu_keluarga }}</p>
                            <p class="card-text"><strong>Tempat Lahir:</strong> {{ $penduduk->tempat_lahir }}</p>
                            <p class="card-text"><strong>Tanggal Lahir:</strong> {{ \Carbon\Carbon::parse($penduduk->tanggal_lahir)->format('d M Y') }}</p>
                            <p class="card-text"><strong>Rt:</strong> {{ $penduduk->rt_id }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="card-text"><strong>Jenis Kelamin:</strong> {{ $penduduk->jenis_kelamin }}</p>
                            <p class="card-text"><strong>Agama:</strong> {{ $penduduk->agama }}</p>
                            <p class="card-text"><strong>Pendidikan:</strong> {{ $penduduk->pendidikan }}</p>
                            <p class="card-text"><strong>Status Perkawinan:</strong> {{ $penduduk->status_perkawinan }}</p>
                            <p class="card-text"><strong>Pekerjaan:</strong> {{ $penduduk->pekerjaan }}</p>
                            <p class="card-text"><strong>Golongan Darah:</strong> {{ $penduduk->golongan_darah }}</p>
                            <p class="card-text"><strong>Kewarganegaraan:</strong> {{ $penduduk->kewarganegaraan }}</p>
                            <p class="card-text"><strong>Rw:</strong> {{ $penduduk->rw_id }}</p>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('kades.penduduks.index') }}" class="btn btn-outline-primary">Kembali</a>
                        <a href="{{ route('kades.penduduks.edit', $penduduk->id) }}" class="btn btn-primary">Edit</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
