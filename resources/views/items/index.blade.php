@extends('layout.app')

@section('page_title', 'Data Barang & Stok')

@section('content')
<div class="row g-3">
  <div class="col-12">
    <div class="card">
      <div class="card-body pt-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <div>
            <h5 class="card-title p-0 m-0">Daftar Barang &amp; Stok</h5>
            <small class="text-muted">Kelola bahan baku, kemasan, dan aset inventaris serta pantau batas stok minimum.</small>
          </div>
          <div class="d-flex align-items-center gap-2">
            <span class="badge bg-warning text-dark">
              Stok Minimum: {{ $lowStockCount }}
            </span>
            <a href="{{ route('items.create') }}" class="btn btn-brand btn-sm">
              <i class="bi bi-plus-lg"></i> Tambah Barang
            </a>
          </div>
        </div>

        <form action="{{ route('items.index') }}" method="GET" class="row g-2 mb-3">
          <div class="col-md-4">
            <input
              type="text"
              name="search"
              value="{{ request('search') }}"
              class="form-control"
              placeholder="Cari nama barang, kategori, atau satuan..."
            >
          </div>
          <div class="col-md-3">
            <select name="type" class="form-select">
              <option value="">Semua Jenis</option>
              @foreach ($typeOptions as $key => $label)
                <option value="{{ $key }}" {{ request('type') === $key ? 'selected' : '' }}>
                  {{ $label }}
                </option>
              @endforeach
            </select>
          </div>
          <div class="col-md-3">
            <select name="stock_status" class="form-select">
              <option value="">Semua Status Stok</option>
              <option value="low" {{ request('stock_status') === 'low' ? 'selected' : '' }}>Stok Minimum / Habis</option>
              <option value="safe" {{ request('stock_status') === 'safe' ? 'selected' : '' }}>Stok Aman</option>
            </select>
          </div>
          <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-brand w-100">Filter</button>
            <a href="{{ route('items.index') }}" class="btn btn-outline-secondary">Reset</a>
          </div>
        </form>

        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead>
              <tr>
                <th>#</th>
                <th>Nama Barang</th>
                <th>Jenis</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Min. Stok</th>
                <th>Status Stok</th>
                <th>Exp Date</th>
                <th class="text-end">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($items as $index => $item)
                @php
                  $stockFormatted = rtrim(rtrim(number_format((float) $item->stock, 2, '.', ''), '0'), '.') . ' ' . $item->unit;
                  $minStockFormatted = rtrim(rtrim(number_format((float) $item->min_stock, 2, '.', ''), '0'), '.') . ' ' . $item->unit;
                  $expFormatted = $item->expired_at ? $item->expired_at->format('d/m/Y') : '-';
                  $stockStatusLabel = (float) $item->stock <= 0 ? 'Habis' : ($item->isLowStock() ? 'Stok Minimum' : 'Aman');
                @endphp
                <tr>
                  <td>{{ $items->firstItem() + $index }}</td>
                  <td>
                    <div class="fw-semibold">{{ $item->name }}</div>
                    @if ($item->notes)
                      <small class="text-muted">{{ $item->notes }}</small>
                    @endif
                  </td>
                  <td>
                    <span class="badge bg-light text-dark border">{{ $item->type_label }}</span>
                  </td>
                  <td>{{ $item->category ?? '-' }}</td>
                  <td>{{ $stockFormatted }}</td>
                  <td>{{ $minStockFormatted }}</td>
                  <td>
                    @if ((float) $item->stock <= 0)
                      <span class="badge bg-danger">Habis</span>
                    @elseif ($item->isLowStock())
                      <span class="badge bg-warning text-dark">Stok Minimum</span>
                    @else
                      <span class="badge bg-success">Aman</span>
                    @endif
                  </td>
                  <td>
                    @if ($item->expired_at)
                      {{ $expFormatted }}
                      @if ($item->isExpired())
                        <span class="badge bg-danger ms-1">Exp</span>
                      @elseif ($item->isExpiringSoon())
                        <span class="badge bg-warning text-dark ms-1">Dekat Exp</span>
                      @endif
                    @else
                      <span class="text-muted">-</span>
                    @endif
                  </td>
                  <td class="text-end text-nowrap">
                    <button
                      type="button"
                      class="btn btn-sm btn-outline-secondary btn-detail-item"
                      data-bs-toggle="modal"
                      data-bs-target="#detailItemModal"
                      data-name="{{ $item->name }}"
                      data-type="{{ $item->type_label }}"
                      data-category="{{ $item->category ?? '-' }}"
                      data-stock="{{ $stockFormatted }}"
                      data-min-stock="{{ $minStockFormatted }}"
                      data-status="{{ $stockStatusLabel }}"
                      data-exp="{{ $expFormatted }}"
                      data-notes="{{ $item->notes ?? '-' }}"
                    >
                      <i class="bi bi-eye"></i> Detail
                    </button>

                    <a href="{{ route('items.edit', $item) }}" class="btn btn-sm btn-outline-primary">
                      <i class="bi bi-pencil-square"></i> Edit
                    </a>

                    <button
                      type="button"
                      class="btn btn-sm btn-outline-danger btn-delete-item"
                      data-bs-toggle="modal"
                      data-bs-target="#deleteItemModal"
                      data-action="{{ route('items.destroy', $item) }}"
                      data-name="{{ $item->name }}"
                      data-type="{{ $item->type_label }}"
                      data-category="{{ $item->category ?? '-' }}"
                      data-stock="{{ $stockFormatted }}"
                      data-min-stock="{{ $minStockFormatted }}"
                      data-exp="{{ $expFormatted }}"
                    >
                      <i class="bi bi-trash"></i>
                    </button>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="9" class="text-center text-muted py-4">Belum ada data barang yang sesuai.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="mt-3">
          {{ $items->links() }}
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Detail Barang -->
<div class="modal fade" id="detailItemModal" tabindex="-1" aria-labelledby="detailItemModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" id="detailItemModalLabel">
          <i class="bi bi-box-seam me-1 text-warning"></i> Detail Barang
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <table class="table table-sm table-borderless mb-0">
          <tbody>
            <tr>
              <th class="text-muted" style="width: 38%;">Nama Barang</th>
              <td class="fw-semibold" id="detailName">-</td>
            </tr>
            <tr>
              <th class="text-muted">Jenis</th>
              <td id="detailType">-</td>
            </tr>
            <tr>
              <th class="text-muted">Kategori</th>
              <td id="detailCategory">-</td>
            </tr>
            <tr>
              <th class="text-muted">Stok Saat Ini</th>
              <td id="detailStock">-</td>
            </tr>
            <tr>
              <th class="text-muted">Batas Stok Min.</th>
              <td id="detailMinStock">-</td>
            </tr>
            <tr>
              <th class="text-muted">Status Stok</th>
              <td id="detailStatus">-</td>
            </tr>
            <tr>
              <th class="text-muted">Exp Date</th>
              <td id="detailExp">-</td>
            </tr>
            <tr>
              <th class="text-muted">Catatan</th>
              <td id="detailNotes">-</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Konfirmasi Hapus Barang -->
