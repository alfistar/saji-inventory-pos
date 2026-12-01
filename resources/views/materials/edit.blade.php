@extends('layout.app')

@section('page_title', 'Edit Bahan / Kemasan')

@section('content')
<div class="card">
  <div class="card-body pt-4">
    <h5 class="card-title p-0 mb-3">Form Edit Bahan / Kemasan</h5>
    <form action="{{ route('materials.update', $material) }}" method="POST" class="row g-3">
      @csrf
      @method('PUT')
      <div class="col-md-6">
        <label class="form-label">Nama <span class="text-danger">*</span></label>
        <input type="text" name="name" value="{{ old('name', $material->name) }}" class="form-control @error('name') is-invalid @enderror" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-6">
        <label class="form-label">Jenis <span class="text-danger">*</span></label>
        <select name="type" class="form-select @error('type') is-invalid @enderror" required>
          <option value="">Pilih jenis</option>
          @foreach ($typeOptions as $key => $label)
            <option value="{{ $key }}" {{ old('type', $material->type) === $key ? 'selected' : '' }}>{{ $label }}</option>
          @endforeach
        </select>
        @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-6">
        <label class="form-label">Kategori</label>
        <input type="text" name="category" value="{{ old('category', $material->category) }}" class="form-control">
      </div>
      <div class="col-md-6">
        <label class="form-label">Satuan <span class="text-danger">*</span></label>
        <input type="text" name="unit" value="{{ old('unit', $material->unit) }}" class="form-control" required>
      </div>
      <div class="col-md-4">
        <label class="form-label">Stok Saat Ini <span class="text-danger">*</span></label>
        <input type="number" step="0.01" min="0" name="stock" value="{{ old('stock', $material->stock) }}" class="form-control" required>
      </div>
      <div class="col-md-4">
        <label class="form-label">Min. Stok <span class="text-danger">*</span></label>
        <input type="number" step="0.01" min="0" name="min_stock" value="{{ old('min_stock', $material->min_stock) }}" class="form-control" required>
      </div>
      <div class="col-md-4">
        <label class="form-label">Tanggal Kedaluwarsa</label>
        <input type="date" name="expired_at" value="{{ old('expired_at', optional($material->expired_at)->format('Y-m-d')) }}" class="form-control">
      </div>
      <div class="col-12">
        <label class="form-label">Catatan</label>
        <textarea name="notes" rows="2" class="form-control">{{ old('notes', $material->notes) }}</textarea>
      </div>
      <div class="col-12 d-flex gap-2">
        <button type="submit" class="btn btn-brand">Simpan Perubahan</button>
        <a href="{{ route('materials.index') }}" class="btn btn-outline-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection