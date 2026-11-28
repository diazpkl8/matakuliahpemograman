
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Mata Kuliah</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        .kop {
            text-align: center;
            border-bottom: 3px double black;
            padding-bottom: 10px;
        }

        .kop h2, .kop h3 {
            margin: 5px;
        }

        .judul {
            text-align: center;
            margin: 25px 0;
        }

        .tanggal {
            text-align: right;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid black;
            padding: 7px;
        }

        th {
            background: #ddd;
            text-align: center;
        }

        .rekap {
            margin-top: 20px;
        }

        .ttd {
            width: 250px;
            margin-left: auto;
            margin-top: 40px;
            text-align: center;
        }
    </style>
</head>

<body>

    <div class="kop">
        <h2>UNIVERSITAS PAMULANG</h2>
        <h3>PROGRAM STUDI TEKNIK INFORMATIKA</h3>
        <p>Laporan Data Mata Kuliah</p>
    </div>

    <div class="judul">
        <h3>LAPORAN DATA MATA KULIAH</h3>
        <p>Kategori: {{ $kategori_aktif }}</p>
    </div>

    <div class="tanggal">
        Tanggal Cetak: {{ $tanggal_cetak }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Mata Kuliah</th>
                <th>SKS</th>
                <th>Semester</th>
                <th>Kategori</th>
                <th>Dosen</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($data_matkul as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item['kode'] }}</td>
                    <td>{{ $item['nama'] }}</td>
                    <td>{{ $item['sks'] }}</td>
                    <td>{{ $item['semester'] }}</td>
                    <td>{{ $item['kategori'] }}</td>
                    <td>{{ $item['dosen'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center">
                        Data mata kuliah tidak ditemukan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="rekap">
        <strong>REKAPITULASI</strong>
        <p>
            Jumlah Mata Kuliah: {{ $rekap['jumlah_matkul'] }}<br>
            Total SKS: {{ $rekap['total_sks'] }}
        </p>
    </div>

    <div class="ttd">
        <p>Mengetahui,</p>
        <p>Ketua Program Studi</p>
        <br><br><br>
        <strong>(...................................)</strong>
    </div>

</body>
</html>
