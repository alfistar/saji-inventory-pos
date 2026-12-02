{{-- resources/views/sales/show.blade.php --}}
@extends('layout.app')

@section('page_title', 'Nota Penjualan ' . $sale->invoice_number)

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-body pt-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 border-bottom pb-3 mb-3">
          <div>
            <h5 class="card-title p-0 m-0">SAJI — Struk / Nota Penjualan</h5>
            <div class="small text-muted">No. Nota: <strong>{{ $sale->invoice_number }}</strong></div>
            <div class="small text-muted">Tanggal: {{ optional($sale->sold_at)->format('d/m/Y H:i') }} | Kasir: {{ $sale->cashier->name ?? '-' }}</div>
          </div>
          <div class="d-flex gap-2 d-print-none">
            <button type="button" onclick="window.print()" class="btn btn-sm btn-brand">
              <i class="bi bi-printer"></i> Cetak Nota
            </button>
            <a href="{{ route('sales.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
          </div>
        </div>

        <div class="row mb-3 small">
          <div class="col-sm-4"><strong>Channel:</strong> {{ $sale->channel_label }}</div>
          <div class="col-sm-4"><strong>Metode Bayar:</strong> {{ $sale->payment_method_label }}</div>
          <div class="col-sm-4"><strong>Status Bayar:</strong> {{ $sale->payment_status_label }}</div>
        </div>

        <div class="table-responsive mb-3">
          <table class="table table-sm align-middle">
            <thead>
              <tr>
                <th>Item Menu</th>
                <th class="text-center">Qty</th>
                <th class="text-end">Harga</th>
                <th class="text-end">Subtotal</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($sale->items as $row)
                <tr>
                  <td>{{ $row->item_name }}</td>
                  <td class="text-center">{{ rtrim(rtrim(number_format((float) $row->quantity, 2, '.', ''), '0'), '.') }}</td>
                  <td class="text-end">Rp {{ number_format((float) $row->unit_price, 0, ',', '.') }}</td>
                  <td class="text-end">Rp {{ number_format((float) $row->subtotal, 0, ',', '.') }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <div class="border-top pt-3 small">
          <div class="d-flex justify-content-between mb-1">
            <span>Total Tagihan</span>
            <strong class="fs-6">Rp {{ number_format((float) $sale->total_amount, 0, ',', '.') }}</strong>
          </div>
          <div class="d-flex justify-content-between mb-1">
            <span>Nominal Dibayar</span>
            <span>Rp {{ number_format((float) $sale->paid_amount, 0, ',', '.') }}</span>
          </div>
          <div class="d-flex justify-content-between text-success fw-semibold">
            <span>Kembalian</span>
            <span>Rp {{ number_format((float) $sale->change_amount, 0, ',', '.') }}</span>
          </div>
        </div>

        <!-- Form pembaruan status bayar jika nota sebelumnya belum bayar -->
        <form action="{{ route('sales.payment-status', $sale) }}" method="POST" class="row g-2 mt-3 pt-3 border-top d-print-none">
          @csrf
          @method('PATCH')
          <div class="col-sm-5">
            <select name="payment_status" class="form-select form-select-sm">
              @foreach ($statusOptions as $key => $label)
                <option value="{{ $key }}" {{ $sale->payment_status === $key ? 'selected' : '' }}>{{ $label }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-sm-4">
            <input type="number" step="100" min="0" name="paid_amount" value="{{ (float) $sale->paid_amount }}" class="form-control form-control-sm" placeholder="Nominal bayar">
          </div>
          <div class="col-sm-3">
            <button type="submit" class="btn btn-sm btn-outline-primary w-100">Update Bayar</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection