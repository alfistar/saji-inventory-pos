@extends('layout.app')

@section('page_title', 'Laporan Operasional & Keuangan')

@push('styles')
<style>
  .report-paper {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    padding: 28px 32px;
    color: #0f172a;
  }
  .report-section-title {
    font-size: 0.85rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #475569;
    margin-bottom: 10px;
    padding-bottom: 4px;
    border-bottom: 1px solid #e2e8f0;
  }
  .kpi-grid-4 {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    border-top: 1px solid #cbd5e1;
    border-bottom: 1px solid #cbd5e1;
    margin: 18px 0 24px;
  }
  .kpi-box {
    padding: 12px 14px;
    border-right: 1px solid #e2e8f0;
  }
  .kpi-box:last-child {
    border-right: 0;
  }
  @media (max-width: 768px) {
    .report-paper { padding: 18px; }
    .kpi-grid-4 { grid-template-columns: repeat(2, 1fr); }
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
    .report-paper {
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
<div class="report-paper">
  <!-- Kop Laporan Resmi -->
  <div class="d-flex flex-wrap justify-content-between align-items-start border-bottom pb-3 mb-3 gap-2">
    <div>
      <div class="small fw-semibold text-uppercase text-muted">Laporan Resmi SAJI</div>
      <h4 class="fw-bold mb-1">Laporan Penjualan, Tutup Kasir &amp; Inventori</h4>
      <div class="text-muted small">
        Periode: <strong>{{ \Carbon\Carbon::parse($dateFrom)->format('d/m/Y') }}</strong> s.d. <strong>{{ \Carbon\Carbon::parse($dateTo)->format('d/m/Y') }}</strong>
        &bull; Dicetak oleh: <strong>{{ Auth::user()->name }}</strong> ({{ Auth::user()->role_label }})
      </div>
    </div>
    <div class="text-md-end small text-muted">
      <div>Tanggal Cetak: {{ now()->format('d/m/Y H:i') }} WIB</div>
      <div>Akses: Owner &amp; Supervisor</div>
    </div>
  </div>

  <!-- Filter & Cetak -->
  <form method="GET" action="{{ route('reports.index') }}" class="row g-2 align-items-end mb-3 d-print-none">
    <div class="col-md-3">
      <label class="form-label small mb-1">Dari Tanggal</label>
      <input type="date" name="date_from" value="{{ $dateFrom }}" class="form-control form-control-sm">
    </div>
    <div class="col-md-3">
      <label class="form-label small mb-1">Sampai Tanggal</label>
      <input type="date" name="date_to" value="{{ $dateTo }}" class="form-control form-control-sm">
    </div>
    <div class="col-md-3">
      <label class="form-label small mb-1">Jenis Inventori</label>
      <select name="type" class="form-select form-select-sm">
        <option value="">Semua Jenis</option>
        @foreach (\App\Models\Item::TYPE_OPTIONS as $key => $label)
          <option value="{{ $key }}" {{ $itemType === $key ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-md-3 d-flex gap-1">
      <button type="submit" class="btn btn-sm btn-brand w-100">Terapkan</button>
      <button type="button" onclick="window.print()" class="btn btn-sm btn-outline-dark d-print-none">
        <i class="bi bi-printer"></i> Cetak
      </button>
    </div>
  </form>

  <!-- Ringkasan Angka -->
  <div class="kpi-grid-4">
    <div class="kpi-box">
      <div class="small fw-semibold">Omzet Bersih (Lunas)</div>
      <div class="fs-6 fw-bold">Rp {{ number_format($salesTotal, 0, ',', '.') }}</div>
      <div class="small text-muted">{{ $salesCount }} nota &bull; Diskon Rp {{ number_format($discountTotal, 0, ',', '.') }}</div>
    </div>
    <div class="kpi-box">
      <div class="small fw-semibold">Cash vs QRIS</div>
      <div class="small text-muted">Cash: Rp {{ number_format($cashTotal, 0, ',', '.') }}</div>
      <div class="small text-muted">QRIS: Rp {{ number_format($qrisTotal, 0, ',', '.') }}</div>
    </div>
    <div class="kpi-box">
      <div class="small fw-semibold">Stok Kritis &amp; Rusak</div>
      <div class="small text-muted">{{ $lowStockItems->count() }} Item Kritis</div>
      <div class="small text-muted">{{ $damagesCount ?? 0 }} catatan barang rusak/exp</div>
    </div>
    <div class="kpi-box">
      <div class="small fw-semibold">Transaksi Batal / Void</div>
      <div class="fs-6 fw-bold">{{ $cancelledCount }} Nota</div>
      <div class="small text-muted">Nilai: Rp {{ number_format($cancelledTotal, 0, ',', '.') }}</div>
    </div>
  </div>

  <!-- Laporan Tutup Toko dari Kasir -->
  <div class="mb-4">
    <div class="report-section-title">Laporan Tutup Toko Kasir</div>
    <div class="table-responsive">
      <table class="table table-sm table-bordered align-middle mb-0">
        <thead>
          <tr>
            <th>Tanggal</th>
            <th>Kasir</th>
            <th>Jam Tutup</th>
            <th class="text-end">Total Lunas</th>
            <th class="text-end">Cash Sistem</th>
            <th class="text-end">Cash Fisik</th>
            <th class="text-end">Selisih</th>
            <th>Catatan</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($dailyClosings ?? [] as $closingRow)
            <tr>
              <td class="text-nowrap">{{ optional($closingRow->closing_date)->format('d/m/Y') }}</td>
              <td class="fw-semibold">{{ $closingRow->cashier?->name ?? '-' }}</td>
              <td class="text-nowrap">{{ optional($closingRow->closed_at)->format('H:i') }} WIB</td>
              <td class="text-end fw-semibold">Rp {{ number_format((float) $closingRow->gross_sales, 0, ',', '.') }}</td>
              <td class="text-end">Rp {{ number_format((float) $closingRow->cash_total, 0, ',', '.') }}</td>
              <td class="text-end">
                {{ $closingRow->physical_cash !== null ? 'Rp ' . number_format((float) $closingRow->physical_cash, 0, ',', '.') : '-' }}
              </td>
              <td class="text-end">
                {{ $closingRow->cash_diff !== null ? 'Rp ' . number_format((float) $closingRow->cash_diff, 0, ',', '.') : '-' }}
              </td>
              <td>{{ $closingRow->notes ?? '-' }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="text-center text-muted py-3">Belum ada data tutup toko pada periode ini.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <!-- Rincian Metode & Channel -->
  <div class="row g-4 mb-4">
    <div class="col-md-6">
      <div class="report-section-title">Rekap per Metode Pembayaran</div>
      <table class="table table-sm table-bordered align-middle mb-0">
        <thead>
          <tr>
            <th>Metode</th>
            <th class="text-center">Jumlah TRX</th>
            <th class="text-end">Total Nominal</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($paymentBreakdown as $row)
            <tr>
              <td class="fw-semibold">{{ $row['label'] }}</td>
              <td class="text-center">{{ $row['trx_count'] }}</td>
              <td class="text-end">Rp {{ number_format($row['amount'], 0, ',', '.') }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="col-md-6">
      <div class="report-section-title">Rekap per Channel Penjualan</div>
      <table class="table table-sm table-bordered align-middle mb-0">
        <thead>
          <tr>
            <th>Channel</th>
            <th class="text-center">Jumlah TRX</th>
            <th class="text-end">Total Nominal</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($channelBreakdown as $row)
            <tr>
              <td class="fw-semibold">{{ $row['label'] }}</td>
              <td class="text-center">{{ $row['trx_count'] }}</td>
              <td class="text-end">Rp {{ number_format($row['amount'], 0, ',', '.') }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <!-- Posisi Stok Inventori -->
  <div class="mb-4">
    <div class="report-section-title">Posisi Stok Inventori</div>
    <div class="table-responsive">
      <table class="table table-sm table-bordered align-middle mb-0">
        <thead>
          <tr>
            <th>Nama Barang</th>
            <th>Jenis</th>
            <th>Kategori</th>
            <th>Stok Saat Ini</th>
            <th>Batas Minimum</th>
            <th>Kedaluwarsa</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($items as $item)
            <tr>
              <td class="fw-semibold">{{ $item->name }}</td>
              <td class="text-nowrap">{{ $item->type_label }}</td>
              <td>{{ $item->category ?? '-' }}</td>
              <td class="text-nowrap">{{ rtrim(rtrim(number_format((float) $item->stock, 2, ',', '.'), '0'), ',') }} {{ $item->unit }}</td>
              <td class="text-nowrap">{{ rtrim(rtrim(number_format((float) $item->min_stock, 2, ',', '.'), '0'), ',') }} {{ $item->unit }}</td>
              <td class="text-nowrap">{{ $item->expired_at ? $item->expired_at->format('d/m/Y') : '-' }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center text-muted py-3">Tidak ada data inventori.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <!-- Blok Tanda Tangan -->
  <div class="row text-center g-4 mt-3 pt-2">
    <div class="col-4">
      <div class="small text-muted mb-5">Disusun / Diperiksa Oleh</div>
      <div class="fw-semibold border-top pt-1 mx-4">Supervisor</div>
    </div>
    <div class="col-4">
      <div class="small text-muted mb-5">Diverifikasi Oleh</div>
      <div class="fw-semibold border-top pt-1 mx-4">Kasir Bertugas</div>
    </div>
    <div class="col-4">
      <div class="small text-muted mb-5">Mengetahui</div>
      <div class="fw-semibold border-top pt-1 mx-4">Owner</div>
    </div>
  </div>
</div>
@endsection