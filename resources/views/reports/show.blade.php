@extends('layouts.app')

@section('title', 'Detail Barang')

@section('content')
<div class="mb-3">
    <a href="{{ url('/') }}" class="btn btn-secondary btn-sm">Kembali</a>
</div>

<div class="card mb-4">
    <div class="card-body">
        @if ($report->image_url)
            <div class="mb-3">
                <img src="{{ $report->image_url }}" alt="{{ $report->title }}" class="img-fluid rounded d-block" style="max-height: 350px;">
		<a href="{{ route('reports.download', $report) }}" class="btn btn-outline-secondary btn-sm mt-2">
                    <i class="bi bi-download me-1"></i>Unduh Gambar
                </a>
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

@auth
    @if ($report->user_id !== auth()->id() && $report->status === 'active')
        <div class="card">
            <div class="card-header">Ajukan Klaim</div>
            <div class="card-body">
                @if ($alreadyClaimed)
                    <p class="mb-2">Anda sudah mengajukan klaim untuk barang ini.</p>
                    @if ($userClaim && $userClaim->isPending())
                        <form action="{{ route('claims.destroy', $report) }}" method="POST"
                              onsubmit="return confirm('Batalkan pengajuan klaim ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">Batalkan Klaim</button>
                        </form>
                    @endif
                @else
                    <form action="{{ route('claims.store', $report) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Bukti / Ciri-ciri Barang</label>
                            <textarea name="evidence" rows="3" class="form-control">{{ old('evidence') }}</textarea>
                            @error('evidence')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">Kirim Klaim</button>
                    </form>
                @endif
            </div>
        </div>
    @endif
@endauth
@endsection
