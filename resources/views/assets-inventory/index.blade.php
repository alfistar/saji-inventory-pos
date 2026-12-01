@extends('layout.app')

@section('page_title', 'Master Aset Inventaris Cafe')

@section('content')
<div class="row g-3">
  <div class="col-12">
    <div class="card">
      <div class="card-body pt-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <div>
            <h5 class="card-title p-0 m-0">Daftar Aset Inventaris Cafe</h5>
            <small class="text-muted">Kelola peralatan dan aset inventaris operasional kafe serta pantau jumlahnya.</small>
          </div>
          <div class="d-flex align-items-center gap-2">
            <a href="{{ route('assets-inventory.create') }}" class="btn btn-brand btn-sm">
              <i class="bi bi-plus-lg"></i> Tambah Aset
            </a>
          </div>
        </div>

        <form action="{{ route('assets-inventory.index') }}" method="GET" class="row g-2 mb-3">
          <div class="col-md-7">
            <input
              type="text"
              name="search"
              value="{{ request('search') }}"
              class="form-control"
              placeholder="Cari nama aset, kategori, atau satuan..."
            >
          </div>
          <div class="col-md-5 d-flex gap-1">
            <button type="submit" class="btn btn-brand">Filter</button>
            <a href="{{ route('assets-inventory.index') }}" class="btn btn-outline-secondary">Reset</a>
          </div>
        </form>

        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead>
              <tr>
                <th>#</th>
                <th>Nama Aset</th>
                <th>Kategori</th>
                <th>Jumlah</th>
                <th>Min. Jumlah</th>
                <th>Status</th>
                <th class="text-end">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($assets as $index => $asset)
                @php
                  $stockFormatted = rtrim(rtrim(number_format((float) $asset->stock, 2, '.', ''), '0'), '.') . ' ' . $asset->unit;
                  $minStockFormatted = rtrim(rtrim(number_format((float) $asset->min_stock, 2, '.', ''), '0'), '.') . ' ' . $asset->unit;
                  $assetStatusLabel = (float) $asset->stock <= 0 ? 'Kosong' : ($asset->isLowStock() ? 'Perlu Perhatian' : 'Tersedia');
                @endphp
                <tr>
                  <td>{{ $assets->firstItem() + $index }}</td>
                  <td>
                    <div class="fw-semibold">{{ $asset->name }}</div>
                    @if ($asset->notes)
                      <small class="text-muted">{{ $asset->notes }}</small>
                    @endif
                  </td>
                  <td>{{ $asset->category ?? '-' }}</td>
                  <td>{{ $stockFormatted }}</td>
                  <td>{{ $minStockFormatted }}</td>
                  <td>
                    @if ((float) $asset->stock <= 0)
                      <span class="badge bg-danger">Kosong</span>
                    @elseif ($asset->isLowStock())
                      <span class="badge bg-warning text-dark">Perlu Perhatian</span>
                    @else
                      <span class="badge bg-success">Tersedia</span>
                    @endif
                  </td>
                  <td class="text-end text-nowrap">
                    <button
                      type="button"
                      class="btn btn-sm btn-outline-secondary btn-detail-asset"
                      data-bs-toggle="modal"
                      data-bs-target="#detailAssetModal"
                      data-name="{{ $asset->name }}"
                      data-category="{{ $asset->category ?? '-' }}"
                      data-stock="{{ $stockFormatted }}"
                      data-min-stock="{{ $minStockFormatted }}"
                      data-status="{{ $assetStatusLabel }}"
                      data-notes="{{ $asset->notes ?? '-' }}"
                    >
                      <i class="bi bi-eye"></i> Detail
                    </button>

                    <a href="{{ route('assets-inventory.edit', $asset) }}" class="btn btn-sm btn-outline-primary">
                      <i class="bi bi-pencil-square"></i> Edit
                    </a>

                    <button
                      type="button"
                      class="btn btn-sm btn-outline-danger btn-delete-asset"
                      data-bs-toggle="modal"
                      data-bs-target="#deleteAssetModal"
                      data-action="{{ route('assets-inventory.destroy', $asset) }}"
                      data-name="{{ $asset->name }}"
                      data-category="{{ $asset->category ?? '-' }}"
                      data-stock="{{ $stockFormatted }}"
                      data-min-stock="{{ $minStockFormatted }}"
                    >
                      <i class="bi bi-trash"></i>
                    </button>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="7" class="text-center text-muted py-4">Belum ada data aset inventaris yang sesuai.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="mt-3">
          {{ $assets->links() }}
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Detail Aset -->
<div class="modal fade" id="detailAssetModal" tabindex="-1" aria-labelledby="detailAssetModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" id="detailAssetModalLabel">
          <i class="bi bi-pc-display me-1 text-warning"></i> Detail Aset Inventaris
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <table class="table table-sm table-borderless mb-0">
          <tbody>
            <tr>
              <th class="text-muted" style="width: 38%;">Nama Aset</th>
              <td class="fw-semibold" id="detailAssetName">-</td>
            </tr>
            <tr>
              <th class="text-muted">Kategori</th>
              <td id="detailAssetCategory">-</td>
            </tr>
            <tr>
              <th class="text-muted">Jumlah Saat Ini</th>
              <td id="detailAssetStock">-</td>
            </tr>
            <tr>
              <th class="text-muted">Batas Min.</th>
              <td id="detailAssetMinStock">-</td>
            </tr>
            <tr>
              <th class="text-muted">Status</th>
              <td id="detailAssetStatus">-</td>
            </tr>
            <tr>
              <th class="text-muted">Catatan / Kondisi</th>
              <td id="detailAssetNotes">-</td>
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

