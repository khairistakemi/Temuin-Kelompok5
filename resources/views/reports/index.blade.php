@extends('layouts.app')

@section('title', 'Laporan Saya - Temuin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Laporan Saya</h3>
    <a href="{{ route('reports.create') }}" class="btn btn-primary">+ Buat Laporan Baru</a>
</div>

@if ($reports->isEmpty())
    <div class="alert alert-info">
        Kamu belum memiliki laporan barang. Klik <strong>Buat Laporan Baru</strong> untuk menambahkan.
    </div>
@else
    <div class="row g-4">
        @foreach ($reports as $report)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm">
                    @if ($report->image)
                        <img src="{{ asset('storage/' . $report->image) }}" class="card-img-top" alt="{{ $report->title }}" style="height: 200px; object-fit: cover;">
                    @else
                        <div class="bg-light text-muted d-flex align-items-center justify-content-center" style="height: 200px;">
                            Tidak ada foto
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge {{ $report->type === 'lost' ? 'bg-danger' : 'bg-success' }}">
                                {{ $report->type === 'lost' ? 'Hilang' : 'Ditemukan' }}
                            </span>
                            <small class="text-muted">{{ $report->category->name ?? 'Tanpa Kategori' }}</small>
                        </div>

                        <h5 class="card-title">{{ $report->title }}</h5>
                        <p class="card-text text-muted small mb-2">
                            <strong>Lokasi:</strong> {{ $report->location }}<br>
                            <strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($report->date)->format('d M Y') }}
                        </p>
                        <p class="card-text flex-grow-1">{{ Str::limit($report->description, 90) }}</p>

                        <div class="d-flex gap-2 mt-3 pt-2 border-top">
                            <a href="{{ route('reports.edit', $report) }}" class="btn btn-sm btn-warning flex-fill">Edit</a>

                            <form action="{{ route('reports.destroy', $report) }}" method="POST" class="flex-fill"
                                  onsubmit="return confirm('Yakin ingin menghapus laporan ini? File gambar juga akan terhapus permanen.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger w-100">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection