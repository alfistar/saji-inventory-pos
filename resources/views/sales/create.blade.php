{{-- resources/views/sales/create.blade.php --}}
@extends('layout.app')

@section('page_title', 'Kasir Penjualan')

@section('content')
<div class="card">
  <div class="card-body pt-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <div>
        <h5 class="card-title p-0 m-0">Form Transaksi Kasir</h5>
        <small class="text-muted">Input pesanan offline/online, hitung kembalian otomatis &amp; potong stok bahan sesuai komposisi.</small>
      </div>
      <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-receipt"></i> Riwayat Nota
      </a>
    </div>

    <form action="{{ route('sales.store') }}" method="POST" id="posSaleForm" class="row g-3">
      @csrf

      <div class="col-md-3">
        <label class="form-label">Channel <span class="text-danger">*</span></label>
        <select name="channel" class="form-select" required>
          @foreach ($channelOptions as $key => $label)
            <option value="{{ $key }}" {{ old('channel', 'offline') === $key ? 'selected' : '' }}>{{ $label }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-3">
        <label class="form-label">Metode Bayar <span class="text-danger">*</span></label>
        <select name="payment_method" id="paymentMethod" class="form-select" required>
          @foreach ($paymentOptions as $key => $label)
            <option value="{{ $key }}" {{ old('payment_method', 'cash') === $key ? 'selected' : '' }}>{{ $label }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-3">
        <label class="form-label">Status Bayar <span class="text-danger">*</span></label>
        <select name="payment_status" id="paymentStatus" class="form-select" required>
          @foreach ($statusOptions as $key => $label)
            <option value="{{ $key }}" {{ old('payment_status', 'paid') === $key ? 'selected' : '' }}>{{ $label }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-3">
        <label class="form-label">Waktu Transaksi</label>
        <input type="datetime-local" name="sold_at" value="{{ old('sold_at', now()->format('Y-m-d\TH:i')) }}" class="form-control">
      </div>

      <div class="col-12"><hr><h6 class="fw-semibold">Daftar Pesanan Menu</h6></div>

      <!-- 4 baris item menu agar kasir bisa input beberapa menu sekaligus -->
      @for ($i = 0; $i < 4; $i++)
        <div class="col-md-8">
          <select name="lines[{{ $i }}][product_id]" class="form-select pos-product-select" data-row="{{ $i }}">
            <option value="">-- Pilih Menu --</option>
            @foreach ($products as $prod)
              <option value="{{ $prod->id }}" data-price="{{ (float) $prod->price }}" {{ old("lines.$i.product_id") == $prod->id ? 'selected' : '' }}>
                {{ $prod->name }} ({{ $prod->sku }}) - Rp {{ number_format((float) $prod->price, 0, ',', '.') }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <input type="number" min="1" name="lines[{{ $i }}][quantity]" value="{{ old("lines.$i.quantity", $i === 0 ? 1 : '') }}" class="form-control pos-qty-input" data-row="{{ $i }}" placeholder="Jumlah porsi">
        </div>
      @endfor

      <div class="col-md-4">
        <label class="form-label">Total Tagihan</label>
        <input type="text" id="totalDisplay" class="form-control fw-bold bg-light" value="Rp 0" readonly>
      </div>

      <div class="col-md-4">
        <label class="form-label">Nominal Dibayar (Rp)</label>
        <input type="number" step="100" min="0" name="paid_amount" id="paidAmount" value="{{ old('paid_amount', 0) }}" class="form-control">
      </div>

      <div class="col-md-4">
        <label class="form-label">Kembalian</label>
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
  // Hitung total belanja & kembalian secara real-time di halaman kasir
  document.addEventListener('DOMContentLoaded', function () {
    const methodSelect = document.getElementById('paymentMethod');
    const statusSelect = document.getElementById('paymentStatus');
    const paidInput = document.getElementById('paidAmount');
    const totalDisplay = document.getElementById('totalDisplay');
    const changeDisplay = document.getElementById('changeDisplay');

    function formatRp(num) {
      return 'Rp ' + Math.round(num).toLocaleString('id-ID');
    }

    function recalculate() {
      let total = 0;
      for (let i = 0; i < 4; i++) {
        const sel = document.querySelector(`.pos-product-select[data-row="${i}"]`);
        const qtyEl = document.querySelector(`.pos-qty-input[data-row="${i}"]`);
        const price = parseFloat(sel?.selectedOptions?.[0]?.dataset?.price || 0);
        const qty = parseFloat(qtyEl?.value || 0);
        if (sel?.value && qty > 0) {
          total += price * qty;
        }
      }

      if (methodSelect.value === 'qris' && statusSelect.value === 'paid') {
        paidInput.value = total;
      }

      const paid = parseFloat(paidInput.value || 0);
      const change = statusSelect.value === 'paid' ? Math.max(0, paid - total) : 0;

      totalDisplay.value = formatRp(total);
      changeDisplay.value = formatRp(change);
    }

    document.querySelectorAll('.pos-product-select, .pos-qty-input').forEach(el => {
      el.addEventListener('change', recalculate);
      el.addEventListener('input', recalculate);
    });
    methodSelect.addEventListener('change', recalculate);
    statusSelect.addEventListener('change', recalculate);
    paidInput.addEventListener('input', recalculate);
    recalculate();
  });
</script>
@endpush