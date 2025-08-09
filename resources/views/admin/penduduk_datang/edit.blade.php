@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Penduduk Datang</h1>
    <form action="{{ route('admin.penduduk-datang.update', $pendudukDatang->id_datang) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="nama_pendatang">Nama Pendatang</label>
            <input type="text" name="nama_pendatang" id="nama_pendatang" class="form-control" value="{{ old('nama_pendatang', $pendudukDatang->nama_pendatang) }}" required>
        </div>
        <div class="form-group">
            <label for="nik">NIK</label>
            <input type="text" name="nik" id="nik" class="form-control" value="{{ old('nik', $pendudukDatang->nik) }}" required>
        </div>
        <div class="form-group">
            <label for="kelamin">Kelamin</label>
            <select name="kelamin" id="kelamin" class="form-control" required>
                <option value="Laki-laki" {{ old('kelamin', $pendudukDatang->kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                <option value="Perempuan" {{ old('kelamin', $pendudukDatang->kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>
        <div class="form-group">
            <label for="tanggal">Tanggal</label>
            <input type="date" name="tanggal" id="tanggal" class="form-control" value="{{ old('tanggal', $pendudukDatang->tanggal) }}" required>
        </div>
        <div class="form-group">
            <label for="pelapor">Pelapor</label>
            <input type="text" name="pelapor" id="pelapor" class="form-control" value="{{ old('pelapor', $pendudukDatang->pelapor) }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Perbarui</button>
    </form>
</div>
@endsection
