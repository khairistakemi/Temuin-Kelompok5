<div class="mb-3">
    <label for="type" class="form-label">Jenis Laporan <span class="text-danger">*</span></label>
    <select name="type" id="type" class="form-select @error('type') is-invalid @enderror" required>
        <option value="">-- Pilih Jenis --</option>
        <option value="lost" {{ old('type', $report->type ?? '') === 'lost' ? 'selected' : '' }}>Barang Hilang (Lost)</option>
        <option value="found" {{ old('type', $report->type ?? '') === 'found' ? 'selected' : '' }}>Barang Ditemukan (Found)</option>
    </select>
    @error('type')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="category_id" class="form-label">Kategori <span class="text-danger">*</span></label>
    <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
        <option value="">-- Pilih Kategori --</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" {{ (string) old('category_id', $report->category_id ?? '') === (string) $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('category_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="title" class="form-label">Judul Barang <span class="text-danger">*</span></label>
    <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
           value="{{ old('title', $report->title ?? '') }}" placeholder="Contoh: Dompet Kulit Hitam" required>
    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">Deskripsi Detail <span class="text-danger">*</span></label>
    <textarea name="description" id="description" rows="4" class="form-control @error('description') is-invalid @enderror"
              placeholder="Jelaskan ciri-ciri barang, warna, isi, dll." required>{{ old('description', $report->description ?? '') }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="location" class="form-label">Lokasi <span class="text-danger">*</span></label>
        <input type="text" name="location" id="location" class="form-control @error('location') is-invalid @enderror"
               value="{{ old('location', $report->location ?? '') }}" placeholder="Contoh: Gedung Perpustakaan Lt. 2" required>
        @error('location')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="date" class="form-label">Tanggal <span class="text-danger">*</span></label>
        <input type="date" name="date" id="date" class="form-control @error('date') is-invalid @enderror"
               value="{{ old('date', isset($report->date) ? \Carbon\Carbon::parse($report->date)->format('Y-m-d') : '') }}" required>
        @error('date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label for="estimated_value" class="form-label">Nilai Taksiran (Rp)</label>
    <input type="text" name="estimated_value" id="estimated_value"
           class="form-control @error('estimated_value') is-invalid @enderror"
           placeholder="Contoh: 50000"
           value="{{ old('estimated_value', $report->estimated_value ?? '') }}">
    @error('estimated_value')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <label for="image" class="form-label">Foto Barang (Opsional, Maks. 2MB)</label>
    @if (!empty($report->image))
        <div class="mb-2">
            <img src="{{ asset('storage/' . $report->image) }}" alt="{{ $report->title }}" class="img-thumbnail" style="max-height: 160px;">
            <div class="form-text">Upload gambar baru jika ingin mengganti foto di atas.</div>
        </div>
    @endif
    <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
    @error('image')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">{{ $submitLabel ?? 'Simpan Laporan' }}</button>
    <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>