<!-- Modal Konfirmasi Hapus Aset -->
<div class="modal fade" id="deleteAssetModal" tabindex="-1" aria-labelledby="deleteAssetModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header border-0 pb-0">
        <h5 class="modal-title fw-bold text-danger" id="deleteAssetModalLabel">
          <i class="bi bi-exclamation-triangle-fill me-1"></i> Konfirmasi Hapus Aset
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <div class="alert alert-warning py-2 small mb-3" role="alert">
          Data aset inventaris berikut akan dihapus permanen dari daftar:
        </div>
        <div class="p-3 rounded border bg-light small">
          <div class="mb-1"><strong>Nama Aset:</strong> <span id="deleteAssetName">-</span></div>
          <div class="mb-1"><strong>Kategori:</strong> <span id="deleteAssetCategory">-</span></div>
          <div><strong>Jumlah / Min.:</strong> <span id="deleteAssetStock">-</span> / <span id="deleteAssetMinStock">-</span></div>
        </div>
      </div>
      <div class="modal-footer border-0 pt-0">
        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
        <form id="deleteAssetForm" action="" method="POST" class="d-inline">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-danger btn-sm">
            <i class="bi bi-trash me-1"></i> Ya, Hapus Aset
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
    document.querySelectorAll('.btn-detail-asset').forEach(function (btn) {
      btn.addEventListener('click', function () {
        document.getElementById('detailAssetName').textContent = this.dataset.name || '-';
        document.getElementById('detailAssetCategory').textContent = this.dataset.category || '-';
        document.getElementById('detailAssetStock').textContent = this.dataset.stock || '-';
        document.getElementById('detailAssetMinStock').textContent = this.dataset.minStock || '-';
        document.getElementById('detailAssetStatus').textContent = this.dataset.status || '-';
        document.getElementById('detailAssetNotes').textContent = this.dataset.notes || '-';
      });
    });

    document.querySelectorAll('.btn-delete-asset').forEach(function (btn) {
      btn.addEventListener('click', function () {
        const form = document.getElementById('deleteAssetForm');
        form.setAttribute('action', this.dataset.action || '');
        document.getElementById('deleteAssetName').textContent = this.dataset.name || '-';
        document.getElementById('deleteAssetCategory').textContent = this.dataset.category || '-';
        document.getElementById('deleteAssetStock').textContent = this.dataset.stock || '-';
        document.getElementById('deleteAssetMinStock').textContent = this.dataset.minStock || '-';
      });
    });
  });
</script>
@endpush