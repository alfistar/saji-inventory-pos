{{-- resources/views/sales/create.blade.php --}}
@extends('layout.app')

@section('page_title', 'Transaksi Penjualan')

@section('content')
<div class="card">
  <div class="card-body pt-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <div>
        <h5 class="card-title p-0 m-0">Form Transaksi Kasir (Eyala Rungkut)</h5>
        <small class="text-muted">Pesanan multi-item (&gt;4 baris), kanal offline/online, bukti bayar, &amp; potong stok bahan otomatis.</small>
      </div>
      <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-receipt"></i> Riwayat Nota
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

    <form action="{{ route('sales.store') }}" method="POST" id="posSaleForm" class="row g-3">
      @csrf

      <div class="col-md-3">
        <label class="form-label">Channel <span class="text-danger">*</span></label>
        <select name="channel" id="channelSelect" class="form-select" required>
          @foreach ($channelOptions as $key => $label)
            <option value="{{ $key }}" {{ old('channel', 'dine_in') === $key ? 'selected' : '' }}>{{ $label }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-3">
        <label class="form-label">No. Meja / Order Luar</label>
        <input type="text" name="reference_code" value="{{ old('reference_code') }}" class="form-control" placeholder="Meja 04 / GF-1029">
      </div>

      <div class="col-md-3">
        <label class="form-label">Nama Pembeli</label>
        <input type="text" name="customer_name" value="{{ old('customer_name') }}" class="form-control" placeholder="Opsional: nama pembeli / pemesan">
      </div>

      <div class="col-md-3">
        <label class="form-label">Metode Bayar <span class="text-danger">*</span></label>
        <select name="payment_method" id="paymentMethod" class="form-select" required>
          @foreach ($paymentOptions as $key => $label)
            <option value="{{ $key }}" {{ old('payment_method', 'qris') === $key ? 'selected' : '' }}>{{ $label }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-3">
        <label class="form-label">No. Bukti Struk / EDC / QRIS</label>
        <input type="text" name="payment_proof" id="paymentProof" value="{{ old('payment_proof') }}" class="form-control" placeholder="Otomatis / No. Slip">
      </div>

      <div class="col-md-4">
        <label class="form-label">Status Bayar <span class="text-danger">*</span></label>
        <select name="payment_status" id="paymentStatus" class="form-select" required>
          @foreach ($statusOptions as $key => $label)
            <option value="{{ $key }}" {{ old('payment_status', 'paid') === $key ? 'selected' : '' }}>{{ $label }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label">Diskon / Promo (Rp)</label>
        <input type="number" step="500" min="0" name="discount_amount" id="discountAmount" value="{{ old('discount_amount', 0) }}" class="form-control">
      </div>

      <div class="col-md-4">
        <label class="form-label">Waktu Transaksi</label>
        <input type="datetime-local" name="sold_at" value="{{ old('sold_at', now()->format('Y-m-d\TH:i')) }}" class="form-control">
      </div>

      <!-- Info QRIS Dinamis -->
      <div class="col-12" id="qrisInfoBanner">
        <div class="alert alert-success py-2 px-3 mb-0 d-flex justify-content-between align-items-center flex-wrap gap-2">
          <div>
            <strong>QRIS Dinamis Eyala Rungkut</strong> — Nominal tagihan otomatis: <strong id="qrisTotalPreview">Rp 0</strong>
          </div>
          <span class="badge bg-success">Siap Konfirmasi Pembayaran</span>
        </div>
      </div>

      <!-- Peringatan Bahan Kurang / Habis Langsung di Kasir -->
      <div class="col-12">
        <div id="posIngredientWarningBox" class="alert alert-danger d-none py-2 px-3 mb-0 small" role="alert">
          <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill"></i> Peringatan Stok Bahan Menu:</div>
          <ul id="posIngredientWarningList" class="mb-0 ps-3"></ul>
        </div>
      </div>

      <div class="col-12">
        <hr>
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
          <div>
            <h6 class="fw-semibold m-0">Daftar Pesanan Menu (Bisa &gt;4 item)</h6>
            <small class="text-muted">Pilih kategori per baris atau ketik nama / kode / kategori menu; bisa tambah catatan di bawah menu.</small>
          </div>
          <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddOrderLine">
            <i class="bi bi-plus-circle"></i> + Tambah Baris Menu
          </button>
        </div>

        <div id="orderLinesContainer" class="d-flex flex-column gap-2">
          @for ($i = 0; $i < 5; $i++)
            @php
              $oldProdId = old("lines.$i.product_id");
              $oldProd = $oldProdId ? $products->firstWhere('id', (int) $oldProdId) : null;
              $oldLabel = $oldProd
                ? (($oldProd->sku ? $oldProd->sku . ' - ' : '') . $oldProd->name . ($oldProd->category ? ' [' . $oldProd->category . ']' : '') . ' - Rp ' . number_format((float) $oldProd->price, 0, ',', '.'))
                : '';
            @endphp
            <div class="pos-order-row border rounded p-2 bg-white" data-row="{{ $i }}">
              <div class="row g-2 align-items-center">
                <div class="col-md-3">
                  <select class="form-select pos-row-category" aria-label="Kategori baris {{ $i + 1 }}">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories ?? collect() as $category)
                      <option value="{{ $category }}">{{ $category }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="col-md-6 position-relative">
                  <input type="hidden" name="lines[{{ $i }}][product_id]" class="pos-product-id" value="{{ $oldProdId }}">
                  <input
                    type="text"
                    class="form-control pos-menu-picker"
                    value="{{ $oldLabel }}"
                    placeholder="Ketik nama, kode, atau kategori menu..."
                    autocomplete="off"
                  >
                  <div class="list-group shadow-sm pos-suggestion-box d-none" style="position: absolute; left: 8px; right: 8px; top: 100%; z-index: 1040; max-height: 240px; overflow-y: auto;"></div>
                </div>
                <div class="col-md-2">
                  <input
                    type="number"
                    min="1"
                    name="lines[{{ $i }}][quantity]"
                    value="{{ old("lines.$i.quantity", $i === 0 ? 1 : '') }}"
                    class="form-control pos-qty-input"
                    data-row="{{ $i }}"
                    placeholder="Jumlah porsi"
                  >
                </div>
                <div class="col-md-1 text-end">
                  @if ($i > 0)
                    <button type="button" class="btn btn-sm btn-outline-danger btn-remove-line" title="Hapus baris">
                      <i class="bi bi-x-lg"></i>
                    </button>
                  @endif
                </div>
              </div>
              <div class="row g-2 align-items-center mt-1">
                <div class="col-md-9">
                  <input
                    type="text"
                    name="lines[{{ $i }}][notes]"
                    value="{{ old("lines.$i.notes") }}"
                    class="form-control form-control-sm pos-line-note"
                    placeholder="Catatan menu (opsional, misal: Saus Blackpepper / Less ice)"
                  >
                </div>
                <div class="col-md-3">
                  <div class="pos-row-stock-note small text-muted"></div>
                </div>
              </div>
            </div>
          @endfor
        </div>
      </div>

      <div class="col-md-4">
        <label class="form-label">Total Tagihan (Setelah Diskon)</label>
        <input type="text" id="totalDisplay" class="form-control fw-bold bg-light" value="Rp 0" readonly>
      </div>

      <div class="col-md-4">
        <label class="form-label">Nominal Dibayar (Rp)</label>
        <input type="number" step="100" min="0" name="paid_amount" id="paidAmount" value="{{ old('paid_amount', 0) }}" class="form-control">
      </div>

      <div class="col-md-4">
        <label class="form-label">Kembalian (Cash)</label>
        <input type="text" id="changeDisplay" class="form-control fw-bold text-success bg-light" value="Rp 0" readonly>
      </div>

      <div class="col-12">
        <label class="form-label">Catatan Pesanan</label>
        <input type="text" name="notes" value="{{ old('notes') }}" class="form-control" placeholder="Opsional: catatan meja / pesanan online">
      </div>

      <div class="col-12 d-flex gap-2">
        <button type="submit" id="btnSubmitSale" class="btn btn-brand">
          <i class="bi bi-check2-circle"></i> Simpan &amp; Cetak Nota
        </button>
        <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary">Lihat Riwayat</a>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const catalog = [
      @foreach ($products as $prod)
        @php
          $meta = $productStockMeta[$prod->id] ?? ['available' => true, 'max_portions' => 999999, 'reason' => null];
          $maxP = (int) ($meta['max_portions'] ?? 999999);
          $stockTag = $maxP <= 0 ? ' [HABIS]' : ($maxP < 999999 ? " [Max {$maxP} porsi]" : '');
          $catLabel = $prod->category ? ' [' . $prod->category . ']' : '';
          $labelText = ($prod->sku ? $prod->sku . ' - ' : '')
            . $prod->name
            . $catLabel
            . ($prod->online_name ? ' (Online: ' . $prod->online_name . ')' : '')
            . $stockTag
            . ' - Rp ' . number_format((float) $prod->price, 0, ',', '.');
          $searchHaystack = strtolower(implode(' ', array_filter([
            $prod->sku ?? '',
            $prod->name ?? '',
            $prod->online_name ?? '',
            $prod->category ?? '',
          ])));
        @endphp
        {
          id: @json((string) $prod->id),
          name: @json($prod->name),
          category: @json($prod->category ?? ''),
          price: @json((float) $prod->price),
          maxPortions: @json($maxP),
          available: @json(!empty($meta['available'])),
          reason: @json($meta['reason'] ?? 'Stok bahan tidak cukup'),
          label: @json($labelText),
          search: @json($searchHaystack)
        },
      @endforeach
    ];

    const categoryOptionsHtml = `<option value="">Semua Kategori</option>@foreach ($categories ?? collect() as $category)<option value="{{ e($category) }}">{{ e($category) }}</option>@endforeach`;
    const catalogById = Object.fromEntries(catalog.map(item => [item.id, item]));

    const container = document.getElementById('orderLinesContainer');
    const addLineBtn = document.getElementById('btnAddOrderLine');
    const methodSelect = document.getElementById('paymentMethod');
    const statusSelect = document.getElementById('paymentStatus');
    const discountInput = document.getElementById('discountAmount');
    const paidInput = document.getElementById('paidAmount');
    const proofInput = document.getElementById('paymentProof');
    const totalDisplay = document.getElementById('totalDisplay');
    const changeDisplay = document.getElementById('changeDisplay');
    const qrisBanner = document.getElementById('qrisInfoBanner');
    const qrisTotalPreview = document.getElementById('qrisTotalPreview');
    const warningBox = document.getElementById('posIngredientWarningBox');
    const warningList = document.getElementById('posIngredientWarningList');

    let lineIndex = container.querySelectorAll('.pos-order-row').length;

    function formatRp(num) {
      return 'Rp ' + Math.round(num).toLocaleString('id-ID');
    }

    function escapeHtml(str) {
      return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
    }

    function getFilteredCatalog(rowEl, queryText) {
      const q = (queryText || '').trim().toLowerCase();
      const selectedCat = rowEl.querySelector('.pos-row-category')?.value || '';

      return catalog.filter(item => {
        const matchCat = !selectedCat || item.category === selectedCat;
        const matchText = !q || item.search.includes(q) || item.label.toLowerCase().includes(q);
        return matchCat && matchText;
      });
    }

    function renderSuggestions(rowEl, openBox = true) {
      const hiddenId = rowEl.querySelector('.pos-product-id');
      const pickerInput = rowEl.querySelector('.pos-menu-picker');
      const boxEl = rowEl.querySelector('.pos-suggestion-box');
      if (!boxEl || !pickerInput || !hiddenId) return;

      const currentItem = hiddenId.value ? catalogById[hiddenId.value] : null;
      if (currentItem && pickerInput.value.trim() !== currentItem.label) {
        hiddenId.value = '';
      }

      const matches = getFilteredCatalog(rowEl, pickerInput.value);

      if (!openBox) {
        boxEl.classList.add('d-none');
        return;
      }

      if (matches.length === 0) {
        boxEl.innerHTML = `<div class="list-group-item small text-muted">Menu tidak ditemukan pada kategori/kata kunci ini.</div>`;
        boxEl.classList.remove('d-none');
        return;
      }

      boxEl.innerHTML = matches.map(item => {
        const badge = !item.available || item.maxPortions <= 0
          ? `<span class="badge bg-danger ms-1">Habis</span>`
          : (item.maxPortions < 999999
              ? `<span class="badge bg-info text-dark ms-1">Max ${item.maxPortions}</span>`
              : '');
        return `
          <button type="button" class="list-group-item list-group-item-action py-2 px-3 small d-flex justify-content-between align-items-center" data-id="${escapeHtml(item.id)}">
            <span>${escapeHtml(item.label)}</span>
            ${badge}
          </button>
        `;
      }).join('');

      boxEl.classList.remove('d-none');
    }

    function closeAllSuggestionBoxes(exceptRow = null) {
      container.querySelectorAll('.pos-order-row').forEach(rowEl => {
        if (exceptRow && rowEl === exceptRow) return;
        rowEl.querySelector('.pos-suggestion-box')?.classList.add('d-none');
      });
    }

    function evaluateStockWarnings() {
      const rows = Array.from(container.querySelectorAll('.pos-order-row'));
      const qtyByProduct = {};

      rows.forEach(rowEl => {
        const prodId = rowEl.querySelector('.pos-product-id')?.value;
        const qty = parseInt(rowEl.querySelector('.pos-qty-input')?.value || '0', 10);
        if (prodId && qty > 0) {
          qtyByProduct[prodId] = (qtyByProduct[prodId] || 0) + qty;
        }
      });

      const warnings = [];

      rows.forEach(rowEl => {
        const prodId = rowEl.querySelector('.pos-product-id')?.value;
        const qtyEl = rowEl.querySelector('.pos-qty-input');
        const noteEl = rowEl.querySelector('.pos-row-stock-note');
        const item = prodId ? catalogById[prodId] : null;

        if (!noteEl) return;

        if (!item) {
          noteEl.textContent = '';
          noteEl.className = 'pos-row-stock-note small text-muted';
          return;
        }

        const rowQty = parseInt(qtyEl?.value || '0', 10);
        const totalQtyForProd = qtyByProduct[prodId] || 0;

        if (!item.available || item.maxPortions <= 0) {
          const msg = `${item.name}: HABIS — ${item.reason}.`;
          noteEl.textContent = msg;
          noteEl.className = 'pos-row-stock-note small text-danger fw-semibold';
          warnings.push(msg);
          return;
        }

        if (item.maxPortions < 999999) {
          if (rowQty > 0 && totalQtyForProd > item.maxPortions) {
            const msg = `${item.name}: Pesanan ${totalQtyForProd} porsi melebihi stok bahan (maksimal ${item.maxPortions} porsi).`;
            noteEl.textContent = msg;
            noteEl.className = 'pos-row-stock-note small text-danger fw-semibold';
            warnings.push(msg);
          } else {
            noteEl.textContent = `Stok bahan cukup: maksimal ${item.maxPortions} porsi.`;
            noteEl.className = 'pos-row-stock-note small text-success';
          }
        } else {
          noteEl.textContent = '';
          noteEl.className = 'pos-row-stock-note small text-muted';
        }
      });

      const uniqueWarnings = [...new Set(warnings)];
      if (warningBox && warningList) {
        if (uniqueWarnings.length > 0) {
          warningList.innerHTML = uniqueWarnings.map(w => `<li>${escapeHtml(w)}</li>`).join('');
          warningBox.classList.remove('d-none');
        } else {
          warningList.innerHTML = '';
          warningBox.classList.add('d-none');
        }
      }
    }

    function recalculate() {
      let subtotal = 0;
      container.querySelectorAll('.pos-order-row').forEach(rowEl => {
        const prodId = rowEl.querySelector('.pos-product-id')?.value;
        const qtyEl = rowEl.querySelector('.pos-qty-input');
        const item = prodId ? catalogById[prodId] : null;
        const qty = parseFloat(qtyEl?.value || 0);
        if (item && qty > 0) {
          subtotal += item.price * qty;
        }
      });

      const discount = Math.max(0, parseFloat(discountInput?.value || 0));
      const total = Math.max(0, subtotal - discount);

      qrisBanner.classList.toggle('d-none', methodSelect.value !== 'qris');
      qrisTotalPreview.textContent = formatRp(total);

      if (!proofInput.value.trim()) {
        proofInput.value = `${methodSelect.value.toUpperCase()}-${Date.now().toString().slice(-6)}`;
      }

      if (methodSelect.value !== 'cash' && statusSelect.value === 'paid') {
        paidInput.value = total;
      }

      const paid = parseFloat(paidInput.value || 0);
      const change = (methodSelect.value === 'cash' && statusSelect.value === 'paid') ? Math.max(0, paid - total) : 0;

      totalDisplay.value = formatRp(total);
      changeDisplay.value = formatRp(change);
      evaluateStockWarnings();
    }

    function bindRow(rowEl) {
      const catSelect = rowEl.querySelector('.pos-row-category');
      const pickerInput = rowEl.querySelector('.pos-menu-picker');
      const hiddenId = rowEl.querySelector('.pos-product-id');
      const boxEl = rowEl.querySelector('.pos-suggestion-box');
      const qtyEl = rowEl.querySelector('.pos-qty-input');

      catSelect?.addEventListener('change', () => {
        const selectedCat = catSelect.value;
        const currentItem = hiddenId?.value ? catalogById[hiddenId.value] : null;

        if (currentItem && selectedCat && currentItem.category !== selectedCat) {
          hiddenId.value = '';
          pickerInput.value = '';
        }

        closeAllSuggestionBoxes(rowEl);
        renderSuggestions(rowEl, true);
        recalculate();
      });

      pickerInput?.addEventListener('focus', () => {
        closeAllSuggestionBoxes(rowEl);
        renderSuggestions(rowEl, true);
      });

      pickerInput?.addEventListener('input', () => {
        renderSuggestions(rowEl, true);
        recalculate();
      });

      boxEl?.addEventListener('click', (e) => {
        const btn = e.target.closest('button[data-id]');
        if (!btn) return;
        const chosen = catalogById[btn.dataset.id];
        if (!chosen) return;

        hiddenId.value = chosen.id;
        pickerInput.value = chosen.label;
        if (catSelect && chosen.category && !catSelect.value) {
          catSelect.value = chosen.category;
        }
        if (!qtyEl.value || parseInt(qtyEl.value, 10) < 1) {
          qtyEl.value = 1;
        }
        boxEl.classList.add('d-none');
        recalculate();
      });

      qtyEl?.addEventListener('input', recalculate);

      rowEl.querySelector('.btn-remove-line')?.addEventListener('click', () => {
        rowEl.remove();
        recalculate();
      });
    }

    document.addEventListener('click', function (e) {
      if (!e.target.closest('.pos-order-row')) {
        closeAllSuggestionBoxes();
      }
    });

    addLineBtn.addEventListener('click', function () {
      const idx = lineIndex++;
      const rowEl = document.createElement('div');
      rowEl.className = 'pos-order-row border rounded p-2 bg-white';
      rowEl.dataset.row = idx;
      rowEl.innerHTML = `
        <div class="row g-2 align-items-center">
          <div class="col-md-3">
            <select class="form-select pos-row-category" aria-label="Kategori baris ${idx + 1}">
              ${categoryOptionsHtml}
            </select>
          </div>
          <div class="col-md-6 position-relative">
            <input type="hidden" name="lines[${idx}][product_id]" class="pos-product-id" value="">
            <input
              type="text"
              class="form-control pos-menu-picker"
              placeholder="Ketik nama, kode, atau kategori menu..."
              autocomplete="off"
            >
            <div class="list-group shadow-sm pos-suggestion-box d-none" style="position: absolute; left: 8px; right: 8px; top: 100%; z-index: 1040; max-height: 240px; overflow-y: auto;"></div>
          </div>
          <div class="col-md-2">
            <input
              type="number"
              min="1"
              name="lines[${idx}][quantity]"
              class="form-control pos-qty-input"
              data-row="${idx}"
              placeholder="Jumlah porsi"
            >
          </div>
          <div class="col-md-1 text-end">
            <button type="button" class="btn btn-sm btn-outline-danger btn-remove-line" title="Hapus baris">
              <i class="bi bi-x-lg"></i>
            </button>
          </div>
        </div>
        <div class="row g-2 align-items-center mt-1">
          <div class="col-md-9">
            <input
              type="text"
              name="lines[${idx}][notes]"
              class="form-control form-control-sm pos-line-note"
              placeholder="Catatan menu (opsional, misal: Saus Blackpepper / Less ice)"
            >
          </div>
          <div class="col-md-3">
            <div class="pos-row-stock-note small text-muted"></div>
          </div>
        </div>
      `;
      container.appendChild(rowEl);
      bindRow(rowEl);
      rowEl.querySelector('.pos-row-category')?.focus();
    });

    container.querySelectorAll('.pos-order-row').forEach(bindRow);

    [methodSelect, statusSelect, discountInput, paidInput].forEach(el => el?.addEventListener('input', recalculate));
    methodSelect?.addEventListener('change', () => {
      proofInput.value = `${methodSelect.value.toUpperCase()}-${Date.now().toString().slice(-6)}`;
      recalculate();
    });

    recalculate();
  });
</script>
@endpush