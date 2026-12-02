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

      <div class="col-md-3">
        <label class="form-label">Kode SKU <span class="text-danger">*</span></label>
        <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="form-control @error('sku') is-invalid @enderror" required>
        @error('sku')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="col-md-4">
        <label class="form-label">Nama Produk / Menu <span class="text-danger">*</span></label>
        <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control @error('name') is-invalid @enderror" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="col-md-5">
        <label class="form-label">Nama di Aplikasi Online (Miejol)</label>
        <input type="text" name="online_name" value="{{ old('online_name', $product->online_name) }}" class="form-control" placeholder="Opsional: nama menu GoFood/GrabFood/ShopeeFood">
      </div>

      <div class="col-md-4">
        <label class="form-label">Kategori</label>
        <input type="text" name="category" value="{{ old('category', $product->category) }}" class="form-control">
      </div>

      <div class="col-md-4">
        <label class="form-label">Stasiun Dapur</label>
        @php $stations = \App\Models\Product::STATION_OPTIONS ?? ['Bar' => 'Bar', 'Dimsum' => 'Dimsum', 'Mie' => 'Mie', 'Checker' => 'Checker']; @endphp
        <select name="station" class="form-select">
          @foreach ($stations as $val => $lbl)
            <option value="{{ $val }}" {{ old('station', $product->station ?? 'Checker') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label">Harga Jual (Rp) <span class="text-danger">*</span></label>
        <input type="number" step="100" min="0" name="price" value="{{ old('price', $product->price) }}" class="form-control @error('price') is-invalid @enderror" required>
        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="col-12">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActiveEdit" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
          <label class="form-check-label" for="isActiveEdit">Tampilkan di Kasir</label>
        </div>
      </div>

      <div class="col-12">
        <hr>
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h6 class="fw-semibold m-0">Komposisi Bahan / Kemasan per Porsi (Bisa lebih dari 3)</h6>
          <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddMaterialEdit">+ Tambah Bahan</button>
        </div>

        @php
          $existingRows = $product->compositions->values();
          $rowCount = max(4, $existingRows->count());
        @endphp

        <div id="compositionRowsEdit">
          @for ($i = 0; $i < $rowCount; $i++)
            @php $current = $existingRows->get($i); @endphp
            <div class="row g-2 mb-2 composition-row">
              <div class="col-md-6">
                <select name="materials[{{ $i }}][item_id]" class="form-select">
                  <option value="">-- Pilih Bahan / Kemasan --</option>
                  @foreach ($materials as $mat)
                    <option value="{{ $mat->id }}" {{ (int) old("materials.$i.item_id", optional($current)->item_id) === (int) $mat->id ? 'selected' : '' }}>
                      {{ $mat->name }} ({{ $mat->unit }}{{ $mat->is_reusable ? ', Pakai Ulang' : '' }})
                    </option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-4">
                <input type="number" step="0.01" min="0.01" name="materials[{{ $i }}][quantity_used]" value="{{ old("materials.$i.quantity_used", optional($current)->quantity_used) }}" class="form-control" placeholder="Jumlah dipakai per porsi">
              </div>
              <div class="col-md-2 d-grid">
                <button type="button" class="btn btn-outline-danger btn-remove-row">Hapus</button>
              </div>
            </div>
          @endfor
        </div>
      </div>

      <div class="col-12 d-flex gap-2">
        <button type="submit" class="btn btn-brand">Perbarui Produk</button>
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('compositionRowsEdit');
    const addBtn = document.getElementById('btnAddMaterialEdit');
    const optionsHtml = `@foreach ($materials as $mat)<option value="{{ $mat->id }}">{{ $mat->name }} ({{ $mat->unit }}{{ $mat->is_reusable ? ', Pakai Ulang' : '' }})</option>@endforeach`;
    let idx = container.querySelectorAll('.composition-row').length;

    function bindRemove(row) {
      row.querySelector('.btn-remove-row')?.addEventListener('click', function () {
        if (container.querySelectorAll('.composition-row').length > 1) {
          row.remove();
        } else {
          row.querySelector('select').value = '';
          row.querySelector('input').value = '';
        }
      });
    }

    container.querySelectorAll('.composition-row').forEach(bindRemove);

    addBtn.addEventListener('click', function () {
      const row = document.createElement('div');
      row.className = 'row g-2 mb-2 composition-row';
      row.innerHTML = `
        <div class="col-md-6">
          <select name="materials[${idx}][item_id]" class="form-select">
            <option value="">-- Pilih Bahan / Kemasan --</option>
            ${optionsHtml}
          </select>
        </div>
        <div class="col-md-4">
          <input type="number" step="0.01" min="0.01" name="materials[${idx}][quantity_used]" class="form-control" placeholder="Jumlah dipakai per porsi">
        </div>
        <div class="col-md-2 d-grid">
          <button type="button" class="btn btn-outline-danger btn-remove-row">Hapus</button>
        </div>
      `;
      container.appendChild(row);
      bindRemove(row);
      idx++;
    });
  });
</script>
@endpush