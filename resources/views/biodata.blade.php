<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="widht=device-width, initial-scale=1.0">
    <title>Biodata Mahasiswa</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; padding: 40px; }
        .card { background: white; max-width: 500px; margin: auto; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1) }
        h2 { color: #ff2d20; margin-top: 0; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        p { line-height: 1.6; color: #333; }
        .label { font-weight: bold; width: 130px; display: inline-block; }
        </style>
        </head>
        <body>
            <div class="card">
                <h2>Kartu Biodata Mahasiswa</h2>
                <p><scan class="label">NIM</span>: {{ $nim }}</p>
                <p><scan class="label">Nama Lengkap</span>: {{ $nama }}</p>
                <p><scan class="label">Program Studi</span>: {{ $prodi }}</p>
                <p><scan class="label">Semester</span>: {{ $semester }}</p>
</div>
        </body>
        </html>