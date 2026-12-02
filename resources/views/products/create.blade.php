{{-- resources/views/products/create.blade.php --}}
@extends('layout.app')

@section('page_title', 'Tambah Produk / Menu')

@section('content')
<div class="card">
  <div class="card-body pt-4">
    <h5 class="card-title p-0 mb-3">Form Tambah Produk &amp; Komposisi Bahan</h5>
    <form action="{{ route('products.store') }}" method="POST" class="row g-3">
      @csrf
      <div class="col-md-3">
        <label class="form-label">Kode SKU <span class="text-danger">*</span></label>
        <input type="text" name="sku" value="{{ old('sku') }}" class="form-control @error('sku') is-invalid @enderror" placeholder="MNU-001" required>
        @error('sku')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="col-md-4">
        <label class="form-label">Nama Produk / Menu <span class="text-danger">*</span></label>
        <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="col-md-5">
        <label class="form-label">Nama di Aplikasi Online (Miejol)</label>
        <input type="text" name="online_name" value="{{ old('online_name') }}" class="form-control" placeholder="Opsional: nama menu GoFood/GrabFood/ShopeeFood">
      </div>

      <div class="col-md-4">
        <label class="form-label">Kategori</label>
        <input type="text" name="category" value="{{ old('category') }}" class="form-control" placeholder="Kopi / Non-Kopi / Mie">
      </div>

      <div class="col-md-4">
        <label class="form-label">Stasiun Dapur</label>
        @php $stations = \App\Models\Product::STATION_OPTIONS ?? ['Bar' => 'Bar', 'Dimsum' => 'Dimsum', 'Mie' => 'Mie', 'Checker' => 'Checker']; @endphp
        <select name="station" class="form-select">
          @foreach ($stations as $val => $lbl)
            <option value="{{ $val }}" {{ old('station', 'Checker') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label">Harga Jual (Rp) <span class="text-danger">*</span></label>
        <input type="number" step="100" min="0" name="price" value="{{ old('price', 0) }}" class="form-control @error('price') is-invalid @enderror" required>
        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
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
          <h6 class="fw-semibold m-0">Komposisi Bahan / Kemasan per Porsi (Bisa lebih dari 3)</h6>
          <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddMaterial">+ Tambah Bahan</button>
        </div>

        <div id="compositionRows">
          @php $oldMaterials = old('materials', []); @endphp
          @php $initialCount = max(4, count($oldMaterials)); @endphp
          @for ($i = 0; $i < $initialCount; $i++)
            <div class="row g-2 mb-2 composition-row">
              <div class="col-md-6">
                <select name="materials[{{ $i }}][item_id]" class="form-select">
                  <option value="">-- Pilih Bahan / Kemasan --</option>
                  @foreach ($materials as $mat)
                    <option value="{{ $mat->id }}" {{ (int) data_get($oldMaterials, "$i.item_id") === (int) $mat->id ? 'selected' : '' }}>
                      {{ $mat->name }} ({{ $mat->unit }}{{ $mat->is_reusable ? ', Pakai Ulang' : '' }})
                    </option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-4">
                <input type="number" step="0.01" min="0.01" name="materials[{{ $i }}][quantity_used]" value="{{ data_get($oldMaterials, "$i.quantity_used") }}" class="form-control" placeholder="Jumlah dipakai per porsi">
              </div>
              <div class="col-md-2 d-grid">
                <button type="button" class="btn btn-outline-danger btn-remove-row">Hapus</button>
              </div>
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
    const container = document.getElementById('compositionRows');
    const addBtn = document.getElementById('btnAddMaterial');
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