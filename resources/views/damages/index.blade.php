@extends('layout.app')

@section('page_title', 'Barang Rusak / Kedaluwarsa')

@section('content')
<div class="row g-3">
  @if (!empty($expiringItems) && $expiringItems->isNotEmpty())
    <div class="col-12">
      <div class="alert alert-warning mb-0">
        <div class="fw-semibold mb-1">
          <i class="bi bi-exclamation-circle"></i> Perhatian Bahan / Kemasan Mendekati atau Lewat Kedaluwarsa (&le; 7 hari)
        </div>
        <ul class="mb-0 small">
          @foreach ($expiringItems as $expItem)
            <li>
              <strong>{{ $expItem->name }}</strong>
              — Exp: <strong>{{ optional($expItem->expired_at)->format('d/m/Y') }}</strong>
              (Stok: {{ rtrim(rtrim(number_format((float) $expItem->stock, 2, ',', '.'), '0'), ',') }} {{ $expItem->unit }})
            </li>
          @endforeach
        </ul>
      </div>
    </div>
  @endif

  <div class="col-12">
    <div class="card">
      <div class="card-body pt-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <div>
            <h5 class="card-title p-0 m-0">Riwayat Barang Rusak / Kedaluwarsa</h5>
            <small class="text-muted">Catatan pengurangan stok akibat kerusakan atau kedaluwarsa.</small>
          </div>
          <!-- Tombol tambah catatan barang rusak/exp -->
          <a href="{{ route('damages.create') }}" class="btn btn-brand btn-sm">
            <i class="bi bi-plus-circle"></i> Catat Rusak / Exp
          </a>
        </div>

        <form method="GET" action="{{ route('damages.index') }}" class="row g-2 mb-3">
          <div class="col-md-6">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari nama barang atau alasan...">
          </div>
          <div class="col-auto">
            <button type="submit" class="btn btn-sm btn-brand">Filter</button>
            <a href="{{ route('damages.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
          </div>
        </form>

        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead>
              <tr>
                <th>Waktu</th>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Stok Sebelum</th>
                <th>Stok Sesudah</th>
                <th>Bukti</th>
                <th>Keterangan</th>
                <th>Petugas</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($damages as $row)
                <tr>
                  <td>{{ optional($row->occurred_at)->format('d/m/Y H:i') }}</td>
                  <td>{{ $row->item->name ?? '-' }}</td>
                  <td class="text-danger fw-semibold">-{{ $row->quantity }} {{ $row->item->unit ?? '' }}</td>
                  <td>{{ $row->stock_before }}</td>
                  <td>{{ $row->stock_after }}</td>
                  <td>
                    @if (!empty($row->evidence_path))
                      <a href="{{ Storage::disk('public')->url($row->evidence_path) }}" target="_blank" rel="noopener noreferrer" class="d-inline-block">
                        <img src="{{ Storage::disk('public')->url($row->evidence_path) }}" alt="Bukti {{ $row->item->name ?? 'Barang' }}" style="width: 48px; height: 48px; object-fit: cover;" class="rounded border">
                      </a>
                    @else
                      <span class="text-muted small">-</span>
                    @endif
                  </td>
                  <td>{{ $row->notes }}</td>
                  <td>{{ $row->user->name ?? '-' }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="8" class="text-center text-muted py-4">Belum ada catatan barang rusak atau kedaluwarsa.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        {{ $damages->links() }}
      </div>
    </div>
  </div>
</div>
@endsection