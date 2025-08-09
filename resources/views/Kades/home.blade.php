@extends('kades.layouts.app')

@section('content')
<div class="card shadow-lg border-0 rounded-lg">
    <div class="card-body">
        <div class="container py-4">
            <div class="row">
                <div class="col-12">
                    <marquee behavior="scroll" direction="left" style="font-size: 1.2em; color: #007bff; font-weight: bold;">
                        Desa Lubuk Mas, Kec. Rawas Ulu, Kabupaten Musi Rawas, Sumatera Selatan
                    </marquee>
                </div>
            </div>
            <div class="row">
                <div class="col-12 text-center mb-4">
                    <div class="img-container" style="display: inline-block; position: relative;">
                        <img src="/dist/img/musirawas.png" class="img-fluid" alt="main_logo" style="max-width: 200px;">
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card border-left-primary shadow-sm h-100 py-3">
                        <div class="card-body text-center">
                            <i class="fas fa-users fa-2x text-primary mb-2"></i>
                            <h5 class="card-title text-primary">Total Penduduk</h5>
                            <h2 class="text-dark">{{ $totalPenduduk }}</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="card border-left-success shadow-sm h-100 py-3">
                        <div class="card-body text-center">
                            <i class="fas fa-male fa-2x text-success mb-2"></i>
                            <h5 class="card-title text-primary">Laki-laki</h5>
                            <h2 class="text-dark">{{ $statistikJenisKelamin['Laki-laki'] ?? 0 }}</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="card border-left-warning shadow-sm h-100 py-3">
                        <div class="card-body text-center">
                            <i class="fas fa-female fa-2x text-warning mb-2"></i>
                            <h5 class="card-title text-primary">Perempuan</h5>
                            <h2 class="text-dark">{{ $statistikJenisKelamin['Perempuan'] ?? 0 }}</h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Information Cards -->
            <div class="row mt-4">
                <div class="col-md-4 mb-4">
                    <div class="card border-left-info shadow-sm h-100 py-3">
                        <div class="card-body text-center">
                            <i class="fas fa-sign-out-alt fa-2x text-info mb-2"></i>
                            <h5 class="card-title text-primary">Penduduk Pindah</h5>
                            <h2 class="text-dark">{{ $totalPendudukPindah }}</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="card border-left-danger shadow-sm h-100 py-3">
                        <div class="card-body text-center">
                            <i class="fas fa-baby fa-2x text-danger mb-2"></i>
                            <h5 class="card-title text-primary">Penduduk Lahir</h5>
                            <h2 class="text-dark">{{ $totalPendudukLahir }}</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="card border-left-secondary shadow-sm h-100 py-3">
                        <div class="card-body text-center">
                            <i class="fas fa-id-card fa-2x text-secondary mb-2"></i>
                            <h5 class="card-title text-primary">Total Kartu Keluarga</h5>
                            <h2 class="text-dark">{{ $totalKartuKeluarga }}</h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Kadus Information Cards -->
            <div class="row mt-4">
                <div class="col-md-4 mb-4">
                    <div class="card border-left-primary shadow-sm h-100 py-3">
                        <div class="card-body text-center">
                            <i class="fas fa-users fa-2x text-primary mb-2"></i>
                            <h5 class="card-title text-primary">Kadus 1</h5>
                            <h2 class="text-dark">{{ $jumlahKadus1 }}</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="card border-left-success shadow-sm h-100 py-3">
                        <div class="card-body text-center">
                            <i class="fas fa-users fa-2x text-success mb-2"></i>
                            <h5 class="card-title text-primary">Kadus 2</h5>
                            <h2 class="text-dark">{{ $jumlahKadus2 }}</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="card border-left-warning shadow-sm h-100 py-3">
                        <div class="card-body text-center">
                            <i class="fas fa-users fa-2x text-warning mb-2"></i>
                            <h5 class="card-title text-primary">Kadus 3</h5>
                            <h2 class="text-dark">{{ $jumlahKadus3 }}</h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics: Perkawinan and Agama -->
            <div class="row mt-4">
                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <h5 class="card-title text-primary">Statistik Status Perkawinan</h5>
                            <ul class="list-group">
                                @foreach ($statistikStatusPerkawinan as $status)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        {{ $status->status_perkawinan }}
                                        <span class="badge bg-primary rounded-pill text-white">{{ $status->total }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <h5 class="card-title text-primary">Statistik Agama</h5>
                            <ul class="list-group">
                                @foreach ($statistikAgama as $agama)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        {{ $agama->agama }}
                                        <span class="badge bg-primary rounded-pill text-white">{{ $agama->total }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Penduduk Terbaru Table -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0 text-white">Penduduk Terbaru</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>NIK</th>
                                        <th>Alamat</th>
                                        <th>Tanggal Lahir</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pendudukTerbaru as $penduduk)
                                        <tr>
                                            <td>{{ $penduduk->nama }}</td>
                                            <td>{{ $penduduk->nik }}</td>
                                            <td>{{ $penduduk->desa }}</td>
                                            <td>{{ $penduduk->tanggal_lahir }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
