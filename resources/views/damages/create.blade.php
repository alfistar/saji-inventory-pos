@extends('layout.app')

@section('page_title', 'Catat Barang Rusak / Kedaluwarsa')

@section('content')
<div class="card">
  <div class="card-body pt-4">
    <h5 class="card-title p-0 mb-3">Form Barang Rusak / Kedaluwarsa</h5>
    <form action="{{ route('damages.store') }}" method="POST" class="row g-3">
      @csrf
      <div class="col-md-6">
        <label class="form-label">Barang <span class="text-danger">*</span></label>
        <!-- Pilih barang yang mengalami rusak atau kedaluwarsa -->
        <select name="item_id" class="form-select @error('item_id') is-invalid @enderror" required>
          <option value="">Pilih barang</option>
          @foreach ($items as $item)
            <option value="{{ $item->id }}" {{ old('item_id') == $item->id ? 'selected' : '' }}>
              {{ $item->name }} (Stok: {{ $item->stock }} {{ $item->unit }})
            </option>
          @endforeach
        </select>
        @error('item_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="col-md-3">
        <label class="form-label">Jumlah <span class="text-danger">*</span></label>
        <input type="number" step="0.01" min="0.01" name="quantity" value="{{ old('quantity') }}" class="form-control @error('quantity') is-invalid @enderror" required>
        @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="col-md-3">
        <label class="form-label">Tanggal Kejadian</label>
        <input type="datetime-local" name="occurred_at" value="{{ old('occurred_at', now()->format('Y-m-d\TH:i')) }}" class="form-control">
      </div>

      <div class="col-12">
        <label class="form-label">Alasan Rusak / Kedaluwarsa <span class="text-danger">*</span></label>
        <textarea name="notes" rows="2" class="form-control @error('notes') is-invalid @enderror" placeholder="Contoh: Susu cair melewati tanggal exp / cup penyok" required>{{ old('notes') }}</textarea>
        @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="col-12 d-flex gap-2">
        <button type="submit" class="btn btn-brand">Simpan &amp; Potong Stok</button>
        <a href="{{ route('damages.index') }}" class="btn btn-outline-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection