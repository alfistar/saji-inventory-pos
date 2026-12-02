{{-- resources/views/products/create.blade.php --}}
@extends('layout.app')

@section('page_title', 'Tambah Produk / Menu')

@section('content')
<div class="card">
  <div class="card-body pt-4">
    <h5 class="card-title p-0 mb-3">Form Tambah Produk &amp; Komposisi Bahan (>3 Bahan)</h5>
    <form action="{{ route('products.store') }}" method="POST" class="row g-3">
      @csrf
      <div class="col-md-3">
        <label class="form-label">Kode SKU <span class="text-danger">*</span></label>
        <input type="text" name="sku" value="{{ old('sku') }}" class="form-control" placeholder="MNU-001" required>
      </div>
      <div class="col-md-4">
        <label class="form-label">Nama Menu (Eyala) <span class="text-danger">*</span></label>
        <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
      </div>
      <div class="col-md-5">
        <label class="form-label">Nama di Aplikasi Online (Miejol)</label>
        <input type="text" name="online_name" value="{{ old('online_name') }}" class="form-control" placeholder="Opsional: nama menu GoFood/GrabFood/ShopeeFood">
      </div>
      <div class="col-md-4">
        <label class="form-label">Kategori</label>
        <input type="text" name="category" value="{{ old('category') }}" class="form-control" placeholder="Mie & Kuah / Minuman">
      </div>
      <div class="col-md-4">
        <label class="form-label">Stasiun Dapur</label>
        <select name="station" class="form-select">
          @foreach ($stationOptions as $val => $lbl)
            <option value="{{ $val }}" {{ old('station', 'Checker') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">Harga Jual (Rp) <span class="text-danger">*</span></label>
        <input type="number" step="100" min="0" name="price" value="{{ old('price', 0) }}" class="form-control" required>
      </div>
      <div class="col-12">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActiveCreate" {{ old('is_active', 1) ? 'checked' : '' }}>
          <label class="form-check-label" for="isActiveCreate">Tampilkan di Kasir</label>
        </div>
      </div>

      <div class="col-12">
        <hr>
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h6 class="fw-semibold m-0">Komposisi Bahan / Kemasan per Porsi (Bisa &gt;3 item)</h6>
          <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddMaterialRow">+ Tambah Bahan</button>
        </div>
        <div id="materialRowsContainer" class="row g-2">
          @for ($i = 0; $i < 4; $i++)
            <div class="col-md-7 material-row">
              <select name="materials[{{ $i }}][item_id]" class="form-select">
                <option value="">-- Pilih Bahan / Kemasan --</option>
                @foreach ($materials as $mat)
                  <option value="{{ $mat->id }}">{{ $mat->name }} ({{ $mat->unit }})</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-5 material-row">
              <input type="number" step="0.01" min="0.01" name="materials[{{ $i }}][quantity_used]" class="form-control" placeholder="Jumlah dipakai per porsi">
            </div>
          @endfor
        </div>
      </div>

      <div class="col-12 d-flex gap-2">
        <button type="submit" class="btn btn-brand">Simpan Produk</button>
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('materialRowsContainer');
    const addBtn = document.getElementById('btnAddMaterialRow');
    const optionsHtml = `@foreach ($materials as $mat)<option value="{{ $mat->id }}">{{ $mat->name }} ({{ $mat->unit }})</option>@endforeach`;
    let rowIdx = container.querySelectorAll('select').length;

    addBtn.addEventListener('click', function () {
      const selCol = document.createElement('div');
      selCol.className = 'col-md-7';
      selCol.innerHTML = `<select name="materials[${rowIdx}][item_id]" class="form-select"><option value="">-- Pilih Bahan / Kemasan --</option>${optionsHtml}</select>`;

      const qtyCol = document.createElement('div');
      qtyCol.className = 'col-md-5';
      qtyCol.innerHTML = `<input type="number" step="0.01" min="0.01" name="materials[${rowIdx}][quantity_used]" class="form-control" placeholder="Jumlah dipakai per porsi">`;

      container.appendChild(selCol);
      container.appendChild(qtyCol);
      rowIdx++;
    });
  });
</script>
@endpush