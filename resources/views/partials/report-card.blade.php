<div class="card h-100 shadow-sm">
    @if($report->image)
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
            <span class="badge bg-secondary">
                {{ $report->category->name ?? 'Umum' }}
            </span>
        </div>

        <h5 class="card-title fw-bold">{{ $report->title }}</h5>
        <p class="card-text text-muted small mb-1">Lokasi: {{ $report->location }}</p>
        <p class="card-text text-muted small mb-3">
            Oleh {{ $report->user->name ?? 'Anonim' }} • {{ $report->created_at->diffForHumans() }}
        </p>

        <div class="mt-auto">
            <a href="{{ Route::has('items.show') ? route('items.show', $report) : (Route::has('reports.show') ? route('reports.show', $report) : url('/items/' . $report->id)) }}"
               class="btn btn-primary btn-sm w-100">
                Lihat Detail
            </a>
        </div>
    </div>
</div>