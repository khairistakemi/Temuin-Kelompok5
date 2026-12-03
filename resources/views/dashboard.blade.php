@extends('layouts.app')

@section('title', 'Dashboard - Temuin')

@section('content')
<div class="mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
        <h2 class="fw-bold mb-1">Dashboard</h2>
        <p class="text-muted mb-0">Ringkasan laporan barang hilang, ditemukan, dan klaim masuk.</p>
    </div>
    <a href="{{ url('/') }}" class="btn btn-secondary btn-sm">Kembali</a>
</div>

{{-- Ringkasan Statistik --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <p class="text-muted small fw-semibold mb-1">Total Laporan</p>
                <h3 class="fw-bold mb-1">0</h3>
                <p class="text-muted small mb-0">Semua laporan Anda</p>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <p class="text-muted small fw-semibold mb-1">Laporan Aktif</p>
                <h3 class="fw-bold mb-1">0</h3>
                <span class="badge bg-success">Aktif</span>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <p class="text-muted small fw-semibold mb-1">Laporan Selesai</p>
                <h3 class="fw-bold mb-1">0</h3>
                <span class="badge bg-secondary">Selesai</span>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <p class="text-muted small fw-semibold mb-1">Klaim Masuk</p>
                <h3 class="fw-bold mb-1">0</h3>
                <span class="badge bg-primary">Menunggu</span>
            </div>
        </div>
    </div>
</div>

{{-- Konten Utama Dashboard --}}
<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="card h-100 shadow-sm">
            <div class="card-header fw-semibold">Riwayat Laporan</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Barang</th>
                                <th>Jenis</th>
                                <th>Lokasi</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4 border-0">
                                    Belum ada riwayat laporan.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card h-100 shadow-sm">
            <div class="card-header fw-semibold">Notifikasi Klaim Masuk</div>
            <div class="card-body">
                <div class="alert alert-light border text-center py-4 mb-0">
                    <p class="mb-0 text-muted">Belum ada klaim masuk saat ini.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
