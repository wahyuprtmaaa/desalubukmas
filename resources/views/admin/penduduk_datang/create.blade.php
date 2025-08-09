@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Tambah Penduduk Datang</h1>
    <form action="{{ route('admin.penduduk-datang.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="nama_pendatang">Nama Pendatang</label>
            <input type="text" name="nama_pendatang" id="nama_pendatang" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="nik">NIK</label>
            <input type="text" name="nik" id="nik" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="kelamin">Kelamin</label>
            <select name="kelamin" id="kelamin" class="form-control" required>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
        </div>
        <div class="form-group">
            <label for="tanggal">Tanggal</label>
            <input type="date" name="tanggal" id="tanggal" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="pelapor">Pelapor</label>
            <input type="text" name="pelapor" id="pelapor" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
