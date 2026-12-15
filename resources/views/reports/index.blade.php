@extends('layout.app')

@section('page_title', 'Laporan Operasional & Keuangan')

@section('content')
<style>
  @media print {
    .d-print-none, #header, #sidebar, .footer, .pagetitle .breadcrumb, .back-to-top {
      display: none !important;
    }
    #main.main {
      margin: 0 !important;
      padding: 0 !important;
    }
    .card {
      box-shadow: none !important;
      border: 1px solid #dee2e6 !important;
    }
  }
</style>

<div class="row g-3">
  <!-- Kop Laporan Resmi -->
  <div class="col-12">
    <div class="card">
      <div class="card-body pt-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start border-bottom pb-3 mb-3 gap-2">
          <div>
            <span class="badge bg-warning text-dark mb-1">LAPORAN RESMI SAJI</span>
            <h4 class="fw-bold mb-1">Laporan Penjualan, Inventori &amp; Operasional</h4>
            <div class="text-muted small">
              Periode: <strong>{{ \Carbon\Carbon::parse($dateFrom)->format('d/m/Y') }}</strong> s.d. <strong>{{ \Carbon\Carbon::parse($dateTo)->format('d/m/Y') }}</strong>
              &bull; Dicetak oleh: <strong>{{ Auth::user()->name }}</strong> ({{ Auth::user()->role_label }})
            </div>
          </div>
          <div class="text-md-end small text-muted">
            <div>Tanggal Cetak: {{ now()->format('d/m/Y H:i') }} WIB</div>
            <div>Status Penjualan: Tercatat &amp; Terverifikasi</div>
          </div>
        </div>

        <form method="GET" action="{{ route('reports.index') }}" class="row g-2 align-items-end d-print-none">
          <div class="col-md-3">
            <label class="form-label small">Dari Tanggal</label>
            <input type="date" name="date_from" value="{{ $dateFrom }}" class="form-control form-control-sm">
          </div>
          <div class="col-md-3">
            <label class="form-label small">Sampai Tanggal</label>
            <input type="date" name="date_to" value="{{ $dateTo }}" class="form-control form-control-sm">
          </div>
          <div class="col-md-3">
            <label class="form-label small">Jenis Inventori</label>
            <select name="type" class="form-select form-select-sm">
              <option value="">Semua Jenis</option>
              @foreach (\App\Models\Item::TYPE_OPTIONS as $key => $label)
                <option value="{{ $key }}" {{ $itemType === $key ? 'selected' : '' }}>{{ $label }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-3 d-flex gap-1">
            <button type="submit" class="btn btn-sm btn-brand w-100">Terapkan</button>
            <button type="button" onclick="window.print()" class="btn btn-sm btn-outline-dark">
              <i class="bi bi-printer"></i> Cetak / PDF
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Ringkasan Eksekutif -->
  <div class="col-md-3">
    <div class="card info-card">
      <div class="card-body">
        <h5 class="card-title">Omzet Bersih (Lunas)</h5>
        <h6>Rp {{ number_format($salesTotal, 0, ',', '.') }}</h6>
        <small class="text-muted">{{ $salesCount }} transaksi lunas &bull; Diskon Rp {{ number_format($discountTotal, 0, ',', '.') }}</small>
      </div>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card info-card">
      <div class="card-body">
        <h5 class="card-title">Pembayaran Utama</h5>
        <div class="small fw-semibold">Cash: Rp {{ number_format($cashTotal, 0, ',', '.') }}</div>
        <div class="small text-muted">QRIS: Rp {{ number_format($qrisTotal, 0, ',', '.') }}</div>
      </div>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card info-card">
      <div class="card-body">
        <h5 class="card-title">Stok Kritis &amp; Rusak</h5>
        <h6>{{ $lowStockItems->count() }} Item Kritis</h6>
        <small class="text-muted">{{ $damagesCount }} pencatatan barang rusak/exp</small>
      </div>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card info-card">
      <div class="card-body">
        <h5 class="card-title">Transaksi Batal / Void</h5>
        <h6>{{ $cancelledCount }} Nota</h6>
        <small class="text-muted">Nilai: Rp {{ number_format($cancelledTotal, 0, ',', '.') }}</small>
      </div>
    </div>
  </div>

  <!-- Rincian Metode Bayar & Channel -->
  <div class="col-md-6">
    <div class="card h-100">
      <div class="card-body pt-4">
        <h5 class="card-title p-0 mb-3">Rekap per Metode Pembayaran</h5>
        <div class="table-responsive">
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
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="card h-100">
      <div class="card-body pt-4">
        <h5 class="card-title p-0 mb-3">Rekap per Channel Penjualan</h5>
        <div class="table-responsive">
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
    </div>
  </div>

  <!-- Posisi Stok Barang -->
  <div class="col-12">
    <div class="card">
      <div class="card-body pt-4">
        <h5 class="card-title p-0 mb-3">Posisi Stok Inventori</h5>
        <div class="table-responsive">
          <table class="table table-sm table-hover align-middle mb-0">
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
                  <td>{{ $item->type_label }}</td>
                  <td>{{ $item->category ?? '-' }}</td>
                  <td>{{ $item->stock }} {{ $item->unit }}</td>
                  <td>{{ $item->min_stock }} {{ $item->unit }}</td>
                  <td>{{ $item->expired_at ? $item->expired_at->format('d/m/Y') : '-' }}</td>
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
    </div>
  </div>

  <!-- Blok Tanda Tangan untuk Cetak -->
  <div class="col-12">
    <div class="card">
      <div class="card-body pt-4">
        <div class="row text-center g-4 mt-1">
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
    </div>
  </div>
</div>
@endsection