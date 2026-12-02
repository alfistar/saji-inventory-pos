{{-- resources/views/sales/index.blade.php --}}
@extends('layout.app')

@section('page_title', 'Riwayat Penjualan')

@section('content')
<div class="card">
  <div class="card-body pt-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <div>
        <h5 class="card-title p-0 m-0">Riwayat Transaksi &amp; Nota Penjualan</h5>
        <small class="text-muted">Daftar nota penjualan offline/online, metode bayar, dan status pembayaran.</small>
      </div>
      <a href="{{ route('sales.create') }}" class="btn btn-brand btn-sm">
        <i class="bi bi-cart-plus"></i> Kasir Baru
      </a>
    </div>

    <form method="GET" action="{{ route('sales.index') }}" class="row g-2 mb-3">
      <div class="col-md-3">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari nomor nota (INV-...)">
      </div>
      <div class="col-md-2">
        <select name="channel" class="form-select form-select-sm">
          <option value="">Semua Channel</option>
          @foreach ($channelOptions as $key => $label)
            <option value="{{ $key }}" {{ request('channel') === $key ? 'selected' : '' }}>{{ $label }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <select name="payment_method" class="form-select form-select-sm">
          <option value="">Semua Metode</option>
          @foreach ($paymentOptions as $key => $label)
            <option value="{{ $key }}" {{ request('payment_method') === $key ? 'selected' : '' }}>{{ $label }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <select name="payment_status" class="form-select form-select-sm">
          <option value="">Semua Status</option>
          @foreach ($statusOptions as $key => $label)
            <option value="{{ $key }}" {{ request('payment_status') === $key ? 'selected' : '' }}>{{ $label }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3 d-flex gap-1">
        <button type="submit" class="btn btn-sm btn-brand w-100">Filter</button>
        <a href="{{ route('sales.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
      </div>
    </form>

    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead>
          <tr>
            <th>No. Nota</th>
            <th>Pembeli</th>
            <th>Waktu</th>
            <th>Channel</th>
            <th>Metode</th>
            <th>Total</th>
            <th>Status Bayar</th>
            <th>Kasir</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($sales as $sale)
            @php
              $badgeClass = match ($sale->payment_status) {
                  'paid' => 'bg-success',
                  'unpaid' => 'bg-warning text-dark',
                  default => 'bg-danger',
              };
            @endphp
            <tr>
              <td><code>{{ $sale->invoice_number }}</code></td>
              <td>{{ $sale->customer_name ?? '-' }}</td>
              <td>{{ optional($sale->sold_at)->format('d/m/Y H:i') }}</td>
              <td>{{ $sale->channel_label }}</td>
              <td>{{ $sale->payment_method_label }}</td>
              <td class="fw-semibold">Rp {{ number_format((float) $sale->total_amount, 0, ',', '.') }}</td>
              <td><span class="badge {{ $badgeClass }}">{{ $sale->payment_status_label }}</span></td>
              <td>{{ $sale->cashier->name ?? '-' }}</td>
              <td class="text-end">
                <a href="{{ route('sales.show', $sale) }}" class="btn btn-sm btn-outline-primary">
                  <i class="bi bi-receipt"></i> Nota
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="text-center text-muted py-4">Belum ada data penjualan.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{ $sales->links() }}
  </div>
</div>
@endsection