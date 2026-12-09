@extends('layouts.app')

@section('title', 'Dashboard - Temuin')

@section('content')
<div class="pb-3 mb-4 border-bottom border-dark-subtle d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
        <h2 class="fw-bold mb-1">Dashboard</h2>
        <p class="text-muted mb-0">Ringkasan laporan barang hilang, ditemukan, dan klaim masuk.</p>
    </div>
    <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
</div>

{{-- Ringkasan Statistik --}}
<div class="row g-3 mb-3">
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card card-modern border border-dark-subtle shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted small fw-semibold pb-2 mb-2 border-bottom border-secondary-subtle">Total Laporan</p>
                <h3 class="fw-bold mb-1">{{ $totalReports }}</h3>
                <p class="text-muted small mb-0">
                    Hilang: {{ $lostReports }} &middot; Ditemukan: {{ $foundReports }}
                </p>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card card-modern border border-dark-subtle shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted small fw-semibold pb-2 mb-2 border-bottom border-secondary-subtle">Laporan Aktif</p>
                <h3 class="fw-bold mb-1">{{ $activeReports }}</h3>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card card-modern border border-dark-subtle shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted small fw-semibold pb-2 mb-2 border-bottom border-secondary-subtle">Laporan Selesai</p>
                <h3 class="fw-bold mb-1">{{ $completedReports }}</h3>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card card-modern border border-dark-subtle shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted small fw-semibold pb-2 mb-2 border-bottom border-secondary-subtle">Klaim Masuk</p>
                <h3 class="fw-bold mb-1">{{ $incomingClaimsCount }}</h3>
                <p class="text-muted small mb-0">Menunggu ditinjau</p>
            </div>
        </div>
    </div>
</div>

{{-- Ringkasan Estimasi Nilai Barang (Avg, Min, Max) --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="card card-modern border border-dark-subtle shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted small fw-semibold pb-2 mb-2 border-bottom border-secondary-subtle">Rata-rata Estimasi Nilai</p>
                <h4 class="fw-bold mb-1">Rp {{ number_format($avgEstimatedValue, 0, ',', '.') }}</h4>
                <p class="text-muted small mb-0">Rata-rata nilai barang (avg)</p>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="card card-modern border border-dark-subtle shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted small fw-semibold pb-2 mb-2 border-bottom border-secondary-subtle">Estimasi Nilai Terendah</p>
                <h4 class="fw-bold mb-1">Rp {{ number_format($minEstimatedValue, 0, ',', '.') }}</h4>
                <p class="text-muted small mb-0">Nilai paling rendah (min)</p>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="card card-modern border border-dark-subtle shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted small fw-semibold pb-2 mb-2 border-bottom border-secondary-subtle">Estimasi Nilai Tertinggi</p>
                <h4 class="fw-bold mb-1">Rp {{ number_format($maxEstimatedValue, 0, ',', '.') }}</h4>
                <p class="text-muted small mb-0">Nilai paling tinggi (max)</p>
            </div>
        </div>
    </div>
</div>

<hr class="my-4 border-dark-subtle">

{{-- Konten Utama Dashboard --}}
<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="card card-modern border border-dark-subtle shadow-sm h-100">
            <div class="card-header bg-white border-bottom border-secondary-subtle py-3 fw-semibold">Riwayat Laporan</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Barang</th>
                                <th>Jenis</th>
                                <th>Lokasi</th>
                                <th>Status</th>
                                <th class="text-end pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="table-group-divider">
                            @forelse ($reports as $report)
                                <tr>
                                    <td class="ps-3">
                                        <a href="{{ route('reports.show', $report) }}" class="fw-semibold text-dark text-decoration-none">
                                            {{ $report->title }}
                                        </a>
                                        <div class="text-muted small">{{ $report->category->name ?? 'Umum' }}</div>
                                    </td>
                                    <td>
                                        <span class="small fw-semibold {{ $report->type === 'lost' ? 'text-danger' : 'text-success' }}">
                                            {{ $report->type === 'lost' ? 'Hilang' : 'Ditemukan' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div>{{ $report->location }}</div>
                                        <div class="text-muted small">{{ $report->date->format('d/m/Y') }}</div>
                                    </td>
                                    <td>
                                        @if ($report->status === 'active')
                                            <span class="small fw-semibold text-success">Aktif</span>
                                        @else
                                            <span class="small text-muted">Selesai</span>
                                        @endif
                                    </td>
                                    <td class="text-end text-nowrap pe-3">
                                        @if ($report->status === 'active')
                                            <form action="{{ route('dashboard.reports.complete', $report) }}" method="POST" class="d-inline"
                                                  onsubmit="return confirm('Tandai laporan ini sebagai selesai?');">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-outline-success">Tandai Selesai</button>
                                            </form>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4 border-0">
                                        Belum ada riwayat laporan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card card-modern border border-dark-subtle shadow-sm h-100">
            <div class="card-header bg-white border-bottom border-secondary-subtle py-3 d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Notifikasi Klaim Masuk</span>
                @if ($incomingClaims->isNotEmpty() && \Illuminate\Support\Facades\Route::has('claims.incoming'))
                    <a href="{{ route('claims.incoming') }}" class="small text-decoration-none">Lihat semua</a>
                @endif
            </div>
            <div class="card-body p-0">
                @if ($incomingClaims->isEmpty())
                    <p class="text-muted text-center py-4 mb-0">Belum ada klaim masuk saat ini.</p>
                @else
                    <div class="list-group list-group-flush">
                        @foreach ($incomingClaims as $claim)
                            <div class="list-group-item px-3 py-3">
                                <div class="d-flex justify-content-between align-items-baseline gap-2 mb-1">
                                    <strong class="small">{{ $claim->user->name }}</strong>
                                    <small class="text-muted">{{ $claim->created_at->diffForHumans() }}</small>
                                </div>
                                <p class="small mb-1">
                                    Mengklaim
                                    <a href="{{ route('reports.show', $claim->report) }}" class="fw-semibold text-dark text-decoration-none">
                                        {{ $claim->report->title }}
                                    </a>
                                </p>
                                <p class="text-muted small mb-2">
                                    {{ \Illuminate\Support\Str::limit($claim->evidence, 70) }}
                                </p>
                                @if (\Illuminate\Support\Facades\Route::has('claims.incoming'))
                                    <a href="{{ route('claims.incoming') }}" class="small fw-semibold text-decoration-none">
                                        Tinjau Klaim &rarr;
                                    </a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
