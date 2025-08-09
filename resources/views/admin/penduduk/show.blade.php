@extends('admin.layouts.app')

@section('title', 'Detail Penduduk')

@section('content')
<div class="card shadow-lg border-0 rounded-lg">
    <div class="card-body">
        <h2 class="text-primary mb-4">Detail Penduduk</h2>
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title text-secondary">Informasi Pribadi</h5>
                        <table class="table table-striped">
                            <tr>
                                <th>NIK</th>
                                <td>{{ $penduduk->nik }}</td>
                            </tr>
                            <tr>
                                <th>Nama</th>
                                <td>{{ $penduduk->nama }}</td>
                            </tr>
                            <tr>
                                <th>Tempat Lahir</th>
                                <td>{{ $penduduk->tempat_lahir }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal Lahir</th>
                                <td>{{ \Carbon\Carbon::parse($penduduk->tanggal_lahir)->format('d-m-Y') }}</td>
                            </tr>
                            <tr>
                                <th>Kelamin</th>
                                <td>{{ $penduduk->kelamin }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title text-secondary">Alamat dan Keluarga</h5>
                        <table class="table table-striped">
                            <tr>
                                <th>Desa</th>
                                <td>{{ $penduduk->desa }}</td>
                            </tr>
                            <tr>
                                <th>Kadus</th>
                                <td>{{ $penduduk->kadus }}</td>
                            </tr>
                            <tr>
                                <th>Agama</th>
                                <td>{{ $penduduk->agama }}</td>
                            </tr>
                            <tr>
                                <th>Status Perkawinan</th>
                                <td>{{ $penduduk->status_perkawinan }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-6 mb-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title text-secondary">Pekerjaan & Tanggal</h5>
                        <table class="table table-striped">
                            <tr>
                                <th>Pekerjaan</th>
                                <td>{{ $penduduk->pekerjaan }}</td>
                            </tr>
                            <tr>
                                <th>Dibuat Pada</th>
                                <td>{{ \Carbon\Carbon::parse($penduduk->created_at)->format('d-m-Y H:i:s') }}</td>
                            </tr>
                            <tr>
                                <th>Terakhir Diperbarui</th>
                                <td>{{ \Carbon\Carbon::parse($penduduk->updated_at)->format('d-m-Y H:i:s') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <a href="{{ route('admin.penduduk.index') }}" class="btn btn-secondary mt-3">Kembali</a>
    </div>
</div>
@endsection
