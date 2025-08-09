@extends('admin.layouts.app')
@section('title', 'Data Penduduk')
@section('content')
<div class="card shadow-lg border-0 rounded-lg">
    <div class="card-body">
        <div class="container-fluid">
            <h2>Daftar Penduduk</h2>
            <div class="d-flex justify-content-between mb-3 align-items-center">
                <form action="{{ route('admin.penduduk.index') }}" method="GET" class="d-flex">
                    <div class="input-group">
                        <span class="input-group-text text-body"><i class="fas fa-search" aria-hidden="true"></i></span>
                        <input type="text" class="form-control" name="search" placeholder="Cari nama, nik, tempat lahir..." value="{{ $search }}">
                    </div>
                </form>
                <div>
                    <a href="{{ route('admin.penduduk.exportPDF') }}" class="btn btn-danger me-2">
                        <i class="fa fa-file-pdf"></i> Export to PDF
                    </a>
                    <a href="{{ route('admin.penduduk.exportExcel') }}" class="btn btn-success">
                        <i class="fa fa-file-excel"></i> Export to Excel
                    </a>
                    <a href="{{ route('admin.penduduk.create') }}" class="btn btn-primary ms-2">
                        <i class="fa fa-plus"></i> Tambah Penduduk
                    </a>
                </div>
            </div>
            <table class="table table-bordered">
                <thead class="bg-primary text-white">
                    <tr class="text-center">
                        <th>#</th>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Tempat Lahir</th>
                        <th>Tanggal Lahir</th>
                        <th>Kelamin</th>
                        <th>Desa</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($penduduks as $penduduk)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $penduduk->nik }}</td>
                        <td>{{ $penduduk->nama }}</td>
                        <td>{{ $penduduk->tempat_lahir }}</td>
                        <td>{{ $penduduk->tanggal_lahir }}</td>
                        <td>{{ $penduduk->kelamin }}</td>
                        <td>Desa {{ $penduduk->desa }}</td>
                        <td>{{ $penduduk->status_perkawinan }}</td>
                        <td>
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                    Actions
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('admin.penduduk.show', $penduduk->id_penduduk) }}">View</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.penduduk.edit', $penduduk->id_penduduk) }}">Edit</a></li>
                                    <li>
                                        <form action="{{ route('admin.penduduk.destroy', $penduduk->id_penduduk) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger" style="border: none; background: none;">Hapus</button>
                                        </form>
                                    </li>
                                    <li><a class="dropdown-item" href="{{ route('admin.penduduk.printSuratKeterangan', $penduduk->id_penduduk) }}">Cetak Surat Keterangan Desa</a></li>
                                </ul>
                            </div>
                        </td>

                    </tr>
                    @endforeach
                </tbody>
            </table>
            {!! $penduduks->links() !!}
        </div>
    </div>
</div>
@endsection
