@extends('layouts.app')

@section('title', 'Beranda - Temuin')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold">Beranda Laporan Barang Hilang & Ditemukan</h2>
    <p class="text-muted">Cari barang yang hilang atau cek barang yang sudah ditemukan di sekitar kampus.</p>
</div>

{{-- Form Pencarian & Filter (Method GET) --}}
<form action="{{ route('home') }}" method="GET" class="card card-body shadow-sm mb-4">
    <div class="row g-3 align-items-end">
        {{-- Input Search (q) --}}
        <div class="col-md-4">
            <label for="q" class="form-label small fw-semibold">Cari Barang / Lokasi</label>
            <input type="text" name="q" id="q" value="{{ request('q') }}"
                class="form-control" placeholder="Contoh: Dompet, Kantin...">
        </div>

        {{-- Dropdown Kategori --}}
        <div class="col-md-3">
            <label for="category_id" class="form-label small fw-semibold">Kategori</label>
            <select name="category_id" id="category_id" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Dropdown Jenis Laporan --}}
        <div class="col-md-3">
            <label for="type" class="form-label small fw-semibold">Jenis Laporan</label>
            <select name="type" id="type" class="form-select">
                <option value="">Semua Jenis</option>
                <option value="lost" {{ request('type') == 'lost' ? 'selected' : '' }}>Hilang</option>
                <option value="found" {{ request('type') == 'found' ? 'selected' : '' }}>Ditemukan</option>
            </select>
        </div>

        {{-- Tombol Cari & Reset --}}
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary w-100">Cari</button>
            @if(request()->hasAny(['q', 'category_id', 'type']))
                <a href="{{ route('home') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </div>
</form>

{{-- Daftar Kartu Laporan --}}
@if($reports->count() > 0)
    <div class="row g-4">
        @foreach($reports as $report)
            <div class="col-12 col-md-6 col-lg-4">
                @include('partials.report-card', ['report' => $report])
            </div>
        @endforeach
    </div>

    {{-- Pagination Bootstrap 5 --}}
    <div class="mt-4 d-flex justify-content-center">
        {{ $reports->links('pagination::bootstrap-5') }}
    </div>
@else
    <div class="alert alert-light border text-center py-5">
        <p class="mb-0 text-muted">Tidak ada laporan aktif yang sesuai dengan pencarianmu.</p>
    </div>
@endif
@endsection