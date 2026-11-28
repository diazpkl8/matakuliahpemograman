
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail {{ $lab['nama_lab'] }}</title>

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            padding: 40px;
            color: #333;
        }

        .card {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        h2 {
            color: #2c3e50;
            margin-top: 0;
            border-bottom: 3px solid #3498db;
            padding-bottom: 12px;
        }

        .row {
            margin-bottom: 15px;
            line-height: 1.6;
        }

        .label {
            font-weight: bold;
            width: 180px;
            display: inline-block;
            color: #555;
        }

        .fasilitas-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 6px;
            border: 1px solid #ddd;
            margin-top: 20px;
            line-height: 1.6;
        }

        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 12px;
            color: white;
            font-size: 12px;
            font-weight: bold;
        }

        .tersedia {
            background: #27ae60;
        }

        .maintenance {
            background: #e74c3c;
        }

        .btn-kembali {
            display: inline-block;
            margin-top: 20px;
            background: #2c3e50;
            color: white;
            padding: 10px 16px;
            text-decoration: none;
            border-radius: 5px;
        }

        .btn-kembali:hover {
            background: #3498db;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .card {
                padding: 20px;
            }

            .label {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="card">

        <h2>Detail Laboratorium</h2>

        <div class="row">
            <span class="label">Kode Laboratorium</span>:
            <b>{{ $lab['kode_lab'] }}</b>
        </div>

        <div class="row">
            <span class="label">Nama Laboratorium</span>:
            {{ $lab['nama_lab'] }}
        </div>

        <div class="row">
            <span class="label">Penanggung Jawab</span>:
            {{ $lab['penanggung_jawab'] }}
        </div>

        <div class="row">
            <span class="label">Kapasitas Komputer</span>:
            {{ $lab['kapasitas_pc'] }} Unit PC
        </div>

        <div class="row">
            <span class="label">Status Laboratorium</span>:

            @if ($lab['status'] == 'Tersedia')
                <span class="badge tersedia">
                    Tersedia
                </span>
            @else
                <span class="badge maintenance">
                    Sedang Maintenance
                </span>
            @endif
        </div>

        <div class="fasilitas-box">
            <b>Fasilitas Laboratorium:</b>
            <br>
            {{ $lab['fasilitas'] }}
        </div>

        <a href="{{ url('/laboratorium') }}" class="btn-kembali">
            &larr; Kembali ke Direktori Laboratorium
        </a>

    </div>

</body>
</html>
