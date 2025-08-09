<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Penduduk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KyZXEJX3sD65g5tbvke2TpYI1OZwpCj88dxljsI1Sk6jzQvBjwY5gP0ruY0h/y3t" crossorigin="anonymous">
    <style>
        body {
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        th {
            background-color: #f2f2f2;
            text-align: center;
        }
        td {
            text-align: left;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4">Daftar Penduduk</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>Tempat Lahir</th>
                    <th>Tanggal Lahir</th>
                    <th>Kelamin</th>
                    <th>Desa</th>
                    <th>Kadus</th>
                    <th>Agama</th>
                    <th>Status perkawinan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($penduduks as $penduduk)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $penduduk->nik }}</td>
                    <td>{{ $penduduk->nama }}</td>
                    <td>{{ $penduduk->tempat_lahir }}</td>
                    <td>{{ \Carbon\Carbon::parse($penduduk->tanggal_lahir)->format('d-m-Y') }}</td>
                    <td>{{ $penduduk->kelamin }}</td>
                    <td>{{ $penduduk->desa }}</td>
                    <td>{{ $penduduk->kadus }}</td>
                    <td>{{ $penduduk->agama }}</td>
                    <td>{{ $penduduk->status_perkawinan }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
