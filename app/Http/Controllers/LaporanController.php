<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\MataKuliah;

class LaporanController extends Controller
{
    // 1. Data transaksi
    private function ambilDataTransaksi($kategori = 'Semua')
    {
        $semua_data = [
            [
                'kode' => 'TRX-001',
                'tanggal' => '2026-11-01',
                'keterangan' => 'Iuran Kas Anggota Bulan November',
                'kategori' => 'Pemasukan',
                'nominal' => 1500000
            ],
            [
                'kode' => 'TRX-002',
                'tanggal' => '2026-11-05',
                'keterangan' => 'Pembelian Spanduk & ATK Workshop Laravel',
                'kategori' => 'Pengeluaran',
                'nominal' => 450000
            ],
            [
                'kode' => 'TRX-003',
                'tanggal' => '2026-11-10',
                'keterangan' => 'Dana Sponsorship Seminar Nasional IT',
                'kategori' => 'Pemasukan',
                'nominal' => 3000000
            ],
            [
                'kode' => 'TRX-004',
                'tanggal' => '2026-11-14',
                'keterangan' => 'Konsumsi Pemateri dan Panitia Workshop',
                'kategori' => 'Pengeluaran',
                'nominal' => 850000
            ],
            [
                'kode' => 'TRX-005',
                'tanggal' => '2026-11-18',
                'keterangan' => 'Sewa Peralatan Sound System & Dokumentasi',
                'kategori' => 'Pengeluaran',
                'nominal' => 600000
            ]
        ];

        if ($kategori !== 'Semua') {
            return array_values(array_filter(
                $semua_data,
                function ($item) use ($kategori) {
                    return $item['kategori'] === $kategori;
                }
            ));
        }

        return $semua_data;
    }

    // 2. Menghitung total pemasukan dan pengeluaran
    private function hitungRekap($transaksi)
    {
        $total_masuk = 0;
        $total_keluar = 0;

        foreach ($transaksi as $item) {
            if ($item['kategori'] === 'Pemasukan') {
                $total_masuk += $item['nominal'];
            } else {
                $total_keluar += $item['nominal'];
            }
        }

        return [
            'total_masuk' => $total_masuk,
            'total_keluar' => $total_keluar,
            'saldo_akhir' => $total_masuk - $total_keluar
        ];
    }

    // 3. Halaman utama laporan
    public function index(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');

        $transaksi = $this->ambilDataTransaksi($kategori);
        $rekap = $this->hitungRekap($transaksi);

        return view('laporan_index', [
            'transaksi' => $transaksi,
            'kategori_aktif' => $kategori,
            'rekap' => $rekap
        ]);
    }

    // 4. Export PDF
    public function exportPdf(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');
        $mode = $request->query('mode', 'download');

        $transaksi = $this->ambilDataTransaksi($kategori);
        $rekap = $this->hitungRekap($transaksi);

        $pdf = Pdf::loadView('laporan_pdf', [
            'transaksi' => $transaksi,
            'kategori_aktif' => $kategori,
            'rekap' => $rekap,
            'tanggal_cetak' => date('d-m-Y')
        ])->setPaper('a4', 'portrait');

        $nama_file = 'Laporan-Kas-' . $kategori . '-' . date('Ymd') . '.pdf';

        if ($mode === 'stream') {
            return $pdf->stream($nama_file);
        }

        return $pdf->download($nama_file);
    }

    // 5. Export Excel / CSV
    public function exportExcel(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');

        $transaksi = $this->ambilDataTransaksi($kategori);
        $rekap = $this->hitungRekap($transaksi);

        $nama_file = 'Laporan-Kas-' . $kategori . '-' . date('Ymd') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$nama_file\"",
        ];

