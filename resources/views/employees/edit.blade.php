@extends('layout.app')

@section('page_title', 'Edit Karyawan')

@section('content')
  <div class="card">
    <div class="card-body pt-3">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="card-title mb-0 p-0">Edit Data &amp; Akun Karyawan</h5>
        <a href="{{ route('employees.index') }}" class="btn btn-sm btn-outline-secondary">
          <i class="bi bi-arrow-left"></i> Kembali
        </a>
      </div>

      <form action="{{ route('employees.update', $employee) }}" method="POST" class="row g-3">
        @csrf
        @method('PUT')

        <div class="col-md-6">
          <label for="name" class="form-label">Nama Lengkap</label>
          <input type="text" id="name" name="name" value="{{ old('name', $employee->name) }}"
                 class="form-control @error('name') is-invalid @enderror" required>
          @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-md-6">
          <label for="username" class="form-label">Username</label>
          <input type="text" id="username" name="username" value="{{ old('username', $employee->username) }}"
                 class="form-control @error('username') is-invalid @enderror" required>
          @error('username')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-md-6">
          <label for="role" class="form-label">Peran (Role)</label>
          <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" required>
            @foreach ($roleOptions as $roleKey => $roleLabel)
              <option value="{{ $roleKey }}" @selected(old('role', $employee->role) === $roleKey)>{{ $roleLabel }}</option>
            @endforeach
          </select>
          @error('role')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-md-6">
          <label for="password" class="form-label">Password Baru (Opsional)</label>
          <input type="password" id="password" name="password"
                 class="form-control @error('password') is-invalid @enderror"
                 placeholder="Kosongkan jika tidak ingin mengganti password">
          @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-12">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                   @checked(old('is_active', $employee->is_active) == true)>
            <label class="form-check-label" for="is_active">
              Akun Aktif
            </label>
          </div>
        </div>

        <div class="col-12 d-flex gap-2">
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg"></i> Simpan Perubahan
          </button>
          <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
      </form>
    </div>
  </div>
@endsection