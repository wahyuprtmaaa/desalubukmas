<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Keterangan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            line-height: 1.6;
        }
        .header {
            text-align: center;
            font-weight: bold;
            margin-bottom: 30px;
        }
        .header h3 {
            text-decoration: underline;
        }
        .content {
            margin-top: 20px;
            text-align: justify;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
        }
        .footer p {
            margin: 0;
        }
        .signature {
            margin-top: 60px;
            text-align: right;
        }
        .date {
            margin-top: 20px;
            text-align: right;
        }
        table {
            width: 100%;
            margin-top: 10px;
        }
        table td {
            padding: 5px 0;
        }
        table td:first-child {
            width: 200px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h3>PEMERINTAH KABUPATEN MUSI RAWAS</h3>
        <p>DESA LUBUK MAS</p>
        <p>KECAMATAN RAWAS ULU</p>
        <hr>
        <h3>SURAT KETERANGAN</h3>
        <p>Nomor: {{ $penduduk->nik }}/2025</p>
    </div>

    <div class="content">
        <p>Yang bertanda tangan di bawah ini:</p>
        <table>
            <tr>
                <td><strong>Nama Kepala Desa</strong></td>
                <td>: Gunawan S.Kom</td>
            </tr>
            <tr>
                <td><strong>Alamat Desa</strong></td>
                <td>: Desa Lubuk Mas Kec. Rawas Ulu, Kabupaten Musi Rawas, Sumatera Selatan</td>
            </tr>
        </table>
        <p>Dengan ini menerangkan bahwa:</p>
        <table>
            <tr>
                <td><strong>Nama</strong></td>
                <td>: {{ $penduduk->nama }}</td>
            </tr>
            <tr>
                <td><strong>NIK</strong></td>
                <td>: {{ $penduduk->nik }}</td>
            </tr>
            <tr>
                <td><strong>Tempat, Tanggal Lahir</strong></td>
                <td>: {{ $penduduk->tempat_lahir }}, {{ $penduduk->tanggal_lahir }}</td>
            </tr>
            <tr>
                <td><strong>Alamat</strong></td>
                <td>: Desa {{ $penduduk->desa }}</td>
            </tr>
            <tr>
                <td><strong>Status Perkawinan</strong></td>
                <td>: {{ $penduduk->status_perkawinan }}</td>
            </tr>
        </table>
        <p>Demikian surat keterangan ini dibuat untuk keperluan administrasi.</p>
    </div>

    <div class="footer">
        <div class="date">
            <p>Desa Lubuk Mas, {{ \Carbon\Carbon::now()->isoFormat('D MMMM YYYY') }}</p>
        </div>
        <div class="signature">
            <p><strong>Kepala Desa</strong></p>
            <p>Gunawan S.Kom</p>
        </div>
    </div>
</body>
</html>
