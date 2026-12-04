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
                        <td>{{ $claim->user->name }}</td>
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
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
