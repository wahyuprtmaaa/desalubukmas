@extends('admin.layouts.app')
@section('title', 'Edit Data Keluarga')
@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Kartu Keluarga</h1>
    <form action="{{ route('admin.kartu-keluarga.update', $kartuKeluarga->id_kk) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="no_kk">No KK</label>
            <input type="text" name="no_kk" id="no_kk" class="form-control" value="{{ old('no_kk', $kartuKeluarga->no_kk) }}" required>
        </div>
        <div class="form-group">
            <label for="kepala_keluarga">Kepala Keluarga</label>
            <input type="text" name="kepala_keluarga" id="kepala_keluarga" class="form-control" value="{{ old('kepala_keluarga', $kartuKeluarga->kepala_keluarga) }}" required>
        </div>
        <div class="form-group">
            <label for="desa">Desa</label>
            <input type="text" name="desa" id="desa" class="form-control" value="{{ old('desa', $kartuKeluarga->desa) }}" required>
        </div>
        <div class="form-group">
            <label for="rt">RT</label>
            <input type="text" name="rt" id="rt" class="form-control" value="{{ old('rt', $kartuKeluarga->rt) }}" required>
        </div>
        <div class="form-group">
            <label for="rw">RW</label>
            <input type="text" name="rw" id="rw" class="form-control" value="{{ old('rw', $kartuKeluarga->rw) }}" required>
        </div>
        <div class="form-group">
            <label for="kecamatan">Kecamatan</label>
            <input type="text" name="kecamatan" id="kecamatan" class="form-control" value="{{ old('kecamatan', $kartuKeluarga->kecamatan) }}" required>
        </div>
        <div class="form-group">
            <label for="kabupaten">Kabupaten</label>
            <input type="text" name="kabupaten" id="kabupaten" class="form-control" value="{{ old('kabupaten', $kartuKeluarga->kabupaten) }}" required>
        </div>
        <div class="form-group">
            <label for="provinsi">Provinsi</label>
            <input type="text" name="provinsi" id="provinsi" class="form-control" value="{{ old('provinsi', $kartuKeluarga->provinsi) }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
