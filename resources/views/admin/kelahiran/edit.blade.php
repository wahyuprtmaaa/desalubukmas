@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Kelahiran</h1>
    <form action="{{ route('admin.kelahiran.update', $kelahiran->id_lahir) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="nama_anak">Nama Anak</label>
            <input type="text" name="nama_anak" id="nama_anak" class="form-control" value="{{ $kelahiran->nama_anak }}" required>
        </div>
        <div class="form-group">
            <label for="tanggal_lahir">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control" value="{{ $kelahiran->tanggal_lahir }}" required>
        </div>
        <div class="form-group">
            <label for="kelamin">Kelamin</label>
            <select name="kelamin" id="kelamin" class="form-control" required>
                <option value="Laki-laki" {{ $kelahiran->kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                <option value="Perempuan" {{ $kelahiran->kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>
        <div class="form-group">
            <label for="id_kk">ID Kartu Keluarga</label>
            <select name="id_kk" id="id_kk" class="form-control" required>
                @foreach($kartuKeluarga as $kk)
                    <option value="{{ $kk->id_kk }}" {{ $kelahiran->id_kk == $kk->id_kk ? 'selected' : '' }}>
                        {{ $kk->id_kk }} - {{ $kk->kepala_keluarga }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
