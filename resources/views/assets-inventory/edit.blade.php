{{-- resources/views/assets-inventory/edit.blade.php --}}
@extends('layout.app')

@section('page_title', 'Edit Aset Inventaris')

@section('content')
<div class="card">
  <div class="card-body pt-4">
    <h5 class="card-title p-0 mb-3">Form Edit Aset Inventaris</h5>
    <form action="{{ route('assets-inventory.update', $asset) }}" method="POST" class="row g-3">
      @csrf
      @method('PUT')
      <div class="col-md-6">
        <label class="form-label">Nama Aset <span class="text-danger">*</span></label>
        <input type="text" name="name" value="{{ old('name', $asset->name) }}" class="form-control @error('name') is-invalid @enderror" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-6">
        <label class="form-label">Kategori</label>
        <input type="text" name="category" value="{{ old('category', $asset->category) }}" class="form-control">
      </div>
      <div class="col-md-6">
        <label class="form-label">Satuan <span class="text-danger">*</span></label>
        <input type="text" name="unit" value="{{ old('unit', $asset->unit) }}" class="form-control" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Jumlah Saat Ini <span class="text-danger">*</span></label>
        <input type="number" step="0.01" min="0" name="stock" value="{{ old('stock', $asset->stock) }}" class="form-control" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Batas Min. <span class="text-danger">*</span></label>
        <input type="number" step="0.01" min="0" name="min_stock" value="{{ old('min_stock', $asset->min_stock) }}" class="form-control" required>
      </div>
      <div class="col-12">
        <label class="form-label">Catatan / Kondisi</label>
        <textarea name="notes" rows="2" class="form-control">{{ old('notes', $asset->notes) }}</textarea>
      </div>
      <div class="col-12 d-flex gap-2">
        <button type="submit" class="btn btn-brand">Simpan Perubahan</button>
        <a href="{{ route('assets-inventory.index') }}" class="btn btn-outline-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection