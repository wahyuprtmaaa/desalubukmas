@extends('admin.layouts.app')

@section('title', 'Tambah Data Meninggal')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Tambah Data Meninggal</h1>
    <form action="{{ route('admin.meninggal.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="id_penduduk">Penduduk</label>
            <select name="id_penduduk" id="id_penduduk" class="form-control" required>
                <option value="">Pilih Penduduk</option>
                @foreach($penduduks as $penduduk)
                    <option value="{{ $penduduk->id_penduduk }}">{{ $penduduk->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="tanggal_meninggal">Tanggal Meninggal</label>
            <input type="date" name="tanggal_meninggal" id="tanggal_meninggal" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="sebab">Sebab</label>
            <input type="text" name="sebab" id="sebab" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
