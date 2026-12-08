@extends('layouts.app')

@section('title', 'Klaim Saya')

@section('content')
<h3 class="mb-3">Daftar Klaim Saya</h3>

@if ($claims->isEmpty())
    <p>Anda belum pernah mengajukan klaim.</p>
@else
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Pemilik Laporan</th>
                    <th>Bukti yang Diajukan</th>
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
                            {{ $claim->report->user->name }}
                            @if ($claim->status === 'approved')
                                <div class="small text-muted">
                                    HP: {{ $claim->report->user->phone ?? 'belum diisi' }}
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
                            @if ($claim->isPending())
                                <form action="{{ route('claims.destroy', $claim->report) }}" method="POST"
                                      onsubmit="return confirm('Batalkan klaim ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Batalkan</button>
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