        return response()->streamDownload(function () use ($transaksi, $rekap) {

            $handle = fopen('php://output', 'w');

            // UTF-8 BOM
            fwrite($handle, "\xEF\xBB\xBF");

            // Header tabel
            fputcsv($handle, [
                'No',
                'Kode Transaksi',
                'Tanggal',
                'Keterangan',
                'Kategori',
                'Nominal (Rp)'
            ], ';');

            // Isi data
            $no = 1;

            foreach ($transaksi as $row) {
                fputcsv($handle, [
                    $no++,
                    $row['kode'],
                    $row['tanggal'],
                    $row['keterangan'],
                    $row['kategori'],
                    $row['nominal']
                ], ';');
            }

            // Rekapitulasi
            fputcsv($handle, [], ';');

            fputcsv($handle, [
                '', '', '', 'TOTAL PEMASUKAN', '',
                $rekap['total_masuk']
            ], ';');

            fputcsv($handle, [
                '', '', '', 'TOTAL PENGELUARAN', '',
                $rekap['total_keluar']
            ], ';');

            fputcsv($handle, [
                '', '', '', 'SALDO AKHIR', '',
                $rekap['saldo_akhir']
            ], ';');

            fclose($handle);

        }, $nama_file, $headers);
    }

    // ==========================================
    // 6. LAPORAN DATA MATA KULIAH
    // ==========================================

    // Mengambil data mata kuliah berdasarkan kategori
    private function ambilDataMatkul($kategori = 'Semua')
    {
        $semua_data = MataKuliah::semuaData();

        if ($kategori !== 'Semua') {
            return array_values(array_filter(
                $semua_data,
                function ($item) use ($kategori) {
                    return $item['kategori'] === $kategori;
                }
            ));
        }

        return $semua_data;
    }

    // Menghitung rekapitulasi mata kuliah
    private function hitungRekapMatkul($data)
    {
        $total_sks = 0;

        foreach ($data as $item) {
            $total_sks += $item['sks'];
        }

        return [
            'jumlah_matkul' => count($data),
            'total_sks' => $total_sks
        ];
    }

    // Halaman laporan mata kuliah
    public function indexMatkul(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');

        $data = $this->ambilDataMatkul($kategori);
        $rekap = $this->hitungRekapMatkul($data);

        return view('laporan_matkul_index', [
            'data_matkul' => $data,
            'kategori_aktif' => $kategori,
            'rekap' => $rekap
        ]);
    }

    // Export PDF mata kuliah
    public function exportPdfMatkul(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');

        $data = $this->ambilDataMatkul($kategori);
        $rekap = $this->hitungRekapMatkul($data);

        $pdf = Pdf::loadView('laporan_matkul_pdf', [
    'data_matkul' => $data,
    'kategori_aktif' => $kategori,
    'rekap' => $rekap,
    'tanggal_cetak' => date('d-m-Y')
])->setPaper('a4', 'landscape');

        return $pdf->download('Laporan-Mata-Kuliah.pdf');
    }

    // Export CSV mata kuliah
    public function exportExcelMatkul(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');

        $data = $this->ambilDataMatkul($kategori);
        $rekap = $this->hitungRekapMatkul($data);

        $nama_file = 'Laporan-Mata-Kuliah-' . date('Ymd') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$nama_file\"",
        ];

        return response()->streamDownload(function () use ($data, $rekap) {

            $handle = fopen('php://output', 'w');

            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'No',
                'Kode',
                'Nama Mata Kuliah',
                'SKS',
                'Semester',
                'Kategori',
                'Dosen'
            ], ';');

            foreach ($data as $no => $item) {
                fputcsv($handle, [
                    $no + 1,
                    $item['kode'],
                    $item['nama'],
                    $item['sks'],
                    $item['semester'],
                    $item['kategori'],
                    $item['dosen']
                ], ';');
            }

            fputcsv($handle, [], ';');

            fputcsv($handle, [
                '', '', 'JUMLAH MATA KULIAH',
                $rekap['jumlah_matkul']
            ], ';');

            fputcsv($handle, [
                '', '', 'TOTAL SKS',
                $rekap['total_sks']
            ], ';');

            fclose($handle);

        }, $nama_file, $headers);
    }
}
