{{-- resources/views/assets-inventory/index.blade.php --}}
@extends('layout.app')

@section('page_title', 'Master Aset Inventaris Cafe')

@section('content')
<div class="card">
  <div class="card-body pt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h5 class="card-title p-0 m-0">Daftar Aset Inventaris Cafe</h5>
        <small class="text-muted">Kelola peralatan dan aset inventaris operasional kafe.</small>
      </div>
      <a href="{{ route('assets-inventory.create') }}" class="btn btn-brand btn-sm">
        <i class="bi bi-plus-lg"></i> Tambah Aset
      </a>
    </div>

    <form action="{{ route('assets-inventory.index') }}" method="GET" class="row g-2 mb-3">
      <div class="col-md-6">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama aset, kategori, atau satuan...">
      </div>
      <div class="col-md-4 d-flex gap-1">
        <button type="submit" class="btn btn-brand">Cari</button>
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
            <th>Catatan</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($assets as $index => $asset)
            <tr>
              <td>{{ $assets->firstItem() + $index }}</td>
              <td class="fw-semibold">{{ $asset->name }}</td>
              <td>{{ $asset->category ?? '-' }}</td>
              <td>{{ rtrim(rtrim(number_format((float) $asset->stock, 2, '.', ''), '0'), '.') }} {{ $asset->unit }}</td>
              <td>{{ $asset->notes ?? '-' }}</td>
              <td class="text-end text-nowrap">
                <a href="{{ route('assets-inventory.edit', $asset) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                <form action="{{ route('assets-inventory.destroy', $asset) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus aset ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center text-muted py-4">Belum ada data aset inventaris.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-3">{{ $assets->links() }}</div>
  </div>
</div>
@endsection