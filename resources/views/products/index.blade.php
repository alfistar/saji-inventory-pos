{{-- resources/views/products/index.blade.php --}}
@extends('layout.app')

@section('page_title', 'Master Produk / Menu Kasir')

@section('content')
<div class="row g-3">
  <div class="col-12">
    <div class="card">
      <div class="card-body pt-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <div>
            <h5 class="card-title p-0 m-0">Daftar Produk &amp; Komposisi Bahan</h5>
            <small class="text-muted">Kelola menu kasir, harga jual, serta takaran bahan/kemasan per porsi.</small>
          </div>
          <a href="{{ route('products.create') }}" class="btn btn-brand btn-sm">
            <i class="bi bi-plus-circle"></i> Tambah Produk
          </a>
        </div>

        <!-- Form filter pencarian SKU/nama/kategori dan status aktif -->
        <form action="{{ route('products.index') }}" method="GET" class="row g-2 mb-3">
          <div class="col-md-6">
            <input
              type="text"
              name="search"
              value="{{ request('search') }}"
              class="form-control"
              placeholder="Cari SKU, nama menu, atau kategori..."
            >
          </div>
          <div class="col-md-3">
            <select name="status" class="form-select">
              <option value="">Semua Status</option>
              <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif (Tampil di Kasir)</option>
              <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
            </select>
          </div>
          <div class="col-md-3 d-flex gap-1">
            <button type="submit" class="btn btn-brand w-100">Filter</button>
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Reset</a>
          </div>
        </form>

        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead>
              <tr>
                <th>#</th>
                <th>SKU</th>
                <th>Nama Menu</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Komposisi Bahan</th>
                <th>Status</th>
                <th class="text-end">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($products as $index => $product)
                @php
                  $priceFormatted = 'Rp ' . number_format((float) $product->price, 0, ',', '.');
                  $statusLabel = $product->is_active ? 'Aktif' : 'Nonaktif';
                  $compSummary = $product->compositions->map(function ($c) {
                      $name = $c->item->name ?? '-';
                      $unit = $c->item->unit ?? '';
                      return trim("{$name}: {$c->quantity_used} {$unit}");
                  })->implode(', ');
                @endphp
                <tr>
                  <td>{{ $products->firstItem() + $index }}</td>
                  <td><code>{{ $product->sku }}</code></td>
                  <td class="fw-semibold">{{ $product->name }}</td>
                  <td>{{ $product->category ?? '-' }}</td>
                  <td>{{ $priceFormatted }}</td>
                  <td>
                    @forelse ($product->compositions as $comp)
                      <span class="badge bg-light text-dark border mb-1">
                        {{ $comp->item->name ?? '-' }}: {{ $comp->quantity_used }} {{ $comp->item->unit ?? '' }}
                      </span>
                    @empty
                      <span class="text-muted small">Belum diatur</span>
                    @endforelse
                  </td>
                  <td>
                    <span class="badge {{ $product->is_active ? 'bg-success' : 'bg-secondary' }}">
                      {{ $statusLabel }}
                    </span>
                  </td>
                  <td class="text-end text-nowrap">
                    <button
                      type="button"
                      class="btn btn-sm btn-outline-secondary btn-detail-product"
                      data-bs-toggle="modal"
                      data-bs-target="#detailProductModal"
                      data-sku="{{ $product->sku }}"
                      data-name="{{ $product->name }}"
                      data-category="{{ $product->category ?? '-' }}"
                      data-price="{{ $priceFormatted }}"
                      data-status="{{ $statusLabel }}"
                      data-compositions="{{ $compSummary !== '' ? $compSummary : 'Belum ada komposisi bahan' }}"
                      data-notes="{{ $product->notes ?? '-' }}"
                    >
                      <i class="bi bi-eye"></i> Detail
                    </button>

                    <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-primary">
                      <i class="bi bi-pencil-square"></i> Edit
                    </a>

                    <button
                      type="button"
                      class="btn btn-sm btn-outline-danger btn-delete-product"
                      data-bs-toggle="modal"
                      data-bs-target="#deleteProductModal"
                      data-action="{{ route('products.destroy', $product) }}"
                      data-sku="{{ $product->sku }}"
                      data-name="{{ $product->name }}"
                      data-price="{{ $priceFormatted }}"
                    >
                      <i class="bi bi-trash"></i>
                    </button>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="8" class="text-center text-muted py-4">Belum ada data produk/menu.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="mt-3">
          {{ $products->links() }}
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Detail Produk & Komposisi Bahan -->
<div class="modal fade" id="detailProductModal" tabindex="-1" aria-labelledby="detailProductModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" id="detailProductModalLabel">
          <i class="bi bi-cup-hot me-1 text-warning"></i> Detail Produk &amp; Komposisi
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <table class="table table-sm table-borderless mb-0">
          <tbody>
            <tr>
              <th class="text-muted" style="width: 35%;">SKU</th>
              <td id="detailProdSku">-</td>
            </tr>
            <tr>
              <th class="text-muted">Nama Menu</th>
              <td class="fw-semibold" id="detailProdName">-</td>
            </tr>
            <tr>
              <th class="text-muted">Kategori</th>
              <td id="detailProdCategory">-</td>
            </tr>
            <tr>
              <th class="text-muted">Harga Jual</th>
              <td id="detailProdPrice">-</td>
            </tr>
            <tr>
              <th class="text-muted">Status</th>
              <td id="detailProdStatus">-</td>
            </tr>
            <tr>
              <th class="text-muted">Komposisi</th>
              <td id="detailProdCompositions">-</td>
            </tr>
            <tr>
              <th class="text-muted">Catatan</th>
              <td id="detailProdNotes">-</td>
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

<!-- Modal Konfirmasi Hapus Produk -->
<div class="modal fade" id="deleteProductModal" tabindex="-1" aria-labelledby="deleteProductModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header border-0 pb-0">
        <h5 class="modal-title fw-bold text-danger" id="deleteProductModalLabel">
          <i class="bi bi-exclamation-triangle-fill me-1"></i> Konfirmasi Hapus Produk
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <div class="alert alert-warning py-2 small mb-3" role="alert">
          Data produk berikut akan dihapus permanen beserta komposisi bahannya:
        </div>
        <div class="p-3 rounded border bg-light small">
          <div class="mb-1"><strong>SKU:</strong> <span id="deleteProdSku">-</span></div>
          <div class="mb-1"><strong>Nama Menu:</strong> <span id="deleteProdName">-</span></div>
          <div><strong>Harga:</strong> <span id="deleteProdPrice">-</span></div>
        </div>
      </div>
      <div class="modal-footer border-0 pt-0">
        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
        <form id="deleteProductForm" action="" method="POST" class="d-inline">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-danger btn-sm">
            <i class="bi bi-trash me-1"></i> Ya, Hapus Produk
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  // Isi data modal detail dan modal hapus produk secara dinamis
  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.btn-detail-product').forEach(function (btn) {
      btn.addEventListener('click', function () {
        document.getElementById('detailProdSku').textContent = this.dataset.sku || '-';
        document.getElementById('detailProdName').textContent = this.dataset.name || '-';
        document.getElementById('detailProdCategory').textContent = this.dataset.category || '-';
        document.getElementById('detailProdPrice').textContent = this.dataset.price || '-';
        document.getElementById('detailProdStatus').textContent = this.dataset.status || '-';
        document.getElementById('detailProdCompositions').textContent = this.dataset.compositions || '-';
        document.getElementById('detailProdNotes').textContent = this.dataset.notes || '-';
      });
    });

    document.querySelectorAll('.btn-delete-product').forEach(function (btn) {
      btn.addEventListener('click', function () {
        const form = document.getElementById('deleteProductForm');
        form.setAttribute('action', this.dataset.action || '');
        document.getElementById('deleteProdSku').textContent = this.dataset.sku || '-';
        document.getElementById('deleteProdName').textContent = this.dataset.name || '-';
        document.getElementById('deleteProdPrice').textContent = this.dataset.price || '-';
      });
    });
  });
</script>
@endpush