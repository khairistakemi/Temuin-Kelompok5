@extends('layouts.app')

@section('title', 'Detail Barang')

@section('content')
<div class="mb-3">
    <a href="{{ url('/') }}" class="btn btn-secondary btn-sm">Kembali</a>
</div>

<div class="card">
    <div class="card-body">
        @if ($report->image_url)
            <div class="mb-3">
                <img src="{{ $report->image_url }}" alt="{{ $report->title }}" class="img-fluid rounded" style="max-height: 350px;">
            </div>
        @endif

        <span class="badge {{ $report->type === 'lost' ? 'bg-danger' : 'bg-primary' }}">
            {{ $report->type === 'lost' ? 'Hilang' : 'Ditemukan' }}
        </span>
        <span class="badge {{ $report->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
            {{ $report->status === 'active' ? 'Aktif' : 'Selesai' }}
        </span>

        <h3 class="mt-2">{{ $report->title }}</h3>
        <p>{{ $report->description }}</p>

        <p class="mb-1"><strong>Kategori:</strong> {{ $report->category?->name ?? '-' }}</p>
        <p class="mb-1"><strong>Lokasi:</strong> {{ $report->location }}</p>
        <p class="mb-1"><strong>Tanggal:</strong> {{ $report->date->format('d/m/Y') }}</p>
        <p class="mb-0"><strong>Pemilik Laporan:</strong> {{ $report->user->name }}</p>
    </div>
</div>
@endsection
