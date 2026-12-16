@extends('layout.app')

@section('page_title', 'Transaksi Inventori')

@push('styles')
<style>
  .searchable-select-wrapper {
    position: relative;
  }
  .searchable-select-menu {
    position: absolute;
    top: calc(100% + 4px);
    left: 0;
    right: 0;
    z-index: 1050;
    max-height: 280px;
    overflow-y: auto;
    background: #fff;
    border: 1px solid #ced4da;
    border-radius: 0.375rem;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.12);
    display: none;
  }
  .searchable-select-menu.show {
    display: block;
  }
  .searchable-select-group {
    padding: 0.38rem 0.75rem;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.03em;
    color: #475569;
    background-color: #f8fafc;
    border-top: 1px solid #e2e8f0;
    border-bottom: 1px solid #e2e8f0;
    position: sticky;
    top: 0;
    z-index: 1;
  }
  .searchable-select-group:first-child {
    border-top: none;
  }
  .searchable-select-item {
    padding: 0.5rem 0.75rem 0.5rem 1.15rem;
    cursor: pointer;
    border-bottom: 1px solid #f1f5f9;
    font-size: 0.9rem;
  }
  .searchable-select-item:last-child {
    border-bottom: none;
  }
  .searchable-select-item:hover,
  .searchable-select-item.active {
    background-color: #fff7ed;
    color: #ea580c;
  }
  .searchable-select-empty {
    padding: 0.65rem 0.75rem;
    color: #6c757d;
    font-size: 0.875rem;
  }
