<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Claim;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_routes_keep_main_home_and_register_dashboard(): void
    {
        $this->assertTrue(Route::has('home'));
        $this->assertTrue(Route::has('dashboard'));
        $this->assertTrue(Route::has('dashboard.reports.complete'));
        $this->assertTrue(Route::has('reports.show'));
        $this->assertTrue(Route::has('claims.store'));
    }

    public function test_guest_is_redirected_to_login_when_visiting_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_dashboard_page_renders_bootstrap_5_grid_without_sbadmin2_or_charts(): void
    {
        $user = User::create([
            'name' => 'Sari',
            'email' => 'sari@mahasiswa.upnvj.ac.id',
            'password' => 'password',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('bootstrap@5.3.3', false);
        $response->assertSee('Dashboard');
        $response->assertSee('Riwayat Laporan');
        $response->assertSee('Notifikasi Klaim Masuk');
        $response->assertSee('Belum ada riwayat laporan.');
        $response->assertSee('Belum ada klaim masuk saat ini.');
        $response->assertSee('row g-3', false);
        $response->assertSee('row g-4', false);
        $response->assertDontSee('sbadmin', false);
        $response->assertDontSee('<canvas', false);
        $response->assertDontSee('Chart.min.js', false);
    }

    public function test_dashboard_displays_user_statistics_reports_and_incoming_claims(): void
    {
        $owner = User::create([
            'name' => 'Sari',
            'email' => 'sari@mahasiswa.upnvj.ac.id',
            'password' => 'password',
        ]);

        $claimer = User::create([
            'name' => 'Budi',
            'email' => 'budi@mahasiswa.upnvj.ac.id',
            'password' => 'password',
        ]);

        $category = Category::create(['name' => 'Dompet/Tas']);

        $activeReport = Report::create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'type' => Report::TYPE_FOUND,
            'title' => 'Dompet hitam ditemukan',
            'description' => 'Dompet kulit hitam di selasar',
            'location' => 'Selasar Gedung A',
            'date' => now()->toDateString(),
            'status' => Report::STATUS_ACTIVE,
        ]);

        Report::create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'type' => Report::TYPE_LOST,
            'title' => 'KTM hilang di kantin',
            'description' => 'KTM atas nama Sari',
            'location' => 'Kantin',
            'date' => now()->toDateString(),
            'status' => Report::STATUS_COMPLETED,
        ]);

        Report::create([
            'user_id' => $claimer->id,
            'category_id' => $category->id,
            'type' => Report::TYPE_LOST,
            'title' => 'Laporan milik orang lain',
            'description' => 'Tidak boleh muncul di dashboard Sari',
            'location' => 'Lab Komputer',
            'date' => now()->toDateString(),
            'status' => Report::STATUS_ACTIVE,
        ]);

        Claim::create([
            'report_id' => $activeReport->id,
            'user_id' => $claimer->id,
            'evidence' => 'Di dalamnya ada KTP dan kartu ATM BCA atas nama Budi.',
            'status' => Claim::STATUS_PENDING,
        ]);

        Claim::create([
            'report_id' => $activeReport->id,
            'user_id' => $claimer->id,
            'evidence' => 'Klaim lama yang sudah ditolak.',
            'status' => Claim::STATUS_REJECTED,
        ]);

        $response = $this->actingAs($owner)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertViewHas('totalReports', 2);
        $response->assertViewHas('activeReports', 1);
        $response->assertViewHas('completedReports', 1);
        $response->assertViewHas('incomingClaimsCount', 1);
        $response->assertSee('Dompet hitam ditemukan');
        $response->assertSee('KTM hilang di kantin');
        $response->assertDontSee('Laporan milik orang lain');
        $response->assertSee('Budi');
        $response->assertSee('Tandai Selesai');
        $response->assertSee('Tinjau Klaim');
    }

    public function test_owner_can_mark_active_report_as_completed_from_dashboard(): void
    {
        $owner = User::create([
            'name' => 'Sari',
            'email' => 'sari@mahasiswa.upnvj.ac.id',
            'password' => 'password',
        ]);

        $claimer = User::create([
            'name' => 'Budi',
            'email' => 'budi@mahasiswa.upnvj.ac.id',
            'password' => 'password',
        ]);

        $category = Category::create(['name' => 'Kunci']);

        $report = Report::create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'type' => Report::TYPE_FOUND,
            'title' => 'Kunci motor ditemukan',
            'description' => 'Gantungan biru',
            'location' => 'Parkiran',
            'date' => now()->toDateString(),
            'status' => Report::STATUS_ACTIVE,
        ]);

        $pendingClaim = Claim::create([
            'report_id' => $report->id,
            'user_id' => $claimer->id,
            'evidence' => 'Kunci Honda Beat dengan gantungan biru.',
            'status' => Claim::STATUS_PENDING,
        ]);

        $response = $this->actingAs($owner)
            ->from('/dashboard')
            ->patch(route('dashboard.reports.complete', $report));

        $response->assertRedirect('/dashboard');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('reports', [
            'id' => $report->id,
            'status' => Report::STATUS_COMPLETED,
        ]);

        $this->assertDatabaseHas('claims', [
            'id' => $pendingClaim->id,
            'status' => Claim::STATUS_REJECTED,
        ]);
    }

    public function test_non_owner_cannot_mark_another_users_report_as_completed(): void
    {
        $owner = User::create([
            'name' => 'Sari',
            'email' => 'sari@mahasiswa.upnvj.ac.id',
            'password' => 'password',
        ]);

        $otherUser = User::create([
            'name' => 'Andi',
            'email' => 'andi@mahasiswa.upnvj.ac.id',
            'password' => 'password',
        ]);

        $category = Category::create(['name' => 'Elektronik']);

        $report = Report::create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'type' => Report::TYPE_LOST,
            'title' => 'Charger laptop hilang',
            'description' => 'Charger USB-C warna hitam',
            'location' => 'Perpustakaan',
            'date' => now()->toDateString(),
            'status' => Report::STATUS_ACTIVE,
        ]);

        $this->actingAs($otherUser)
            ->patch(route('dashboard.reports.complete', $report))
            ->assertForbidden();

        $this->assertDatabaseHas('reports', [
            'id' => $report->id,
            'status' => Report::STATUS_ACTIVE,
        ]);
    }

    public function test_completed_report_cannot_be_marked_completed_again(): void
    {
        $owner = User::create([
            'name' => 'Sari',
            'email' => 'sari@mahasiswa.upnvj.ac.id',
            'password' => 'password',
        ]);

        $category = Category::create(['name' => 'Pakaian']);

        $report = Report::create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'type' => Report::TYPE_FOUND,
            'title' => 'Jaket almamater ditemukan',
            'description' => 'Ukuran L di masjid',
            'location' => 'Masjid Kampus',
            'date' => now()->toDateString(),
            'status' => Report::STATUS_COMPLETED,
        ]);

        $this->actingAs($owner)
            ->from('/dashboard')
            ->patch(route('dashboard.reports.complete', $report))
            ->assertRedirect('/dashboard')
            ->assertSessionHas('error');
    }
}
