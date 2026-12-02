{{-- resources/views/reports/index.blade.php --}}
@extends('layout.app')

@section('page_title', 'Laporan Stok & Penjualan')

@section('content')
<div class="row g-3">
  <div class="col-12">
    <div class="card">
      <div class="card-body pt-4">
        <form method="GET" action="{{ route('reports.index') }}" class="row g-2 align-items-end">
          <div class="col-md-3">
            <label class="form-label small">Dari Tanggal</label>
            <input type="date" name="date_from" value="{{ $dateFrom }}" class="form-control form-control-sm">
          </div>
          <div class="col-md-3">
            <label class="form-label small">Sampai Tanggal</label>
            <input type="date" name="date_to" value="{{ $dateTo }}" class="form-control form-control-sm">
          </div>
          <div class="col-md-3">
            <label class="form-label small">Jenis Barang</label>
            <select name="type" class="form-select form-select-sm">
              <option value="">Semua Jenis</option>
              @foreach (\App\Models\Item::TYPE_OPTIONS as $key => $label)
                <option value="{{ $key }}" {{ $itemType === $key ? 'selected' : '' }}>{{ $label }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-3 d-flex gap-1">
            <button type="submit" class="btn btn-sm btn-brand w-100">Terapkan</button>
            <button type="button" onclick="window.print()" class="btn btn-sm btn-outline-secondary d-print-none">Print</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Ringkasan KPI Penjualan & Stok -->
  <div class="col-md-3">
    <div class="card info-card">
      <div class="card-body">
        <h5 class="card-title">Omzet Periode</h5>
        <h6>Rp {{ number_format($salesTotal, 0, ',', '.') }}</h6>
        <small class="text-muted">{{ $salesCount }} transaksi</small>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card info-card">
      <div class="card-body">
        <h5 class="card-title">Cash / QRIS</h5>
        <div class="small fw-semibold">Cash: Rp {{ number_format($cashTotal, 0, ',', '.') }}</div>
        <div class="small text-muted">QRIS: Rp {{ number_format($qrisTotal, 0, ',', '.') }}</div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card info-card">
      <div class="card-body">
        <h5 class="card-title">Stok Minimum</h5>
        <h6>{{ $lowStockItems->count() }} Item</h6>
        <small class="text-muted">Stok &le; batas minimum</small>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card info-card">
      <div class="card-body">
        <h5 class="card-title">Mutasi Stok</h5>
        <h6>{{ $recentMovements->count() }} Log</h6>
        <small class="text-muted">Dalam rentang tanggal</small>
      </div>
    </div>
  </div>

  <!-- Tabel Rekap Penjualan -->
  <div class="col-12">
    <div class="card">
      <div class="card-body pt-4">
        <h5 class="card-title p-0 mb-3">Rekap Metode Pembayaran (Daily Sales — Eyala Rungkut)</h5>
        <div class="table-responsive">
          <table class="table table-sm table-bordered align-middle">
            <thead>
              <tr>
                <th>Metode Pembayaran</th>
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

  <!-- Tabel Rekap Stok Barang -->
  <div class="col-12">
    <div class="card">
      <div class="card-body pt-4">
        <h5 class="card-title p-0 mb-3">Rekap Posisi Stok Barang</h5>
        <div class="table-responsive">
          <table class="table table-sm table-hover align-middle">
            <thead>
              <tr>
                <th>Nama</th>
                <th>Jenis</th>
                <th>Kategori</th>
                <th>Stok Saat Ini</th>
                <th>Min. Stok</th>
                <th>Exp Date</th>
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
                <tr><td colspan="6" class="text-center text-muted py-3">Tidak ada data barang.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection