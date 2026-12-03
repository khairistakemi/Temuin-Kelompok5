<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    public function test_routes_keep_main_home_and_register_dashboard(): void
    {
        $this->assertTrue(Route::has('home'));
        $this->assertTrue(Route::has('dashboard'));
        $this->assertTrue(Route::has('reports.show'));
        $this->assertTrue(Route::has('claims.store'));
    }

    public function test_dashboard_page_renders_bootstrap_5_grid_without_sbadmin2_or_charts(): void
    {
        $response = $this->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('bootstrap@5.3.3', false);
        $response->assertSee('Dashboard');
        $response->assertSee('Riwayat Laporan');
        $response->assertSee('Notifikasi Klaim Masuk');
        $response->assertSee('Belum ada riwayat laporan.');
        $response->assertSee('row g-3', false);
        $response->assertSee('row g-4', false);
        $response->assertDontSee('sbadmin', false);
        $response->assertDontSee('<canvas', false);
        $response->assertDontSee('Chart.min.js', false);
    }
}
