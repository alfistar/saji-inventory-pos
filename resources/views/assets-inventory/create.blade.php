{{-- resources/views/assets-inventory/create.blade.php --}}
@extends('layout.app')

@section('page_title', 'Tambah Aset Inventaris')

@section('content')
<div class="card">
  <div class="card-body pt-4">
    <h5 class="card-title p-0 mb-3">Form Tambah Aset Inventaris</h5>
    <form action="{{ route('assets-inventory.store') }}" method="POST" class="row g-3">
      @csrf
      <div class="col-md-6">
        <label class="form-label">Nama Aset <span class="text-danger">*</span></label>
        <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-6">
        <label class="form-label">Kategori</label>
        <input type="text" name="category" value="{{ old('category') }}" class="form-control">
      </div>
      <div class="col-md-6">
        <label class="form-label">Satuan <span class="text-danger">*</span></label>
        <input type="text" name="unit" value="{{ old('unit') }}" class="form-control" placeholder="unit, pcs, set" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Jumlah Awal <span class="text-danger">*</span></label>
        <input type="number" step="0.01" min="0" name="stock" value="{{ old('stock', 1) }}" class="form-control" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Batas Min. <span class="text-danger">*</span></label>
        <input type="number" step="0.01" min="0" name="min_stock" value="{{ old('min_stock', 0) }}" class="form-control" required>
      </div>
      <div class="col-12">
        <label class="form-label">Catatan / Kondisi</label>
        <textarea name="notes" rows="2" class="form-control">{{ old('notes') }}</textarea>
      </div>
      <div class="col-12 d-flex gap-2">
        <button type="submit" class="btn btn-brand">Simpan</button>
        <a href="{{ route('assets-inventory.index') }}" class="btn btn-outline-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection