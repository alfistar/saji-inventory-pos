{{-- resources/views/sales/show.blade.php --}}
@extends('layout.app')

@section('page_title', 'Nota Penjualan ' . $sale->invoice_number)

@push('styles')
<style>
  .thermal-nota.nota-58 { max-width: 240px; margin: 0 auto; font-family: "Courier New", monospace; font-size: 12px; }
  .thermal-nota.nota-80 { max-width: 320px; margin: 0 auto; font-family: "Courier New", monospace; font-size: 12px; }
  @media print {
    .d-print-none, .sidebar, .header, .footer { display: none !important; }
    .thermal-nota { max-width: 100% !important; width: 100% !important; }
  }
</style>
@endpush

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-body pt-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 border-bottom pb-3 mb-3 d-print-none">
          <div class="btn-group btn-group-sm" role="group">
            <button type="button" class="btn btn-outline-dark active" id="btnPaper58">Nota 58mm</button>
            <button type="button" class="btn btn-outline-dark" id="btnPaper80">Nota 80mm</button>
          </div>
          <div class="d-flex gap-2">
            <button type="button" onclick="window.print()" class="btn btn-sm btn-brand">
              <i class="bi bi-printer"></i> Cetak Nota
            </button>
            <a href="{{ route('sales.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
          </div>
        </div>

        <div id="thermalNotaBox" class="thermal-nota nota-58 border p-3 rounded bg-white">
          <div class="text-center border-bottom pb-2 mb-2">
            <strong>EYALA CABANG RUNGKUT</strong><br>
            <span class="text-muted">SAJI POS &amp; Inventori</span>
          </div>
          <div class="small">
            <div>No. Nota: <strong>{{ $sale->invoice_number }}</strong></div>
            <div>Tanggal: {{ optional($sale->sold_at)->format('d/m/Y H:i') }}</div>
            <div>Channel: {{ $sale->channel_label }} {{ $sale->reference_code ? '(' . $sale->reference_code . ')' : '' }}</div>
            <div>Bayar: {{ $sale->payment_method_label }} | {{ $sale->payment_status_label }}</div>
            <div>Bukti: <code>{{ $sale->payment_proof ?? '-' }}</code></div>
            @if ($sale->customer_name)
              <div>Pembeli: <strong>{{ $sale->customer_name }}</strong></div>
            @endif
          </div>

          <hr class="my-2">

          @foreach ($sale->items as $row)
            <div class="d-flex justify-content-between small">
              <span>{{ rtrim(rtrim(number_format((float) $row->quantity, 2, '.', ''), '0'), '.') }}x {{ $row->item_name }}</span>
              <span>Rp {{ number_format((float) $row->subtotal, 0, ',', '.') }}</span>
            </div>
          @endforeach

          <hr class="my-2">

          <div class="small">
            @if ((float) $sale->discount_amount > 0)
              <div class="d-flex justify-content-between">
                <span>Diskon</span>
                <span>-Rp {{ number_format((float) $sale->discount_amount, 0, ',', '.') }}</span>
              </div>
            @endif
            <div class="d-flex justify-content-between fw-bold">
              <span>TOTAL</span>
              <span>Rp {{ number_format((float) $sale->total_amount, 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between">
              <span>Dibayar</span>
              <span>Rp {{ number_format((float) $sale->paid_amount, 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between text-success fw-semibold">
              <span>Kembalian</span>
              <span>Rp {{ number_format((float) $sale->change_amount, 0, ',', '.') }}</span>
            </div>
          </div>
        </div>

        <!-- Tindakan Void / Refund / Kompensasi / Koreksi -->
        <form action="{{ route('sales.payment-status', $sale) }}" method="POST" class="row g-2 mt-4 pt-3 border-top d-print-none">
          @csrf
          @method('PATCH')
          <div class="col-12"><h6 class="fw-semibold mb-1">Tindakan Koreksi / Void / Refund / Kompensasi</h6></div>
          <div class="col-md-3">
            <select name="action_type" class="form-select form-select-sm">
              <option value="status">Update Status</option>
              <option value="void">Void (Balik Stok)</option>
              <option value="refund">Refund</option>
              <option value="compensation">Kompensasi</option>
              <option value="method_correction">Koreksi Metode</option>
            </select>
          </div>
          <div class="col-md-3">
            <select name="payment_status" class="form-select form-select-sm">
              @foreach ($statusOptions as $key => $label)
                <option value="{{ $key }}" {{ $sale->payment_status === $key ? 'selected' : '' }}>{{ $label }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-3">
            <select name="payment_method" class="form-select form-select-sm">
              @foreach ($paymentOptions as $key => $label)
                <option value="{{ $key }}" {{ $sale->payment_method === $key ? 'selected' : '' }}>{{ $label }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-3">
            <input type="text" name="payment_proof" value="{{ $sale->payment_proof }}" class="form-control form-control-sm" placeholder="No. Bukti / Slip">
          </div>
          <div class="col-md-3">
            <input type="number" step="100" min="0" name="action_amount" class="form-control form-control-sm" placeholder="Nilai Refund/Komp (Rp)">
          </div>
          <div class="col-md-6">
            <input type="text" name="reason" class="form-control form-control-sm" placeholder="Alasan tindakan / memo audit" required>
          </div>
          <div class="col-md-3">
            <button type="submit" class="btn btn-sm btn-outline-primary w-100">Simpan Tindakan</button>
          </div>
        </form>

        @if ($sale->actionLogs->isNotEmpty())
          <div class="mt-4 pt-3 border-top d-print-none small">
            <h6 class="fw-semibold">Riwayat Audit Tindakan</h6>
            <ul class="mb-0">
              @foreach ($sale->actionLogs as $log)
                <li>
                  <strong>{{ strtoupper($log->action) }}</strong> ({{ optional($log->acted_at)->format('d/m/Y H:i') }}) —
                  {{ $log->reason }}
                  @if ($log->proof_code) [Bukti: <code>{{ $log->proof_code }}</code>] @endif
                  @if ((float) $log->amount > 0) [Rp {{ number_format((float) $log->amount, 0, ',', '.') }}] @endif
                </li>
              @endforeach
            </ul>
          </div>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const box = document.getElementById('thermalNotaBox');
    const b58 = document.getElementById('btnPaper58');
    const b80 = document.getElementById('btnPaper80');
    b58?.addEventListener('click', () => {
      box.className = 'thermal-nota nota-58 border p-3 rounded bg-white';
      b58.classList.add('active'); b80.classList.remove('active');
    });
    b80?.addEventListener('click', () => {
      box.className = 'thermal-nota nota-80 border p-3 rounded bg-white';
      b80.classList.add('active'); b58.classList.remove('active');
    });
  });
</script>
@endpush