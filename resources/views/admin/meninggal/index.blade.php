@extends('admin.layouts.app')

@section('title', 'Data Meninggal')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Data Meninggal</h1>
    <a href="{{ route('admin.meninggal.create') }}" class="btn btn-primary mb-3">Tambah Data Meninggal</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead class="bg-primary text-white">
            <tr>
                <th class="text-center">No</th>
                <th class="text-center">Nama Penduduk</th>
                <th class="text-center">Tanggal Meninggal</th>
                <th>Sebab</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($meninggal as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ $item->penduduk->nama }}</td>
                    <td class="text-center">{{ $item->tanggal_meninggal }}</td>
                    <td>{{ $item->sebab }}</td>
                    <td class="text-center">
                        <div class="btn-group">
                            <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                Actions
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('admin.meninggal.edit', $item->id_meninggal) }}">Edit</a></li>
                                <li>
                                    <form action="{{ route('admin.meninggal.destroy', $item->id_meninggal) }}" method="POST" style="display:inline;">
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
    {!! $meninggal->links() !!}
</div>
@endsection
