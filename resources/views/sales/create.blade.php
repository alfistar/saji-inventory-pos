{{-- resources/views/sales/create.blade.php --}}
@extends('layout.app')

@section('page_title', 'Kasir Penjualan')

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

      <div class="col-12">
        <hr>
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
          <div>
            <h6 class="fw-semibold m-0">Daftar Pesanan Menu (Bisa &gt;4 item)</h6>
            <small class="text-muted">Ketik nama atau SKU menu untuk memfilter pilihan menu di baris tersebut.</small>
          </div>
          <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddOrderLine">
            <i class="bi bi-plus-circle"></i> + Tambah Baris Menu
          </button>
        </div>

        <div id="orderLinesContainer" class="d-flex flex-column gap-2">
          @for ($i = 0; $i < 5; $i++)
            <div class="row g-2 align-items-center pos-order-row" data-row="{{ $i }}">
              <div class="col-md-3">
                <input
                  type="text"
                  class="form-control pos-menu-search"
                  placeholder="Ketik SKU / nama menu..."
                  autocomplete="off"
                >
              </div>
              <div class="col-md-6">
                <select name="lines[{{ $i }}][product_id]" class="form-select pos-product-select" data-row="{{ $i }}">
                  <option value="">-- Pilih Menu --</option>
                  @foreach ($products as $prod)
                    @php
                      $labelText = ($prod->sku ? $prod->sku . ' - ' : '') . $prod->name . ($prod->online_name ? ' (Online: ' . $prod->online_name . ')' : '') . ' - Rp ' . number_format((float) $prod->price, 0, ',', '.');
                    @endphp
                    <option
                      value="{{ $prod->id }}"
                      data-price="{{ (float) $prod->price }}"
                      data-search="{{ strtolower(($prod->sku ?? '') . ' ' . $prod->name . ' ' . ($prod->online_name ?? '')) }}"
                      {{ (string) old("lines.$i.product_id") === (string) $prod->id ? 'selected' : '' }}
                    >
                      {{ $labelText }}
                    </option>
                  @endforeach
                </select>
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

    const productOptionsHtml = `@foreach ($products as $prod)@php $labelText = ($prod->sku ? $prod->sku . ' - ' : '') . $prod->name . ($prod->online_name ? ' (Online: ' . $prod->online_name . ')' : '') . ' - Rp ' . number_format((float) $prod->price, 0, ',', '.'); @endphp<option value="{{ $prod->id }}" data-price="{{ (float) $prod->price }}" data-search="{{ strtolower(($prod->sku ?? '') . ' ' . $prod->name . ' ' . ($prod->online_name ?? '')) }}">{{ $labelText }}</option>@endforeach`;
    let lineIndex = container.querySelectorAll('.pos-order-row').length;

    function formatRp(num) {
      return 'Rp ' + Math.round(num).toLocaleString('id-ID');
    }

    function filterRowOptions(rowEl) {
      const searchEl = rowEl.querySelector('.pos-menu-search');
      const selEl = rowEl.querySelector('.pos-product-select');
      if (!selEl) return;

      const q = (searchEl?.value || '').trim().toLowerCase();
      let firstMatch = null;

      Array.from(selEl.options).forEach((opt, idx) => {
        if (idx === 0) {
          opt.disabled = false;
          opt.hidden = false;
          return;
        }
        const hay = opt.dataset.search || opt.textContent.toLowerCase();
        const isMatch = !q || hay.includes(q);
        opt.hidden = !isMatch;
        opt.disabled = !isMatch;
        if (isMatch && !firstMatch) firstMatch = opt;
      });

      if (q && firstMatch && (!selEl.value || selEl.selectedOptions[0]?.disabled)) {
        selEl.value = firstMatch.value;
      }
      recalculate();
    }

    function recalculate() {
      let subtotal = 0;
      container.querySelectorAll('.pos-order-row').forEach(rowEl => {
        const sel = rowEl.querySelector('.pos-product-select');
        const qtyEl = rowEl.querySelector('.pos-qty-input');
        const price = parseFloat(sel?.selectedOptions?.[0]?.dataset?.price || 0);
        const qty = parseFloat(qtyEl?.value || 0);
        if (sel?.value && qty > 0) subtotal += price * qty;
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
    }

    function bindRow(rowEl) {
      rowEl.querySelector('.pos-menu-search')?.addEventListener('input', () => filterRowOptions(rowEl));
      rowEl.querySelector('.pos-product-select')?.addEventListener('change', recalculate);
      rowEl.querySelector('.pos-qty-input')?.addEventListener('input', recalculate);
      rowEl.querySelector('.btn-remove-line')?.addEventListener('click', () => {
        rowEl.remove();
        recalculate();
      });
    }

    addLineBtn.addEventListener('click', function () {
      const idx = lineIndex++;
      const rowEl = document.createElement('div');
      rowEl.className = 'row g-2 align-items-center pos-order-row';
      rowEl.dataset.row = idx;
      rowEl.innerHTML = `
        <div class="col-md-3">
          <input type="text" class="form-control pos-menu-search" placeholder="Ketik SKU / nama menu..." autocomplete="off">
        </div>
        <div class="col-md-6">
          <select name="lines[${idx}][product_id]" class="form-select pos-product-select" data-row="${idx}">
            <option value="">-- Pilih Menu --</option>${productOptionsHtml}
          </select>
        </div>
        <div class="col-md-2">
          <input type="number" min="1" name="lines[${idx}][quantity]" class="form-control pos-qty-input" data-row="${idx}" placeholder="Jumlah porsi">
        </div>
        <div class="col-md-1 text-end">
          <button type="button" class="btn btn-sm btn-outline-danger btn-remove-line" title="Hapus baris">
            <i class="bi bi-x-lg"></i>
          </button>
        </div>
      `;
      container.appendChild(rowEl);
      bindRow(rowEl);
      rowEl.querySelector('.pos-menu-search')?.focus();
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