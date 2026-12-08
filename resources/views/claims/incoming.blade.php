@extends('layouts.app')

@section('title', 'Klaim Masuk')

@section('content')
<h3 class="mb-3">Klaim Masuk ke Laporan Saya</h3>

@if ($claims->isEmpty())
    <p>Belum ada klaim yang masuk.</p>
@else
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Pengklaim</th>
                    <th>Bukti / Ciri-ciri</th>
                    <th>Status</th>
                    <th>Waktu</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($claims as $claim)
                    <tr>
                        <td>
                            <a href="{{ route('reports.show', $claim->report) }}">
                                {{ $claim->report->title }}
                            </a>
                        </td>
                        <td>
                            {{ $claim->user->name }}
                            @if ($claim->status === 'approved')
                                <div class="small text-muted">
                                    HP: {{ $claim->user->phone ?? 'belum diisi' }}
                                </div>
                            @endif
                        </td>
                        <td>{{ $claim->evidence }}</td>
                        <td>
                            @if ($claim->status === 'pending')
                                <span class="badge bg-warning text-dark">Menunggu</span>
                            @elseif ($claim->status === 'approved')
                                <span class="badge bg-success">Disetujui</span>
                            @else
                                <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </td>
                        <td>{{ $claim->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            @if ($claim->status === 'pending')
                                <form action="{{ route('claims.approve', $claim) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-success btn-sm">Setujui</button>
                                </form>
                                <form action="{{ route('claims.reject', $claim) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
                                </form>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection