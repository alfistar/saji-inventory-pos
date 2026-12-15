@extends('layout.app')

@section('page_title', 'Rekap Harian Kasir')

@section('content')
<div class="row g-3">
  <div class="col-12 d-print-none">
    <div class="card">
      <div class="card-body pt-4">
        <form method="GET" action="{{ route('sales.daily-report') }}" class="row g-2 align-items-end">
          <div class="col-md-4">
            <label class="form-label small">Tanggal Rekap</label>
            <input type="date" name="date" value="{{ $date }}" class="form-control form-control-sm">
          </div>
          <div class="col-md-8 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-brand">Tampilkan Rekap</button>
            <button type="button" onclick="window.print()" class="btn btn-sm btn-outline-secondary">
              <i class="bi bi-printer"></i> Cetak Rekap Shift
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card info-card">
      <div class="card-body">
        <h5 class="card-title">Total Lunas Hari Ini</h5>
        <h6>Rp {{ number_format($summary['gross_sales'], 0, ',', '.') }}</h6>
        <small class="text-muted">{{ $summary['paid_transactions'] }} nota lunas</small>
      </div>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card info-card">
      <div class="card-body">
        <h5 class="card-title">Setoran Tunai (Cash)</h5>
        <h6>Rp {{ number_format($summary['cash_total'], 0, ',', '.') }}</h6>
        <small class="text-muted">Uang fisik di laci kasir</small>
      </div>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card info-card">
      <div class="card-body">
        <h5 class="card-title">Non-Tunai</h5>
        <h6>Rp {{ number_format($summary['non_cash_total'], 0, ',', '.') }}</h6>
        <small class="text-muted">QRIS / Transfer / Online</small>
      </div>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card info-card">
      <div class="card-body">
        <h5 class="card-title">Status Nota</h5>
        <div class="small">Belum Lunas: <strong>{{ $summary['unpaid_transactions'] }}</strong></div>
        <div class="small">Batal / Void: <strong>{{ $summary['cancelled_transactions'] }}</strong></div>
      </div>
    </div>
  </div>

  <div class="col-md-5">
    <div class="card">
      <div class="card-body pt-4">
        <h5 class="card-title p-0 mb-3">Ringkasan per Metode Pembayaran</h5>
        <div class="table-responsive">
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
      </div>
    </div>
  </div>

  <div class="col-md-7">
    <div class="card">
      <div class="card-body pt-4">
        <h5 class="card-title p-0 mb-3">Daftar Transaksi ({{ \Carbon\Carbon::parse($date)->format('d/m/Y') }})</h5>
        <div class="table-responsive">
          <table class="table table-sm table-hover align-middle mb-0">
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
    </div>
  </div>
</div>
@endsection