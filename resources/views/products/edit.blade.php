{{-- resources/views/products/edit.blade.php --}}
@extends('layout.app')

@section('page_title', 'Edit Produk / Menu')

@section('content')
<div class="card">
  <div class="card-body pt-4">
    <h5 class="card-title p-0 mb-3">Form Edit Produk &amp; Komposisi Bahan</h5>
    <form action="{{ route('products.update', $product) }}" method="POST" class="row g-3">
      @csrf
      @method('PUT')

      <div class="col-md-4">
        <label class="form-label">Kode SKU <span class="text-danger">*</span></label>
        <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="form-control @error('sku') is-invalid @enderror" required>
        @error('sku')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="col-md-5">
        <label class="form-label">Nama Produk / Menu <span class="text-danger">*</span></label>
        <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control @error('name') is-invalid @enderror" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="col-md-3">
        <label class="form-label">Kategori</label>
        <input type="text" name="category" value="{{ old('category', $product->category) }}" class="form-control">
      </div>

      <div class="col-md-4">
        <label class="form-label">Harga Jual (Rp) <span class="text-danger">*</span></label>
        <input type="number" step="100" min="0" name="price" value="{{ old('price', $product->price) }}" class="form-control @error('price') is-invalid @enderror" required>
        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="col-md-4 d-flex align-items-end">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActiveEdit" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
          <label class="form-check-label" for="isActiveEdit">Tampilkan di Kasir</label>
        </div>
      </div>

      <div class="col-12"><hr><h6 class="fw-semibold">Komposisi Bahan / Kemasan per Porsi</h6></div>

      @php $existingRows = $product->compositions->values(); @endphp
      <!-- Loop minimal 3 baris agar bisa tambah/ubah komposisi dengan mudah -->
      @for ($i = 0; $i < max(3, $existingRows->count()); $i++)
        @php $current = $existingRows->get($i); @endphp
        <div class="col-md-7">
          <select name="materials[{{ $i }}][item_id]" class="form-select">
            <option value="">-- Pilih Bahan / Kemasan --</option>
            @foreach ($materials as $mat)
              <option value="{{ $mat->id }}" {{ (int) old("materials.$i.item_id", optional($current)->item_id) === (int) $mat->id ? 'selected' : '' }}>
                {{ $mat->name }} ({{ $mat->unit }})
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-md-5">
          <input type="number" step="0.01" min="0.01" name="materials[{{ $i }}][quantity_used]" value="{{ old("materials.$i.quantity_used", optional($current)->quantity_used) }}" class="form-control" placeholder="Jumlah dipakai per porsi">
        </div>
      @endfor

      <div class="col-12 d-flex gap-2">
        <button type="submit" class="btn btn-brand">Perbarui Produk</button>
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection