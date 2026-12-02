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
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h6 class="fw-semibold m-0">Daftar Pesanan Menu (Bisa &gt;4 item)</h6>
          <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddOrderLine">+ Tambah Baris Menu</button>
        </div>

        <div id="orderLinesContainer" class="row g-2">
          @for ($i = 0; $i < 5; $i++)
            <div class="col-md-8">
              <select name="lines[{{ $i }}][product_id]" class="form-select pos-product-select" data-row="{{ $i }}">
                <option value="">-- Pilih Menu --</option>
                @foreach ($products as $prod)
                  <option value="{{ $prod->id }}" data-price="{{ (float) $prod->price }}" data-online-name="{{ $prod->online_name ?? $prod->name }}">
                    {{ $prod->name }} {{ $prod->online_name ? '(Online: ' . $prod->online_name . ')' : '' }} - Rp {{ number_format((float) $prod->price, 0, ',', '.') }}
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4">
              <input type="number" min="1" name="lines[{{ $i }}][quantity]" value="{{ $i === 0 ? 1 : '' }}" class="form-control pos-qty-input" data-row="{{ $i }}" placeholder="Jumlah porsi">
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
        <button type="submit" class="btn btn-brand">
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

    const productOptionsHtml = `@foreach ($products as $prod)<option value="{{ $prod->id }}" data-price="{{ (float) $prod->price }}">{{ $prod->name }} {{ $prod->online_name ? '(Online: ' . $prod->online_name . ')' : '' }} - Rp {{ number_format((float) $prod->price, 0, ',', '.') }}</option>@endforeach`;
    let lineIndex = container.querySelectorAll('.pos-product-select').length;

    function formatRp(num) {
      return 'Rp ' + Math.round(num).toLocaleString('id-ID');
    }

    function recalculate() {
      let subtotal = 0;
      container.querySelectorAll('.pos-product-select').forEach(sel => {
        const row = sel.dataset.row;
        const qtyEl = container.querySelector(`.pos-qty-input[data-row="${row}"]`);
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

    addLineBtn.addEventListener('click', function () {
      const idx = lineIndex++;
      const selCol = document.createElement('div');
      selCol.className = 'col-md-8';
      selCol.innerHTML = `<select name="lines[${idx}][product_id]" class="form-select pos-product-select" data-row="${idx}"><option value="">-- Pilih Menu --</option>${productOptionsHtml}</select>`;

      const qtyCol = document.createElement('div');
      qtyCol.className = 'col-md-4';
      qtyCol.innerHTML = `<input type="number" min="1" name="lines[${idx}][quantity]" class="form-control pos-qty-input" data-row="${idx}" placeholder="Jumlah porsi">`;

      container.appendChild(selCol);
      container.appendChild(qtyCol);
      selCol.querySelector('select').addEventListener('change', recalculate);
      qtyCol.querySelector('input').addEventListener('input', recalculate);
    });

    container.querySelectorAll('.pos-product-select, .pos-qty-input').forEach(el => {
      el.addEventListener('change', recalculate);
      el.addEventListener('input', recalculate);
    });
    [methodSelect, statusSelect, discountInput, paidInput].forEach(el => el?.addEventListener('input', recalculate));
    methodSelect?.addEventListener('change', () => {
      proofInput.value = `${methodSelect.value.toUpperCase()}-${Date.now().toString().slice(-6)}`;
      recalculate();
    });

    recalculate();
  });
</script>
@endpush