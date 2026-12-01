{{-- resources/views/products/create.blade.php --}}
@extends('layout.app')

@section('page_title', 'Tambah Produk / Menu')

@section('content')
<div class="card">
  <div class="card-body pt-4">
    <h5 class="card-title p-0 mb-3">Form Tambah Produk &amp; Komposisi Bahan</h5>
    <form action="{{ route('products.store') }}" method="POST" class="row g-3">
      @csrf
      <div class="col-md-4">
        <label class="form-label">Kode SKU <span class="text-danger">*</span></label>
        <input type="text" name="sku" value="{{ old('sku') }}" class="form-control" placeholder="MNU-001" required>
      </div>
      <div class="col-md-5">
        <label class="form-label">Nama Produk / Menu <span class="text-danger">*</span></label>
        <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Kategori</label>
        <input type="text" name="category" value="{{ old('category') }}" class="form-control" placeholder="Kopi / Non-Kopi">
      </div>
      <div class="col-md-4">
        <label class="form-label">Harga Jual (Rp) <span class="text-danger">*</span></label>
        <input type="number" step="100" min="0" name="price" value="{{ old('price', 0) }}" class="form-control" required>
      </div>
      <div class="col-md-4 d-flex align-items-end">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActiveCreate" {{ old('is_active', 1) ? 'checked' : '' }}>
          <label class="form-check-label" for="isActiveCreate">Tampilkan di Kasir</label>
        </div>
      </div>

      <div class="col-12"><hr><h6 class="fw-semibold">Komposisi Bahan / Kemasan per Porsi</h6></div>

      <!-- 3 baris input komposisi awal agar bisa langsung isi tanpa JS rumit -->
      @for ($i = 0; $i < 3; $i++)
        <div class="col-md-7">
          <select name="materials[{{ $i }}][item_id]" class="form-select">
            <option value="">-- Pilih Bahan / Kemasan --</option>
            @foreach ($materials as $mat)
              <option value="{{ $mat->id }}">{{ $mat->name }} ({{ $mat->unit }})</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-5">
          <input type="number" step="0.01" min="0.01" name="materials[{{ $i }}][quantity_used]" class="form-control" placeholder="Jumlah dipakai per porsi">
        </div>
      @endfor

      <div class="col-12 d-flex gap-2">
        <button type="submit" class="btn btn-brand">Simpan Produk</button>
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection