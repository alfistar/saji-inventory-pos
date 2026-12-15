@extends('layout.app')

@section('page_title', 'Rekap Harian Kasir')

@push('styles')
<style>
  .sheet-paper {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    padding: 28px 32px;
    color: #0f172a;
  }
  .sheet-title {
    font-size: 1.25rem;
    font-weight: 700;
    margin: 0;
  }
  .sheet-section-title {
    font-size: 0.85rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #475569;
    margin-bottom: 10px;
    padding-bottom: 4px;
    border-bottom: 1px solid #e2e8f0;
  }
  .kpi-strip {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    border-top: 1px solid #cbd5e1;
    border-bottom: 1px solid #cbd5e1;
    margin: 18px 0 22px;
  }
  .kpi-cell {
    padding: 12px 14px;
    border-right: 1px solid #e2e8f0;
  }
  .kpi-cell:last-child {
    border-right: 0;
  }
  .kpi-label {
    font-size: 0.75rem;
    color: #64748b;
    margin-bottom: 4px;
  }
  .kpi-value {
    font-size: 1.1rem;
    font-weight: 700;
  }
  @media (max-width: 768px) {
    .sheet-paper { padding: 18px; }
    .kpi-strip { grid-template-columns: repeat(2, 1fr); }
  }
  @media print {
    .d-print-none,
    #header,
    #sidebar,
    .footer,
    .pagetitle,
    .breadcrumb,
    .back-to-top {
      display: none !important;
    }
    #main.main,
    .section {
      margin: 0 !important;
      padding: 0 !important;
      background: #ffffff !important;
    }
    .sheet-paper {
      border: 0 !important;
      padding: 0 !important;
    }
    thead {
      display: table-header-group;
    }
    tr {
      break-inside: avoid;
      page-break-inside: avoid;
    }
  }
</style>
@endpush

@section('content')
@if (session('success'))
  <div class="alert alert-success d-print-none">{{ session('success') }}</div>
@endif

<div class="sheet-paper">
  <!-- Header Lembaran -->
  <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 pb-3 border-bottom">
    <div>
      <div class="small text-uppercase fw-semibold text-muted">Eyala &bull; Lembar Tutup Kasir</div>
      <h1 class="sheet-title">Rekap Harian &amp; Setoran Kasir</h1>
      <div class="small text-muted mt-1">
        Tanggal: <strong>{{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}</strong>
        &bull; Kasir: <strong>{{ Auth::user()->name }}</strong>
      </div>
    </div>
    <div class="text-md-end small">
      @if ($closing)
        <span class="badge bg-success">Sudah Tutup Toko ({{ optional($closing->closed_at)->format('H:i') }} WIB)</span>
      @else
        <span class="badge bg-secondary">Belum Tutup Toko</span>
      @endif
    </div>
  </div>

  <!-- Filter & Cetak -->
  <form method="GET" action="{{ route('sales.daily-report') }}" class="row g-2 align-items-end my-3 d-print-none">
    <div class="col-md-4">
      <label class="form-label small mb-1">Tanggal Rekap</label>
      <input type="date" name="date" value="{{ $date }}" class="form-control form-control-sm">
    </div>
    <div class="col-md-8 d-flex flex-wrap gap-2">
      <button type="submit" class="btn btn-sm btn-brand">Tampilkan Rekap</button>
      <button type="button" onclick="window.print()" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-printer"></i> Cetak Rekap Shift
      </button>
    </div>
  </form>

  <!-- Ringkasan Angka -->
  <div class="kpi-strip">
    <div class="kpi-cell">
      <div class="kpi-label">Total Lunas</div>
      <div class="kpi-value">Rp {{ number_format($summary['gross_sales'], 0, ',', '.') }}</div>
      <div class="small text-muted">{{ $summary['paid_transactions'] }} nota lunas</div>
    </div>
    <div class="kpi-cell">
      <div class="kpi-label">Setoran Tunai (Cash)</div>
      <div class="kpi-value">Rp {{ number_format($summary['cash_total'], 0, ',', '.') }}</div>
      <div class="small text-muted">Uang fisik di laci</div>
    </div>
    <div class="kpi-cell">
      <div class="kpi-label">Non-Tunai</div>
      <div class="kpi-value">Rp {{ number_format($summary['non_cash_total'], 0, ',', '.') }}</div>
      <div class="small text-muted">QRIS / Transfer / Online</div>
    </div>
    <div class="kpi-cell">
      <div class="kpi-label">Status Nota</div>
      <div class="small">Belum Lunas: <strong>{{ $summary['unpaid_transactions'] }}</strong></div>
      <div class="small">Batal / Void: <strong>{{ $summary['cancelled_transactions'] }}</strong></div>
    </div>
  </div>

  <!-- Form Tutup Toko / Kirim ke Laporan Owner & Supervisor -->
  <div class="mb-4">
    <div class="sheet-section-title">Tutup Toko &amp; Kirim ke Laporan Owner / Supervisor</div>
    <form action="{{ route('sales.daily-report.close') }}" method="POST" class="row g-2 align-items-end d-print-none">
      @csrf
      <input type="hidden" name="date" value="{{ $date }}">
      <div class="col-md-3">
        <label class="form-label small mb-1">Uang Cash Fisik Terhitung (Rp)</label>
        <input type="number" name="physical_cash" min="0" step="100"
          value="{{ old('physical_cash', $closing?->physical_cash) }}"
          class="form-control form-control-sm" placeholder="Contoh: 150000">
      </div>
      <div class="col-md-6">
        <label class="form-label small mb-1">Catatan Tutup Toko / Setoran</label>
        <input type="text" name="notes"
          value="{{ old('notes', $closing?->notes) }}"
          class="form-control form-control-sm" placeholder="Catatan setoran tunai / kondisi shift">
      </div>
      <div class="col-md-3">
        <button type="submit" class="btn btn-sm btn-success w-100">
          <i class="bi bi-send-check"></i> {{ $closing ? 'Update Tutup Toko' : 'Tutup Toko & Kirim Laporan' }}
        </button>
      </div>
    </form>

    @if ($closing)
      <div class="small text-muted mt-2">
        Tercatat dikirim ke Laporan pada <strong>{{ optional($closing->closed_at)->format('d/m/Y H:i') }} WIB</strong>
        @if ($closing->physical_cash !== null)
          &bull; Cash Fisik: <strong>Rp {{ number_format((float) $closing->physical_cash, 0, ',', '.') }}</strong>
          (Selisih: <strong>Rp {{ number_format((float) $closing->cash_diff, 0, ',', '.') }}</strong>)
        @endif
        @if ($closing->notes)
          &bull; Catatan: <em>{{ $closing->notes }}</em>
        @endif
      </div>
    @endif
  </div>

  <!-- Rincian Metode & Daftar Transaksi -->
  <div class="row g-4">
    <div class="col-md-5">
      <div class="sheet-section-title">Ringkasan per Metode Pembayaran</div>
      <table class="table table-sm table-bordered align-middle mb-0">
        <thead>
          <tr>
            <th>Metode</th>
            <th class="text-center">Nota Lunas</th>
            <th class="text-end">Nominal</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($paymentBreakdown as $row)
            <tr>
              <td>{{ $row['label'] }}</td>
              <td class="text-center">{{ $row['count'] }}</td>
              <td class="text-end">Rp {{ number_format($row['amount'], 0, ',', '.') }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="col-md-7">
      <div class="sheet-section-title">Daftar Transaksi ({{ \Carbon\Carbon::parse($date)->format('d/m/Y') }})</div>
      <table class="table table-sm table-bordered align-middle mb-0">
        <thead>
          <tr>
            <th>No. Nota</th>
            <th>Jam</th>
            <th>Metode</th>
            <th>Status</th>
            <th class="text-end">Total</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($sales as $sale)
            <tr>
              <td><code>{{ $sale->invoice_number }}</code></td>
              <td>{{ optional($sale->sold_at)->format('H:i') }}</td>
              <td>{{ $sale->payment_method_label }}</td>
              <td>{{ $sale->payment_status_label }}</td>
              <td class="text-end fw-semibold">Rp {{ number_format((float) $sale->total_amount, 0, ',', '.') }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center text-muted py-3">Belum ada transaksi pada tanggal ini.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <!-- Blok Tanda Tangan -->
  <div class="row text-center g-4 mt-4 pt-2">
    <div class="col-6">
      <div class="small text-muted mb-5">Diserahkan Oleh (Kasir)</div>
      <div class="fw-semibold border-top pt-1 mx-4">{{ Auth::user()->name }}</div>
    </div>
    <div class="col-6">
      <div class="small text-muted mb-5">Diterima &amp; Diperiksa Oleh</div>
      <div class="fw-semibold border-top pt-1 mx-4">Supervisor</div>
    </div>
  </div>
</div>
@endsection