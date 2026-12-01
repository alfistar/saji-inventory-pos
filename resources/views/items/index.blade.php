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
                  <td>{{ rtrim(rtrim(number_format((float) $item->stock, 2, '.', ''), '0'), '.') }} {{ $item->unit }}</td>
                  <td>{{ rtrim(rtrim(number_format((float) $item->min_stock, 2, '.', ''), '0'), '.') }} {{ $item->unit }}</td>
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
                      {{ $item->expired_at->format('d/m/Y') }}
                      @if ($item->isExpired())
                        <span class="badge bg-danger ms-1">Exp</span>
                      @elseif ($item->isExpiringSoon())
                        <span class="badge bg-warning text-dark ms-1">Dekat Exp</span>
                      @endif
                    @else
                      <span class="text-muted">-</span>
                    @endif
                  </td>
                  <td class="text-end">
                    <a href="{{ route('items.edit', $item) }}" class="btn btn-sm btn-outline-primary">
                      <i class="bi bi-pencil-square"></i> Edit
                    </a>
                    <form action="{{ route('items.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data barang ini?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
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
@endsection