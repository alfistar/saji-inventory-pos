@extends('layout.app')

@section('page_title', 'Riwayat Stok')

@section('content')
<div class="row g-3">
  <div class="col-12">
    <div class="card">
      <div class="card-body pt-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <div>
            <h5 class="card-title p-0 m-0">Riwayat Mutasi Stok</h5>
            <small class="text-muted">Catatan seluruh pergerakan stok barang (sebelum &amp; sesudah transaksi).</small>
          </div>
          <a href="{{ route('stock-movements.create') }}" class="btn btn-brand btn-sm">
            <i class="bi bi-plus-lg"></i> Catat Transaksi
          </a>
        </div>

        <form action="{{ route('stock-movements.index') }}" method="GET" class="row g-2 mb-3">
          <div class="col-md-4">
            <input
              type="text"
              name="search"
              value="{{ request('search') }}"
              class="form-control"
              placeholder="Cari nama barang, kategori, atau catatan..."
            >
          </div>
          <div class="col-md-3">
            <select name="type" class="form-select">
              <option value="">Semua Jenis Mutasi</option>
              @foreach ($typeOptions as $key => $label)
                <option value="{{ $key }}" {{ request('type') === $key ? 'selected' : '' }}>
                  {{ $label }}
                </option>
              @endforeach
            </select>
          </div>
          <div class="col-md-2">
            <input
              type="date"
              name="date_from"
              value="{{ request('date_from') }}"
              class="form-control"
              title="Dari tanggal"
            >
          </div>
          <div class="col-md-3 d-flex gap-1">
            <input
              type="date"
              name="date_to"
              value="{{ request('date_to') }}"
              class="form-control"
              title="Sampai tanggal"
            >
            <button type="submit" class="btn btn-brand">Filter</button>
            <a href="{{ route('stock-movements.index') }}" class="btn btn-outline-secondary">Reset</a>
          </div>
        </form>

        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead>
              <tr>
                <th>#</th>
                <th>Waktu</th>
                <th>Barang</th>
                <th>Jenis</th>
                <th>Jumlah</th>
                <th>Stok Awal</th>
                <th>Stok Akhir</th>
                <th>Bukti</th>
                <th>Keterangan</th>
                <th>Petugas</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($movements as $index => $mv)
                @php
                  $unit = $mv->item?->unit ?? '';
                  $fmt = fn ($val) => rtrim(rtrim(number_format((float) $val, 2, '.', ''), '0'), '.') . ($unit ? ' ' . $unit : '');
                  $badgeClass = match ($mv->type) {
                    'in' => 'bg-success',
                    'out', 'usage' => 'bg-primary',
                    'damage' => 'bg-danger',
                    default => 'bg-warning text-dark',
                  };
                @endphp
                <tr>
                  <td>{{ $movements->firstItem() + $index }}</td>
                  <td class="text-nowrap">{{ optional($mv->occurred_at)->format('d/m/Y H:i') ?? '-' }}</td>
                  <td>
                    <div class="fw-semibold">{{ $mv->item?->name ?? 'Item Terhapus' }}</div>
                    @if ($mv->item?->type_label)
                      <small class="text-muted">{{ $mv->item->type_label }}</small>
                    @endif
                  </td>
                  <td>
                    <span class="badge {{ $badgeClass }}">{{ $mv->type_label }}</span>
                  </td>
                  <td class="fw-semibold">{{ $fmt($mv->quantity) }}</td>
                  <td>{{ $fmt($mv->stock_before) }}</td>
                  <td class="fw-semibold">{{ $fmt($mv->stock_after) }}</td>
                  <td>
                    @if (!empty($mv->evidence_path))
                      <a href="{{ asset('storage/' . $mv->evidence_path) }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-secondary py-0 px-2">
                        <i class="bi bi-image"></i> Foto
                      </a>
                    @else
                      <span class="text-muted small">-</span>
                    @endif
                  </td>
                  <td>{{ $mv->notes ?? '-' }}</td>
                  <td>{{ $mv->user?->name ?? '-' }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="10" class="text-center text-muted py-4">Belum ada riwayat mutasi stok.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="mt-3">
          {{ $movements->links() }}
        </div>
      </div>
    </div>
  </div>
</div>
@endsection