</style>
@endpush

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
            <label for="item_search_dropdown" class="form-label">Barang <span class="text-danger">*</span></label>
            <div class="searchable-select-wrapper" id="itemSearchableWrapper">
              <div class="input-group">
                <input
                  type="text"
                  id="item_search_dropdown"
                  class="form-control @error('item_id') is-invalid @enderror"
                  placeholder="Ketik nama atau kategori barang..."
                  autocomplete="off"
                >
                <button type="button" class="btn btn-outline-secondary" id="itemDropdownToggle" tabindex="-1" aria-label="Buka daftar barang">
                  <i class="bi bi-chevron-down"></i>
                </button>
              </div>

              @php
                $priorityOrder = [
                  'bahan' => 1,
                  'kemasan' => 2,
                  'aset' => 3,
                ];

                $groupedItems = $items
                  ->groupBy(function ($item) {
                    $cat = trim((string) ($item->category ?? ''));
                    if ($cat !== '') {
                      return $cat;
                    }
                    return trim((string) ($item->type_label ?? ucfirst((string) ($item->type ?? 'Lainnya'))));
                  })
                  ->sortBy(function ($group, $groupName) use ($priorityOrder) {
                    $first = $group->first();
                    $typeKey = strtolower((string) ($first?->type ?? ''));
                    $catKey = strtolower((string) $groupName);

                    $rank = $priorityOrder[$typeKey]
                      ?? (str_contains($catKey, 'bahan') ? 1 : (str_contains($catKey, 'kemasan') ? 2 : (str_contains($catKey, 'aset') ? 3 : 99)));

                    return sprintf('%02d_%s', $rank, strtolower((string) $groupName));
                  });
              @endphp

              <select
                name="item_id"
                id="item_id"
                class="visually-hidden"
                required
              >
                <option value="">Pilih barang...</option>
                @foreach ($groupedItems as $groupName => $groupItems)
                  <optgroup label="{{ $groupName }}">
                    @foreach ($groupItems->sortBy('name') as $item)
                      @php
                        $stockClean = rtrim(rtrim(number_format((float) $item->stock, 2, '.', ''), '0'), '.');
                      @endphp
                      <option
                        value="{{ $item->id }}"
                        data-group="{{ $groupName }}"
                        data-label="{{ $item->name }} — Stok: {{ $stockClean }} {{ $item->unit }}"
                        data-search="{{ strtolower($item->name . ' ' . $groupName . ' ' . ($item->type_label ?? '') . ' ' . ($item->category ?? '')) }}"
                        data-stock="{{ (float) $item->stock }}"
                        data-unit="{{ $item->unit }}"
                        data-type="{{ $item->type_label }}"
                        {{ (string) old('item_id') === (string) $item->id ? 'selected' : '' }}
                      >
                        {{ $item->name }} — Stok: {{ $stockClean }} {{ $item->unit }}
                      </option>
                    @endforeach
                  </optgroup>
                @endforeach
              </select>

              <div class="searchable-select-menu" id="itemDropdownMenu" role="listbox"></div>
            </div>
            @error('item_id')
              <div class="invalid-feedback d-block">{{ $message }}</div>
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
    const wrapper = document.getElementById('itemSearchableWrapper');
    const searchInput = document.getElementById('item_search_dropdown');
    const toggleBtn = document.getElementById('itemDropdownToggle');
    const menu = document.getElementById('itemDropdownMenu');
    const itemSelect = document.getElementById('item_id');
    const typeSelect = document.getElementById('type');
    const unitBadge = document.getElementById('unitBadge');
    const quantityHint = document.getElementById('quantityHint');
    const quantityLabel = document.getElementById('quantityLabel');
    const evidenceGroup = document.getElementById('evidenceFieldGroup');
    const evidenceInput = document.getElementById('evidence');

    const optionData = Array.from(itemSelect.options)
      .filter((opt) => opt.value !== '')
      .map((opt) => ({
        value: opt.value,
        group: opt.dataset.group || opt.parentElement?.label || 'Lainnya',
        label: opt.dataset.label || opt.textContent.trim(),
        search: (opt.dataset.search || opt.textContent).toLowerCase(),
        stock: opt.dataset.stock || '0',
        unit: opt.dataset.unit || '-',
      }));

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

    function renderMenu(filterText = '') {
      const q = filterText.trim().toLowerCase();
      const filtered = q
        ? optionData.filter((item) => item.search.includes(q))
        : optionData;

      menu.innerHTML = '';

      if (filtered.length === 0) {
        const emptyEl = document.createElement('div');
        emptyEl.className = 'searchable-select-empty';
        emptyEl.textContent = 'Barang tidak ditemukan.';
        menu.appendChild(emptyEl);
        return;
      }

      const groupsMap = new Map();
      filtered.forEach((item) => {
        if (!groupsMap.has(item.group)) {
          groupsMap.set(item.group, []);
        }
        groupsMap.get(item.group).push(item);
      });

      groupsMap.forEach((itemsInGroup, groupName) => {
        const groupHeader = document.createElement('div');
        groupHeader.className = 'searchable-select-group';
        groupHeader.textContent = groupName;
        menu.appendChild(groupHeader);

        itemsInGroup.forEach((item) => {
          const div = document.createElement('div');
          div.className = 'searchable-select-item' + (item.value === itemSelect.value ? ' active' : '');
          div.textContent = item.label;
          div.setAttribute('role', 'option');
          div.addEventListener('mousedown', function (e) {
            e.preventDefault();
            itemSelect.value = item.value;
            searchInput.value = item.label;
            searchInput.setCustomValidity('');
            menu.classList.remove('show');
            syncInfo();
          });
          menu.appendChild(div);
        });
      });
    }

    function openMenu() {
      renderMenu(searchInput.value);
      menu.classList.add('show');
    }

    searchInput.addEventListener('focus', openMenu);

    searchInput.addEventListener('input', function () {
      const currentSelected = optionData.find((item) => item.value === itemSelect.value);
      if (!currentSelected || searchInput.value !== currentSelected.label) {
        itemSelect.value = '';
        syncInfo();
      }
      openMenu();
    });

    toggleBtn.addEventListener('click', function () {
      if (menu.classList.contains('show')) {
        menu.classList.remove('show');
      } else {
        searchInput.focus();
        openMenu();
      }
    });

    document.addEventListener('click', function (e) {
      if (!wrapper.contains(e.target)) {
        menu.classList.remove('show');
      }
    });

    const form = itemSelect.closest('form');
    form?.addEventListener('submit', function (e) {
      if (!itemSelect.value) {
        e.preventDefault();
        searchInput.setCustomValidity('Silakan pilih barang dari daftar.');
        searchInput.reportValidity();
        openMenu();
      } else {
        searchInput.setCustomValidity('');
      }
    });

    typeSelect.addEventListener('change', syncInfo);

    const initialOpt = itemSelect.options[itemSelect.selectedIndex];
    if (initialOpt && initialOpt.value !== '') {
      searchInput.value = initialOpt.dataset.label || initialOpt.textContent.trim();
    }

    syncInfo();
  });
</script>
@endpush