<?php

namespace App\Models;

class Laboratorium
{
    // Data sumber laboratorium
    private static $daftar_lab = [
        [
            'kode_lab' => 'LAB001',
            'nama_lab' => 'Lab Pemrograman Dasar',
            'penanggung_jawab' => 'Budi Santoso, S.Kom.',
            'kapasitas_pc' => 30,
            'status' => 'Tersedia',
            'fasilitas' => '30 Unit Komputer, Proyektor, AC, dan Jaringan Internet.'
        ],
        [
            'kode_lab' => 'LAB002',
            'nama_lab' => 'Lab Jaringan Komputer',
            'penanggung_jawab' => 'Andi Wijaya, S.Kom.',
            'kapasitas_pc' => 25,
            'status' => 'Tersedia',
            'fasilitas' => '25 Unit Komputer, Router, Switch, Kabel LAN, dan Proyektor.'
        ],
        [
            'kode_lab' => 'LAB003',
            'nama_lab' => 'Lab Multimedia',
            'penanggung_jawab' => 'Siti Rahmawati, S.Kom.',
            'kapasitas_pc' => 20,
            'status' => 'Sedang Maintenance',
            'fasilitas' => '20 Unit Komputer, Headset, Kamera, dan Perangkat Multimedia.'
        ],
        [
            'kode_lab' => 'LAB004',
            'nama_lab' => 'Lab Sistem Informasi',
            'penanggung_jawab' => 'Dedi Kurniawan, S.Kom.',
            'kapasitas_pc' => 35,
            'status' => 'Tersedia',
            'fasilitas' => '35 Unit Komputer, Proyektor, AC, dan Jaringan Internet.'
        ],
        [
            'kode_lab' => 'LAB005',
            'nama_lab' => 'Lab Komputer Akuntansi',
            'penanggung_jawab' => 'Rina Marlina, S.E.',
            'kapasitas_pc' => 15,
            'status' => 'Sedang Maintenance',
            'fasilitas' => '15 Unit Komputer, Printer, Scanner, dan Aplikasi Akuntansi.'
        ]
    ];

    // Method 1: Mengambil seluruh data laboratorium
    public static function ambilSemuaLab()
    {
        return self::$daftar_lab;
    }

    // Method 2: Mencari laboratorium berdasarkan kode
    public static function cariKodeLab($kode)
    {
        foreach (self::$daftar_lab as $lab) {
            if (strtoupper($lab['kode_lab']) === strtoupper($kode)) {
                return $lab;
            }
        }

        return null;
    }

    // Method 3: Memfilter laboratorium berdasarkan status
    public static function filterBerdasarkanStatus($status)
    {
        $hasil = [];

        foreach (self::$daftar_lab as $lab) {
            if (strtolower($lab['status']) === strtolower($status)) {
                $hasil[] = $lab;
            }
        }

        return $hasil;
    }
}
