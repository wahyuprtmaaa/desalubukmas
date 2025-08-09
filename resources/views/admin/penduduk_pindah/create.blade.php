@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Tambah Penduduk Pindah</h1>
    <form action="{{ route('admin.penduduk-pindah.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="id_penduduk">ID Penduduk</label>
            <select name="id_penduduk" id="id_penduduk" class="form-control" required>
                <option value="" disabled selected>Pilih Penduduk</option>
                @foreach($penduduk as $penduduks)
                    <option value="{{ $penduduks->id_penduduk }}">{{ $penduduks->id_penduduk }} - {{ $penduduks->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="tanggal_pindah">Tanggal Pindah</label>
            <input type="date" name="tanggal_pindah" id="tanggal_pindah" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="alasan_pindah">Alasan Pindah</label>
            <textarea name="alasan_pindah" id="alasan_pindah" class="form-control" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
