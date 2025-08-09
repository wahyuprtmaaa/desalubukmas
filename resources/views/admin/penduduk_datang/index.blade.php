@extends('admin.layouts.app')
@section('title', 'Data Penduduk Datang')
@section('content')
<div class="card shadow-lg border-0 rounded-lg">
    <div class="card-body">
        <div class="container-fluid">
            <h1 class="h3 mb-4 text-gray-800">Penduduk Datang</h1>
            <a href="{{ route('admin.penduduk-datang.create') }}" class="btn btn-primary mb-3">Tambah Penduduk Datang</a>
            <table class="table table-bordered">
                <thead class="bg-primary text-white">
                    <tr class="text-center">
                        <th>No</th>
                        <th>Nama Penduduk</th>
                        <th>Kelamin</th>
                        <th>Tanggal</th>
                        <th>Pelapor</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendudukDatang as $index => $penduduk)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $penduduk->nama_pendatang }}</td>
                        <td class="text-center">{{ $penduduk->kelamin }}</td>
                        <td class="text-center">{{ $penduduk->tanggal }}</td>
                        <td>{{ $penduduk->pelapor }}</td>
                        <td class="text-center">
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                    Actions
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('admin.penduduk-datang.edit', $penduduk->id_datang) }}">Edit</a></li>
                                    <li>
                                        <form action="{{ route('admin.penduduk-datang.destroy', $penduduk->id_datang) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger" style="border: none; background: none;">Hapus</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            {!! $pendudukDatang->links() !!}
        </div>
    </div>
</div>
@endsection
