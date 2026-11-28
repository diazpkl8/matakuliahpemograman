<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Mata Kuliah</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        h2, .subjudul {
            text-align: center;
        }

        .aksi {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin: 25px 0;
        }

        select, button, .tombol {
            padding: 10px 14px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        button {
            background: #555;
            color: white;
        }

        .pdf {
            background: #dc3545;
            color: white;
        }

        .excel {
            background: #198754;
            color: white;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 11px;
        }

        th {
            background: #17365d;
            color: white;
            text-align: center;
        }

        td:first-child,
        td:nth-child(4),
        td:nth-child(5) {
            text-align: center;
        }

        .rekap {
            margin-top: 20px;
            padding: 15px;
            background: #eef3f8;
            border-radius: 5px;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .container {
                box-shadow: none;
                max-width: 100%;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h2>LAPORAN DATA MATA KULIAH</h2>
    <p class="subjudul">UNIVERSITAS PAMULANG</p>
    <p class="subjudul">PROGRAM STUDI TEKNIK INFORMATIKA</p>

    <hr>

    <div class="aksi no-print">

        <form action="{{ route('laporan.matkul') }}" method="GET">

            <label>Filter Kategori:</label>

            <select name="kategori" onchange="this.form.submit()">

                <option value="Semua"
                    {{ $kategori_aktif == 'Semua' ? 'selected' : '' }}>
                    Semua Kategori
                </option>

                <option value="Wajib"
                    {{ $kategori_aktif == 'Wajib' ? 'selected' : '' }}>
                    Wajib
                </option>

                <option value="Peminatan"
                    {{ $kategori_aktif == 'Peminatan' ? 'selected' : '' }}>
                    Peminatan
                </option>

            </select>
        </form>

        <div>
            <a class="tombol pdf"
               href="{{ route('laporan.matkul.pdf', ['kategori' => $kategori_aktif]) }}">
                Export PDF
            </a>

            <a class="tombol excel"
               href="{{ route('laporan.matkul.excel', ['kategori' => $kategori_aktif]) }}">
                Export Excel / CSV
            </a>

            <button onclick="window.print()">Cetak</button>
        </div>

    </div>

    <p>
        Kategori yang ditampilkan:
        <strong>{{ $kategori_aktif }}</strong>
    </p>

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
        <h3>Rekapitulasi Laporan</h3>

        Jumlah Mata Kuliah:
        <strong>{{ $rekap['jumlah_matkul'] }}</strong>
        <br>

        Total SKS:
        <strong>{{ $rekap['total_sks'] }}</strong>
    </div>

</div>

</body>
</html>
