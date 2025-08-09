@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Penduduk Pindah</h1>
    <form action="{{ route('admin.penduduk-pindah.update', $pendudukPindah->id_pindah) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="id_penduduk">ID Penduduk</label>
            <select name="id_penduduk" id="id_penduduk" class="form-control" required>
                <option value="" disabled>Pilih Penduduk</option>
                @foreach($penduduk as $pendudukItem)
                    <option value="{{ $pendudukItem->id_penduduk }}" {{ $pendudukItem->id_penduduk == $pendudukPindah->id_penduduk ? 'selected' : '' }}>
                        {{ $pendudukItem->id_penduduk }} - {{ $pendudukItem->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="tanggal_pindah">Tanggal Pindah</label>
            <input type="date" name="tanggal_pindah" id="tanggal_pindah" class="form-control" value="{{ old('tanggal_pindah', $pendudukPindah->tanggal_pindah) }}" required>
        </div>

        <div class="form-group">
            <label for="alasan_pindah">Alasan Pindah</label>
            <textarea name="alasan_pindah" id="alasan_pindah" class="form-control" required>{{ old('alasan_pindah', $pendudukPindah->alasan_pindah) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
