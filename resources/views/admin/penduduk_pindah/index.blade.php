@extends('admin.layouts.app')
@section('title', 'Data Penduduk Pindah')
@section('content')
<div class="card shadow-lg border-0 rounded-lg">
    <div class="card-body">
        <div class="container-fluid">
            <h1 class="h3 mb-4 text-gray-800">Penduduk Pindah</h1>
            <a href="{{ route('admin.penduduk-pindah.create') }}" class="btn btn-primary mb-3">Tambah Penduduk Pindah</a>
            <table class="table table-bordered">
                <thead class="bg-primary text-white">
                    <tr class="text-center">
                        <th>No</th>
                        <th>Nama Penduduk</th>
                        <th>Tanggal Pindah</th>
                        <th>Alasan Pindah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendudukPindah as $index => $penduduk)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $penduduk->penduduk->nama ?? '-' }}</td>
                        <td class="text-center">{{ $penduduk->tanggal_pindah }}</td>
                        <td>{{ $penduduk->alasan_pindah }}</td>
                        <td class="text-center">
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                    Actions
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('admin.penduduk-pindah.edit', $penduduk->id_pindah) }}">Edit</a></li>
                                    <li>
                                        <form action="{{ route('admin.penduduk-pindah.destroy', $penduduk->id_pindah) }}" method="POST" style="display:inline;">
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
            {!! $pendudukPindah->links() !!}
        </div>
    </div>
</div>
@endsection
