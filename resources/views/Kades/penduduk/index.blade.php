@extends('kades.layouts.app')

@section('title', 'Data Penduduk')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="mb-0">Data Penduduk</h1>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-4">
                <form id="search-form" class="d-flex justify-content-end">
                    <div class="input-group w-auto">
                        <input type="text" class="form-control border-end-0" id="search-input" placeholder="Cari data" value="{{ $search }}">
                    </div>
                </form>
                <div>
                    <a href="{{ route('kades.penduduk.export.pdf') }}" class="btn btn-danger btn-sm me-2">
                        <i class="fas fa-file-pdf"></i> Download PDF
                    </a>
                    <a href="{{ route('kades.penduduk.export.excel') }}" class="btn btn-success btn-sm">
                        <i class="fas fa-file-excel"></i> Download Excel
                    </a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>No</th>
                            <th>NIK</th>
                            <th>Nama</th>
                            <th>Tempat Lahir</th>
                            <th>Tanggal Lahir</th>
                            <th>Kelamin</th>
                            <th>Desa</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($penduduks as $index => $penduduk)
                        <tr>
                            <td>{{ $penduduks->firstItem() + $index }}</td>
                            <td>{{ $penduduk->nik }}</td>
                            <td>{{ $penduduk->nama }}</td>
                            <td>{{ $penduduk->tempat_lahir }}</td>
                            <td>{{ \Carbon\Carbon::parse($penduduk->tanggal_lahir)->format('d-m-Y') }}</td>
                            <td>{{ $penduduk->kelamin }}</td>
                            <td>{{ $penduduk->desa }}</td>
                            <td>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                        Actions
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="{{ route('kades.penduduk.show', $penduduk->id_penduduk) }}">View</a></li>
                                    </ul>
                                </div>
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">Data tidak ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-3">
                    {{ $penduduks->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('search-input');
        const tableBody = document.querySelector('tbody');

        searchInput.addEventListener('input', function () {
            const query = searchInput.value;

            fetch(`{{ route('kades.penduduk.search') }}?search=${query}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                tableBody.innerHTML = '';

                if (data.length === 0) {
                    tableBody.innerHTML = `
                        <tr>
                            <td colspan="8" class="text-center">Data tidak ditemukan.</td>
                        </tr>
                    `;
                } else {
                    data.forEach((penduduk, index) => {
                        tableBody.innerHTML += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${penduduk.nik}</td>
                                <td>${penduduk.nama}</td>
                                <td>${penduduk.tempat_lahir}</td>
                                <td>${new Date(penduduk.tanggal_lahir).toLocaleDateString('id-ID')}</td>
                                <td>${penduduk.kelamin}</td>
                                <td>${penduduk.desa || '-'}</td>
                                <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                            Actions
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="{{ route('kades.penduduk.show', $penduduk->id_penduduk) }}">View</a></li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        `;
                    });
                }
            })
            .catch(error => console.error('Error:', error));
        });
    });
</script>
@endsection
