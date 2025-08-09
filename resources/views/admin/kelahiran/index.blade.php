@extends('admin.layouts.app')
@section('title', 'Data Kelahiran')
@section('content')
<div class="card shadow-lg border-0 rounded-lg">
    <div class="card-body">
        <div class="container-fluid">
            <h1 class="h3 mb-4 text-gray-800">Kelahiran</h1>
            <a href="{{ route('admin.kelahiran.create') }}" class="btn btn-primary mb-3">Tambah Kelahiran</a>
            <table class="table table-bordered">
                <thead class="bg-primary text-white">
                    <tr class="text-center">
                        <th>No</th>
                        <th>Nama Bayi</th>
                        <th>Tanggal Lahir</th>
                        <th>Kelamin</th>
                        <th>ID KK</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kelahiran as $kelahiran_item)
                    <tr class="text-center">
                        <td>{{ $kelahiran_item->id_lahir }}</td>
                        <td>{{ $kelahiran_item->nama_anak }}</td>
                        <td>{{ $kelahiran_item->tanggal_lahir }}</td>
                        <td>{{ $kelahiran_item->kelamin }}</td>
                        <td>{{ $kelahiran_item->id_kk }}</td>
                        <td>
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                    Actions
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('admin.kelahiran.edit', $kelahiran_item->id_lahir) }}">Edit</a></li>
                                    <li>
                                        <form action="{{ route('admin.kelahiran.destroy', $kelahiran_item->id_lahir) }}" method="POST" style="display:inline;">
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
            {!! $kelahiran->links() !!}
        </div>
    </div>
</div>
@endsection
