<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProyekMandiriTest extends TestCase
{
    // 1. Uji Skenario Normal (Positive Test)
    public function test_halaman_utama_proyek_dapat_diakses(): void
    {
        $response = $this->get('/uji-nilai');
        $response->assertStatus(200);
        $response->assertSee('Panel Simulasi Error Handling & Debugging');
        $response->assertSee('Rizky Pratama');
    }

    // 2. Uji Skenario Penanganan Error (Exception Test)
    public function test_error_handling_saat_total_sks_bernilai_nol(): void
    {
        $response = $this->get('/uji-nilai/hitung/2410114003');
        $response->assertStatus(200);
        $response->assertSee('Total SKS bernilai 0');
    }

    // 3. Uji Skenario Data Tidak Ditemukan (Negative Test)
    public function test_parameter_url_tidak_terdaftar_menampilkan_error_404(): void
    {
        $response = $this->get('/uji-nilai/hitung/99999999');
        $response->assertStatus(404);
    }
}