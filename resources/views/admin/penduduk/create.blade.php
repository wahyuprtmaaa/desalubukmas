@extends('admin.layouts.app')

@section('title', 'Tambah Data Penduduk')

@section('content')
<div class="card shadow-lg border-0 rounded-lg">
    <div class="card-body">
        <div class="container py-5">
            <h1 class="text-center text-primary mb-5"><b>Tambah Penduduk</b></h1>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Whoops!</strong> Ada beberapa masalah pada input Anda.<br><br>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="d-flex justify-content-start align-items-center mb-3">
                <form action="{{ route('admin.penduduk.importExcel') }}" method="POST" enctype="multipart/form-data" class="d-flex gap-2">
                    @csrf
                    <div class="input-group" style="max-width: 400px;">
                        <input type="file" name="file" class="form-control" id="file" required>
                        <button type="submit" class="btn btn-primary mx-2">
                            <i class="fa fa-upload"></i> Import
                        </button>
                    </div>
                </form>
            </div>
            <small class="text-muted d-block mb-4">
                * Hanya file dengan format <strong>.xls</strong> atau <strong>.xlsx</strong>.
            </small>

            <form action="{{ route('admin.penduduk.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nik"><strong>NIK</strong></label>
                        <input type="text" name="nik" id="nik" class="form-control" value="{{ old('nik') }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="nama"><strong>Nama</strong></label>
                        <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama') }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="tempat_lahir"><strong>Tempat Lahir</strong></label>
                        <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control" value="{{ old('tempat_lahir') }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_lahir"><strong>Tanggal Lahir</strong></label>
                        <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir') }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="kelamin"><strong>Kelamin</strong></label>
                        <select name="kelamin" id="kelamin" class="form-control" required>
                            <option value="Laki-laki" {{ old('kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="desa"><strong>Desa</strong></label>
                        <input type="text" name="desa" id="desa" class="form-control" value="{{ old('desa') }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="kadus"><strong>Kadus</strong></label>
                        <select name="kadus" id="kadus" class="form-control" required>
                            <option value="1" {{ old('kadus') == '1' ? 'selected' : '' }}>Kadus 1</option>
                            <option value="2" {{ old('kadus') == '2' ? 'selected' : '' }}>Kadus 2</option>
                            <option value="3" {{ old('kadus') == '3' ? 'selected' : '' }}>Kadus 3</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="agama"><strong>Agama</strong></label>
                        <select name="agama" id="agama" class="form-control" required>
                            <option value="Islam" {{ old('agama') == 'Islam' ? 'selected' : '' }}>Islam</option>
                            <option value="Kristen" {{ old('agama') == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                            <option value="Katolik" {{ old('agama') == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                            <option value="Hindu" {{ old('agama') == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                            <option value="Buddha" {{ old('agama') == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                            <option value="Konghucu" {{ old('agama') == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="status_perkawinan"><strong>Status Perkawinan</strong></label>
                        <select name="status_perkawinan" id="status_perkawinan" class="form-control" required>
                            <option value="Belum Kawin" {{ old('status_perkawinan') == 'Belum Kawin' ? 'selected' : '' }}>Belum Kawin</option>
                            <option value="Kawin" {{ old('status_perkawinan') == 'Kawin' ? 'selected' : '' }}>Kawin</option>
                            <option value="Cerai Hidup" {{ old('status_perkawinan') == 'Cerai Hidup' ? 'selected' : '' }}>Cerai Hidup</option>
                            <option value="Cerai Mati" {{ old('status_perkawinan') == 'Cerai Mati' ? 'selected' : '' }}>Cerai Mati</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="pekerjaan"><strong>Pekerjaan</strong></label>
                        <input type="text" name="pekerjaan" id="pekerjaan" class="form-control" value="{{ old('pekerjaan') }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 text-center mt-4">
                        <button type="submit" class="btn btn-primary btn-block">Tambah Penduduk</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