<div class="modal fade" id="deleteItemModal" tabindex="-1" aria-labelledby="deleteItemModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header border-0 pb-0">
        <h5 class="modal-title fw-bold text-danger" id="deleteItemModalLabel">
          <i class="bi bi-exclamation-triangle-fill me-1"></i> Konfirmasi Hapus Barang
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <div class="alert alert-warning py-2 small mb-3" role="alert">
          Data barang berikut akan dihapus permanen dari daftar inventaris:
        </div>
        <div class="p-3 rounded border bg-light small">
          <div class="mb-1"><strong>Nama:</strong> <span id="deleteName">-</span></div>
          <div class="mb-1"><strong>Jenis / Kategori:</strong> <span id="deleteType">-</span> (<span id="deleteCategory">-</span>)</div>
          <div class="mb-1"><strong>Stok / Min. Stok:</strong> <span id="deleteStock">-</span> / <span id="deleteMinStock">-</span></div>
          <div><strong>Exp Date:</strong> <span id="deleteExp">-</span></div>
        </div>
      </div>
      <div class="modal-footer border-0 pt-0">
        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
        <form id="deleteItemForm" action="" method="POST" class="d-inline">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-danger btn-sm">
            <i class="bi bi-trash me-1"></i> Ya, Hapus Barang
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.btn-detail-item').forEach(function (btn) {
      btn.addEventListener('click', function () {
        document.getElementById('detailName').textContent = this.dataset.name || '-';
        document.getElementById('detailType').textContent = this.dataset.type || '-';
        document.getElementById('detailCategory').textContent = this.dataset.category || '-';
        document.getElementById('detailStock').textContent = this.dataset.stock || '-';
        document.getElementById('detailMinStock').textContent = this.dataset.minStock || '-';
        document.getElementById('detailStatus').textContent = this.dataset.status || '-';
        document.getElementById('detailExp').textContent = this.dataset.exp || '-';
        document.getElementById('detailNotes').textContent = this.dataset.notes || '-';
      });
    });

    document.querySelectorAll('.btn-delete-item').forEach(function (btn) {
      btn.addEventListener('click', function () {
        const form = document.getElementById('deleteItemForm');
        form.setAttribute('action', this.dataset.action || '');
        document.getElementById('deleteName').textContent = this.dataset.name || '-';
        document.getElementById('deleteType').textContent = this.dataset.type || '-';
        document.getElementById('deleteCategory').textContent = this.dataset.category || '-';
        document.getElementById('deleteStock').textContent = this.dataset.stock || '-';
        document.getElementById('deleteMinStock').textContent = this.dataset.minStock || '-';
        document.getElementById('deleteExp').textContent = this.dataset.exp || '-';
      });
    });
  });
</script>
@endpush