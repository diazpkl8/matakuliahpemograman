<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laboratorium;

class LaboratoriumController extends Controller
{
    // Halaman utama direktori laboratorium
    public function index()
    {
        // Mengambil seluruh data laboratorium
        $lab = Laboratorium::ambilSemuaLab();

        // Menghitung total seluruh unit PC
        $total_pc = 0;

        foreach ($lab as $item) {
            $total_pc += $item['kapasitas_pc'];
        }

        // Mengirim data ke View
        return view('lab_index', [
            'judul_halaman' => 'Direktori Laboratorium Komputer',
            'data_lab' => $lab,
            'total_pc' => $total_pc,
            'filter_status' => 'Semua Laboratorium'
        ]);
    }

    // Halaman detail laboratorium
    public function detail($kode)
    {
        // Mencari data berdasarkan kode laboratorium
        $lab_pilihan = Laboratorium::cariKodeLab($kode);

        // Jika data tidak ditemukan
        if (!$lab_pilihan) {
            abort(404, 'Data Laboratorium tidak ditemukan.');
        }

        // Mengirim data ke View detail
        return view('lab_detail', [
            'lab' => $lab_pilihan
        ]);
    }

    // Filter laboratorium berdasarkan status
    public function statusLab($status = 'Tersedia')
    {
        // Mengambil data berdasarkan status
        $lab = Laboratorium::filterBerdasarkanStatus($status);

        // Menghitung total PC dari hasil filter
        $total_pc = 0;

        foreach ($lab as $item) {
            $total_pc += $item['kapasitas_pc'];
        }

        // Mengirim hasil filter ke View
        return view('lab_index', [
            'judul_halaman' => 'Direktori Laboratorium Komputer',
            'data_lab' => $lab,
            'total_pc' => $total_pc,
            'filter_status' => $status
        ]);
    }
}
