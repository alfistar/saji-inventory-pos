@extends('layout.app')

@section('page_title', 'Transaksi Inventori')

@section('content')
<div class="row g-3">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-body pt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div>
            <h5 class="card-title p-0 m-0">Form Transaksi Inventori</h5>
            <small class="text-muted">Catat barang masuk, keluar, pemakaian, rusak/exp, atau penyesuaian stok.</small>
          </div>
          <a href="{{ route('stock-movements.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-clock-history"></i> Riwayat Stok
          </a>
        </div>

        @if ($errors->any())
          <div class="alert alert-danger py-2 small">
            <ul class="mb-0">
              @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form action="{{ route('stock-movements.store') }}" method="POST" enctype="multipart/form-data" class="row g-3">
          @csrf

          <div class="col-md-6">
            <label for="item_id" class="form-label">Barang <span class="text-danger">*</span></label>
            <select
              name="item_id"
              id="item_id"
              class="form-select @error('item_id') is-invalid @enderror"
              required
            >
              <option value="">Pilih barang...</option>
              @foreach ($items as $item)
                <option
                  value="{{ $item->id }}"
                  data-stock="{{ (float) $item->stock }}"
                  data-unit="{{ $item->unit }}"
                  data-type="{{ $item->type_label }}"
                  {{ (string) old('item_id') === (string) $item->id ? 'selected' : '' }}
                >
                  {{ $item->name }} ({{ $item->type_label }}) — Stok: {{ rtrim(rtrim(number_format((float) $item->stock, 2, '.', ''), '0'), '.') }} {{ $item->unit }}
                </option>
              @endforeach
            </select>
            @error('item_id')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-md-6">
            <label for="type" class="form-label">Jenis Transaksi <span class="text-danger">*</span></label>
            <select
              name="type"
              id="type"
              class="form-select @error('type') is-invalid @enderror"
              required
            >
              <option value="">Pilih jenis transaksi...</option>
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
            <label for="quantity" class="form-label" id="quantityLabel">
              Jumlah <span class="text-danger">*</span>
            </label>
            <div class="input-group">
              <input
                type="number"
                step="0.01"
                min="0.01"
                name="quantity"
                id="quantity"
                value="{{ old('quantity') }}"
                class="form-control @error('quantity') is-invalid @enderror"
                placeholder="0.00"
                required
              >
              <span class="input-group-text" id="unitBadge">-</span>
              @error('quantity')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <small class="text-muted" id="quantityHint">Pilih barang untuk melihat stok saat ini.</small>
          </div>

          <div class="col-md-6">
            <label for="occurred_at" class="form-label">Waktu Transaksi</label>
            <input
              type="datetime-local"
              name="occurred_at"
              id="occurred_at"
              value="{{ old('occurred_at', now()->format('Y-m-d\TH:i')) }}"
              class="form-control @error('occurred_at') is-invalid @enderror"
            >
            @error('occurred_at')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-12" id="evidenceFieldGroup">
            <label for="evidence" class="form-label">Foto Bukti Barang Masuk (Opsional)</label>
            <input
              type="file"
              name="evidence"
              id="evidence"
              accept="image/jpg,image/jpeg,image/png,image/webp"
              class="form-control @error('evidence') is-invalid @enderror"
            >
            <small class="text-muted">Opsional untuk Barang Masuk (JPG, PNG, WEBP, maks. 4 MB).</small>
            @error('evidence')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-12">
            <label for="notes" class="form-label">Keterangan / Catatan</label>
            <textarea
              name="notes"
              id="notes"
              rows="2"
              class="form-control @error('notes') is-invalid @enderror"
              placeholder="Contoh: Restock supplier, pemakaian shift pagi, atau hasil stock opname"
            >{{ old('notes') }}</textarea>
            @error('notes')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-12 d-flex gap-2">
            <button type="submit" class="btn btn-brand">
              <i class="bi bi-check-lg"></i> Simpan Transaksi
            </button>
            <a href="{{ route('stock-movements.index') }}" class="btn btn-outline-secondary">Kembali</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const itemSelect = document.getElementById('item_id');
    const typeSelect = document.getElementById('type');
    const unitBadge = document.getElementById('unitBadge');
    const quantityHint = document.getElementById('quantityHint');
    const quantityLabel = document.getElementById('quantityLabel');
    const evidenceGroup = document.getElementById('evidenceFieldGroup');
    const evidenceInput = document.getElementById('evidence');

    function syncInfo() {
      const opt = itemSelect.options[itemSelect.selectedIndex];
      const hasItem = opt && opt.value !== '';
      const stock = hasItem ? opt.dataset.stock : null;
      const unit = hasItem ? opt.dataset.unit : '-';

      unitBadge.textContent = unit;

      if (typeSelect.value === 'adjustment') {
        quantityLabel.innerHTML = 'Stok Baru (Hasil Penyesuaian) <span class="text-danger">*</span>';
      } else {
        quantityLabel.innerHTML = 'Jumlah <span class="text-danger">*</span>';
      }

      const isStockIn = typeSelect.value === 'in';
      if (evidenceGroup) {
        evidenceGroup.classList.toggle('d-none', !isStockIn);
      }
      if (evidenceInput) {
        evidenceInput.disabled = !isStockIn;
        if (!isStockIn) {
          evidenceInput.value = '';
        }
      }

      if (hasItem) {
        quantityHint.textContent = 'Stok saat ini: ' + stock + ' ' + unit + '.';
      } else {
        quantityHint.textContent = 'Pilih barang untuk melihat stok saat ini.';
      }
    }

    itemSelect.addEventListener('change', syncInfo);
    typeSelect.addEventListener('change', syncInfo);
    syncInfo();
  });
</script>
@endpush