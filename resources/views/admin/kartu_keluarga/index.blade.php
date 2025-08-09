@extends('admin.layouts.app')

@section('title', 'Data Kartu Keluarga')

@section('content')
<div class="card shadow-lg border-0 rounded-lg">
    <div class="card-body">
        <div class="container-fluid">
            <h1 class="h3 mb-4 text-gray-800">Kartu Keluarga</h1>
            <a href="{{ route('admin.kartu-keluarga.create') }}" class="btn btn-primary mb-3">Tambah Kartu Keluarga</a>
            <table class="table table-bordered">
                <thead class="bg-primary text-white">
                    <tr class="text-center">
                        <th>No</th>
                        <th>No KK</th>
                        <th>Kepala Keluarga</th>
                        <th>Desa</th>
                        <th>Kadus</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kartuKeluarga as $index => $kartu)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $kartu->no_kk }}</td>
                        <td >{{ $kartu->kepala_keluarga }}</td>
                        <td class="text-center">{{ $kartu->desa }}</td>
                        <td class="text-center">{{ $kartu->kadus }}</td>
                        <td class="text-center">
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                    Actions
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('admin.kartu-keluarga.edit', $kartu->id_kk) }}">Edit</a></li>
                                    <li>
                                        <form action="{{ route('admin.kartu-keluarga.destroy', $kartu->id_kk) }}" method="POST" style="display:inline;">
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
            {!! $kartuKeluarga->links() !!}
        </div>
    </div>
</div>
@endsection
