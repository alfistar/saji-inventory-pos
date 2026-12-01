@extends('layout.app')

@section('page_title', 'Master Bahan Baku & Kemasan')

@section('content')
<div class="row g-3">
  <div class="col-12">
    <div class="card">
      <div class="card-body pt-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <div>
            <h5 class="card-title p-0 m-0">Daftar Bahan Baku &amp; Kemasan</h5>
            <small class="text-muted">Kelola item bahan baku dan kemasan beserta batas stok minimum.</small>
          </div>
          <div class="d-flex align-items-center gap-2">
            <span class="badge bg-warning text-dark">Stok Minimum: {{ $lowStockCount }}</span>
            <a href="{{ route('materials.create') }}" class="btn btn-brand btn-sm">
              <i class="bi bi-plus-lg"></i> Tambah Bahan/Kemasan
            </a>
          </div>
        </div>

        <form action="{{ route('materials.index') }}" method="GET" class="row g-2 mb-3">
          <div class="col-md-4">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama, kategori, atau satuan...">
          </div>
          <div class="col-md-3">
            <select name="type" class="form-select">
              <option value="">Semua Jenis</option>
              @foreach ($typeOptions as $key => $label)
                <option value="{{ $key }}" {{ request('type') === $key ? 'selected' : '' }}>{{ $label }}</option>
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
            <a href="{{ route('materials.index') }}" class="btn btn-outline-secondary">Reset</a>
          </div>
        </form>

        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead>
              <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Jenis</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Min. Stok</th>
                <th>Status</th>
                <th>Exp Date</th>
                <th class="text-end">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($materials as $index => $item)
                <tr>
                  <td>{{ $materials->firstItem() + $index }}</td>
                  <td class="fw-semibold">{{ $item->name }}</td>
                  <td><span class="badge bg-light text-dark border">{{ $item->type_label }}</span></td>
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
                  <td>{{ $item->expired_at ? $item->expired_at->format('d/m/Y') : '-' }}</td>
                  <td class="text-end text-nowrap">
                    <a href="{{ route('materials.edit', $item) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                    <form action="{{ route('materials.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus item ini?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="9" class="text-center text-muted py-4">Belum ada data bahan baku atau kemasan.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="mt-3">{{ $materials->links() }}</div>
      </div>
    </div>
  </div>
</div>
@endsection