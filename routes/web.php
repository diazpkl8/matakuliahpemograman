<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\LaboratoriumController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PerpusAuthController;
use App\Http\Controllers\NilaiAkademikController;
use App\Http\Controllers\LaporanController;

Route::get('/tentang', function () {
    return view('tentang');
});

// Laporan Mata Kuliah
Route::get('/laporan-matkul',
    [LaporanController::class, 'indexMatkul']
)->name('laporan.matkul');

Route::get('/laporan-matkul/pdf',
    [LaporanController::class, 'exportPdfMatkul']
)->name('laporan.matkul.pdf');

Route::get('/laporan-matkul/excel',
    [LaporanController::class, 'exportExcelMatkul']
)->name('laporan.matkul.excel');

Route::prefix('laporan')->group(function () {

    // Halaman utama laporan
    Route::get('/', [LaporanController::class, 'index']);

    // Export PDF
    Route::get('/pdf', [LaporanController::class, 'exportPdf']);

    // Export Excel / CSV
    Route::get('/excel', [LaporanController::class, 'exportExcel']);
});

Route::prefix('uji-nilai')->group(function () {
    Route::get('/', [NilaiAkademikController::class, 'index']);
    Route::get('/hitung/{nim}', [NilaiAkademikController::class, 'hitungIp']);
});

Route::get('/perpus/katalog-api', function () {
    return view('perpus_katalog_api');
});

Route::get('/client-mahasiswa', function () {
    return view('client_mahasiswa');
});

Route::prefix('perpus')->group(function () {
    Route::get('/register', [PerpusAuthController::class, 'register']);
    Route::post('/register', [PerpusAuthController::class, 'simpanRegister']);
    
    Route::get('/login', [PerpusAuthController::class, 'login'])->name('login');
    Route::post('/login', [PerpusAuthController::class, 'cekLogin']);

    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [PerpusAuthController::class, 'dashboard']);
        Route::post('/logout', [PerpusAuthController::class, 'logout']);

        Route::get('/kelola-buku', function () {
            return "<h1>Halaman Kelola Buku (Pustakawan)</h1><a href='/perpus/dashboard'>Kembali</a>";
        })->middleware('role:pustakawan');

        Route::get('/pinjam-buku', function () {
            return "<h1>Halaman Pinjam Buku (Anggota)</h1><a href='/perpus/dashboard'>Kembali</a>";
        })->middleware('role:anggota');
    });
});

Route::get('/register', [AuthController::class, 'tampilRegister']);
Route::post('/register', [AuthController::class, 'prosesRegister']);

Route::get('/login', [AuthController::class, 'tampilLogin'])->name('login');
Route::post('/login', [AuthController::class, 'prosesLogin']);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/panel-admin', function () {
        return "<h1>Panel Ruang Server Admin</h1><p>Halo Admin! Kamu memiliki hak akses penuh di halaman ini.</p><a href='/dashboard'>Kembali ke Dashboard</a>";
    })->middleware('role:admin');
Route::get('/krs-mahasiswa', function () {
        return "<h1>Halaman Pengisian KRS Mahasiswa</h1><p>Silakan pilih mata kuliah sesuai peminatan kamu semester ini.</p><a href='/dashboard'>Kembali ke Dashboard</a>";
    })->middleware('role:mahasiswa');
});


Route::get('/', function () {
    return view('welcome');
});

Route::prefix('laboratorium')->group(function () {

    // Menampilkan seluruh laboratorium
    Route::get('/', [LaboratoriumController::class, 'index']);

    // Menampilkan detail laboratorium berdasarkan kode
    Route::get('/detail/{kode}', [LaboratoriumController::class, 'detail']);

    // Filter laboratorium berdasarkan status
    Route::get('/status/{status?}', [LaboratoriumController::class, 'statusLab']);

});


Route::get('/', function () {
    return view('welcome');
});

Route::prefix('matakuliah')->group(function () {
    Route::get('/', [MataKuliahController::class, 'index']);
    Route::get('/{kode}', [MataKuliahController::class, 'detail']);
});

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/salam', function () {
    return "Selamat Pagi! Saya sedang belajar Framework laravel.";
});

Route::get('/info-kampus', function() {
    return "<h1>Portal Akademik Kampus</h1><p>Selamat datang di sistem informasi terpadu.</p>";
});

Route::get('/mahasiswa/{diaz}', function ($diaz) {
    return "Halo, ini adalah halaman profil mahasiswa bernama: <b>" . $diaz . "</b>";
});

Route::get('/nilai/{PemogramanWeb}/{skor}', function ($matkul, $skor) {
    return "Mata Kuliah: <b>" . $matkul . "</b> <br> Nilai Akhir: <b>" . $skor . "</b>";
});

Route::get('/katalog/{kategori?}', function ($kategori = 'Semua Kategori Barang') {
    return "Menampilkan daftar produk untuk ketegori: <b>" . $kategori . "</b>";
});

Route::get('/cek-nim/{nim}', function ($nim) {
    return "NIM Mahasiswa valid: " . $nim;
})->where('nim', '[0-9]+');

Route::get('/biodata', function() {
    return view('biodata', [
        'nim'       => '231011400708',
        'nama'      => 'Diaz Fabian Luthfi',
        'prodi'     => 'Teknik Informatika',
        'semester'  => 5
    ]);
});

Route::prefix('admin')->group(function () {
    Route::get('/dosen', function () {
        return "Halaman Manajemen Data Dosen (Panel Admin)";
    });

    Route::get('/jadwal', function () {
        return "Halaman Pengaturan Jadwal Kuliah (Panel Admin)";
    });
});

Route::fallback(function () {
    return "<h2 style='color:red; text-align:center; margin-top:50px;'>
    Maaf, halaman yang Anda cari tidak ditemukan (404). <br>
    <a href='/'>Kembali ke Halaman Utama</a>
    </h2>";
});

Route::prefix('perpustakaan')->group(function () {
Route::get('/', function () {
return view('perpus_beranda', [
'nama_perpus' => 'Perpustakaan Digital Universitas',
'alamat'      => 'Gedung Rektorat Lantai 2'
]);
});

Route::get('/koleksi', function () {
return view('perpus_koleksi');
});

Route::get('/buku/{judul)', function ($judul) {

$judul_rapi = str_replace('-', ' ', $judul);

return "<h2>Detail Informasi Buku</h2>
<p>Judul Buku yang Anda pilih: <b>" . $judul_rapi . "</b></p>
<p>Status Ketersediaan: <span style='color:green;'>Tersedia di Rak A2</span></p>
<a href=". url('/perpustakaan/koleksi'). "'>&laquo; Kembali ke Koleksi Buku</a>";
});
});

