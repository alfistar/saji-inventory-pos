@extends('layout.app')

@section('page_title', 'Tambah Barang')

@section('content')
<div class="row g-3">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-body pt-4">
        <h5 class="card-title p-0 mb-3">Form Tambah Barang</h5>

        <form action="{{ route('items.store') }}" method="POST" class="row g-3">
          @csrf

          <div class="col-md-6">
            <label for="name" class="form-label">Nama Barang <span class="text-danger">*</span></label>
            <input
              type="text"
              name="name"
              id="name"
              value="{{ old('name') }}"
              class="form-control @error('name') is-invalid @enderror"
              placeholder="Contoh: Susu UHT Full Cream"
              required
            >
            @error('name')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-md-6">
            <label for="type" class="form-label">Jenis Barang <span class="text-danger">*</span></label>
            <select
              name="type"
              id="type"
              class="form-select @error('type') is-invalid @enderror"
              required
            >
              <option value="">Pilih jenis barang</option>
              @foreach ($typeOptions as $key => $label)
                <option value="{{ $key }}" {{ old('type') === $key ? 'selected' : '' }}>
                  {{ $label }}
                </option>
              @endforeach
            </select>
            @error('type')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-md-6">
            <label for="category" class="form-label">Kategori</label>
            <input
              type="text"
              name="category"
              id="category"
              value="{{ old('category') }}"
              class="form-control @error('category') is-invalid @enderror"
              placeholder="Contoh: Dairy, Kopi, Kemasan, Peralatan"
            >
            @error('category')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-md-6">
            <label for="unit" class="form-label">Satuan <span class="text-danger">*</span></label>
            <input
              type="text"
              name="unit"
              id="unit"
              value="{{ old('unit') }}"
              class="form-control @error('unit') is-invalid @enderror"
              placeholder="Contoh: kg, gr, ml, pcs, pack"
              required
            >
            @error('unit')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-md-4">
            <label for="stock" class="form-label">Stok Awal <span class="text-danger">*</span></label>
            <input
              type="number"
              step="0.01"
              min="0"
              name="stock"
              id="stock"
              value="{{ old('stock', 0) }}"
              class="form-control @error('stock') is-invalid @enderror"
              required
            >
            @error('stock')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-md-4">
            <label for="min_stock" class="form-label">Batas Stok Minimum <span class="text-danger">*</span></label>
            <input
              type="number"
              step="0.01"
              min="0"
              name="min_stock"
              id="min_stock"
              value="{{ old('min_stock', 0) }}"
              class="form-control @error('min_stock') is-invalid @enderror"
              required
            >
            @error('min_stock')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-md-4">
            <label for="expired_at" class="form-label">Tanggal Kedaluwarsa (Exp)</label>
            <input
              type="date"
              name="expired_at"
              id="expired_at"
              value="{{ old('expired_at') }}"
              class="form-control @error('expired_at') is-invalid @enderror"
            >
            @error('expired_at')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-12">
            <label for="notes" class="form-label">Catatan</label>
            <textarea
              name="notes"
              id="notes"
              rows="2"
              class="form-control @error('notes') is-invalid @enderror"
              placeholder="Catatan tambahan (opsional)"
            >{{ old('notes') }}</textarea>
            @error('notes')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-12 d-flex gap-2">
            <button type="submit" class="btn btn-brand">Simpan Barang</button>
            <a href="{{ route('items.index') }}" class="btn btn-outline-secondary">Kembali</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection