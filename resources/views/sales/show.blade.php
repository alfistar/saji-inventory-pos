{{-- resources/views/sales/show.blade.php --}}
@extends('layout.app')

@section('page_title', 'Nota Penjualan ' . $sale->invoice_number)

@push('styles')
<style>
  .thermal-nota {
    width: 100%;
    max-width: 100%;
    margin: 0 auto;
    font-family: "Courier New", Courier, monospace;
    font-size: 12px;
    line-height: 1.4;
    color: #111;
    background: #fff;
  }
  .receipt-divider-eq {
    border-top: 2px dashed #222;
    margin: 8px 0;
  }
  .receipt-divider-dash {
    border-top: 1px dashed #333;
    margin: 7px 0;
  }
  .receipt-line {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 8px;
  }
  .receipt-line-val {
    white-space: nowrap;
    flex-shrink: 0;
    text-align: right;
  }
  .receipt-item-note {
    padding-left: 12px;
    font-size: 11px;
    color: #333;
  }
  .receipt-meta-table td {
    padding: 1px 4px 1px 0;
    vertical-align: top;
  }

  @media print {
    @page {
      margin: 3mm;
    }

    html,
    body {
      margin: 0 !important;
      padding: 0 !important;
      background: #fff !important;
      width: 100% !important;
    }

    body > *:not(#print-receipt-portal) {
      display: none !important;
    }

    #print-receipt-portal {
      display: block !important;
      width: 100% !important;
      margin: 0 !important;
      padding: 0 !important;
    }

    #thermalNotaBox {
      position: static !important;
      width: 100% !important;
      max-width: 100% !important;
      margin: 0 !important;
      padding: 0 !important;
      border: none !important;
      border-radius: 0 !important;
      box-shadow: none !important;
      font-family: "Courier New", Courier, monospace !important;
      font-size: 11px !important;
      line-height: 1.35 !important;
      color: #000 !important;
      background: #fff !important;
    }
  }
</style>
@endpush

@section('content')
@php
  $subtotalItems = (float) $sale->items->sum('subtotal');
  $discountVal = (float) $sale->discount_amount;
@endphp

<div class="row justify-content-center d-print-none">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-body pt-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 border-bottom pb-3 mb-3">
          <div class="small text-muted">
            Layout otomatis menyesuaikan ukuran kertas printer.
          </div>
          <div class="d-flex gap-2">
            <button type="button" id="btnPrintNota" class="btn btn-sm btn-brand">
              <i class="bi bi-printer"></i> Cetak Nota
            </button>
            <a href="{{ route('sales.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
          </div>
        </div>

        <div id="thermalNotaAnchor">
          <div id="thermalNotaBox" class="thermal-nota border p-3 rounded bg-white">
            <div class="receipt-divider-eq"></div>
            <div class="text-center">
              <div class="fw-bold">EYALA CABANG RUNGKUT</div>
              <div>Jl. Rungkut Madya No.133, Rungkut Kidul,<br>Kec. Rungkut, Surabaya, Jawa Timur 60293</div>
            </div>
            <div class="receipt-divider-eq"></div>

            <table class="receipt-meta-table small w-100">
              <tr>
                <td style="width: 72px;">Tgl</td>
                <td style="width: 10px;">:</td>
                <td>{{ optional($sale->sold_at)->format('d/m/Y H:i') }} WIB</td>
              </tr>
              <tr>
                <td>No. Ord</td>
                <td>:</td>
                <td><strong>{{ $sale->invoice_number }}</strong></td>
              </tr>
              <tr>
                <td>Kasir</td>
                <td>:</td>
                <td>{{ $sale->cashier?->name ?? 'Kasir' }}</td>
              </tr>
              <tr>
                <td>Tipe</td>
                <td>:</td>
                <td>{{ $sale->channel_label }}{{ $sale->reference_code ? ' (' . $sale->reference_code . ')' : '' }}</td>
              </tr>
              @if ($sale->customer_name)
                <tr>
                  <td>Pembeli</td>
                  <td>:</td>
                  <td>{{ $sale->customer_name }}</td>
                </tr>
              @endif
            </table>

            <div class="receipt-divider-dash"></div>

            @foreach ($sale->items as $row)
              @php
                $rawName = (string) $row->item_name;
                $itemTitle = $rawName;
                $itemNote = null;
                if (preg_match('/^(.*?)\s*\[Catatan:\s*(.+)\]$/u', $rawName, $m)) {
                    $itemTitle = trim($m[1]);
                    $itemNote = trim($m[2]);
                }
                $qtyFormatted = rtrim(rtrim(number_format((float) $row->quantity, 2, '.', ''), '0'), '.');
              @endphp
              <div class="mb-1 small">
                <div class="receipt-line">
                  <span>{{ $qtyFormatted }}x {{ $itemTitle }}</span>
                  <span class="receipt-line-val">Rp {{ number_format((float) $row->subtotal, 0, ',', '.') }}</span>
                </div>
                @if ($itemNote)
                  <div class="receipt-item-note">- {{ $itemNote }}</div>
                @endif
              </div>
            @endforeach

            <div class="receipt-divider-dash"></div>

            <div class="small">
              <div class="receipt-line">
                <span>Subtotal</span>
                <span class="receipt-line-val">Rp {{ number_format($subtotalItems, 0, ',', '.') }}</span>
              </div>
              @if ($discountVal > 0)
                <div class="receipt-line">
                  <span>Diskon</span>
                  <span class="receipt-line-val">-Rp {{ number_format($discountVal, 0, ',', '.') }}</span>
                </div>
              @endif
            </div>

            <div class="receipt-divider-dash"></div>

            <div class="small">
              <div class="receipt-line fw-bold">
                <span>TOTAL</span>
                <span class="receipt-line-val">Rp {{ number_format((float) $sale->total_amount, 0, ',', '.') }}</span>
              </div>
              <div class="receipt-line">
                <span>Bayar ({{ strtoupper((string) $sale->payment_method) }})</span>
                <span class="receipt-line-val">Rp {{ number_format((float) $sale->paid_amount, 0, ',', '.') }}</span>
              </div>
              <div class="receipt-line">
                <span>Kembali</span>
                <span class="receipt-line-val">Rp {{ number_format((float) $sale->change_amount, 0, ',', '.') }}</span>
              </div>
            </div>

            <div class="receipt-divider-eq"></div>

            <div class="text-center small">
              <div>Terima Kasih Atas Kunjungan Anda</div>
              <div>IG &amp; TikTok: @eyala.id</div>
            </div>

            <div class="receipt-divider-eq"></div>
          </div>
        </div>

        <!-- Tindakan Void / Refund / Kompensasi / Koreksi -->
        <form action="{{ route('sales.payment-status', $sale) }}" method="POST" class="row g-2 mt-4 pt-3 border-top">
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
          <div class="mt-4 pt-3 border-top small">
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
    const anchor = document.getElementById('thermalNotaAnchor');
    const printBtn = document.getElementById('btnPrintNota');

    function moveBoxToPrintPortal() {
      if (!box) return;
      let portal = document.getElementById('print-receipt-portal');
      if (!portal) {
        portal = document.createElement('div');
        portal.id = 'print-receipt-portal';
        document.body.appendChild(portal);
      }
      portal.appendChild(box);
    }

    function restoreBoxFromPrintPortal() {
      if (!box || !anchor) return;
      anchor.appendChild(box);
      const portal = document.getElementById('print-receipt-portal');
      if (portal && portal.children.length === 0) {
        portal.remove();
      }
    }

    window.addEventListener('beforeprint', moveBoxToPrintPortal);
    window.addEventListener('afterprint', restoreBoxFromPrintPortal);

    printBtn?.addEventListener('click', () => {
      moveBoxToPrintPortal();
      window.print();
      setTimeout(restoreBoxFromPrintPortal, 300);
    });
  });
</script>
@endpush