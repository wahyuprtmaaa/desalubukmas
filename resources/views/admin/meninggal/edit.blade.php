@extends('admin.layouts.app')

@section('title', 'Edit Data Meninggal')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Data Meninggal</h1>
    <form action="{{ route('admin.meninggal.update', $meninggal->id_meninggal) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="id_penduduk">Penduduk</label>
            <select name="id_penduduk" id="id_penduduk" class="form-control" required>
                <option value="">Pilih Penduduk</option>
                @foreach($penduduks as $penduduk)
                    <option value="{{ $penduduk->id_penduduk }}" {{ $penduduk->id_penduduk == $meninggal->id_penduduk ? 'selected' : '' }}>{{ $penduduk->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="tanggal_meninggal">Tanggal Meninggal</label>
            <input type="date" name="tanggal_meninggal" id="tanggal_meninggal" class="form-control" value="{{ $meninggal->tanggal_meninggal }}" required>
        </div>
        <div class="form-group">
            <label for="sebab">Sebab</label>
            <input type="text" name="sebab" id="sebab" class="form-control" value="{{ $meninggal->sebab }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
