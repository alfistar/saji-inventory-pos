@extends('layout.app')

@section('page_title', 'Data Karyawan')

@section('content')
  @php
    $canManage = $canManageEmployees ?? (Auth::user()?->role === \App\Models\User::ROLE_SUPERVISOR);
  @endphp

  @if ($canManage && !empty($waMessage))
    <div class="card border-warning mb-3">
      <div class="card-body pt-3">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h6 class="card-title mb-0 p-0">Format Pesan WhatsApp Akun Karyawan</h6>
          <button type="button" class="btn btn-sm btn-outline-primary" onclick="copyWaMessage()">
            <i class="bi bi-clipboard"></i> Salin Pesan
          </button>
        </div>
        <textarea id="waMessageBox" class="form-control font-monospace small" rows="7" readonly>{{ $waMessage }}</textarea>
      </div>
    </div>
  @endif

  <div class="card">
    <div class="card-body pt-3">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
          <h5 class="card-title mb-0 p-0">Daftar Akun Karyawan</h5>
          @unless ($canManage)
            <small class="text-muted">Mode lihat saja (read-only) untuk Owner.</small>
          @endunless
        </div>
        @if ($canManage)
          <a href="{{ route('employees.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> Tambah Karyawan
          </a>
        @endif
      </div>

      <form method="GET" action="{{ route('employees.index') }}" class="row g-2 mb-3">
        <div class="col-md-5">
          <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari nama atau username...">
        </div>
        <div class="col-md-4">
          <select name="role" class="form-select form-select-sm">
            <option value="">Semua Peran</option>
            @foreach ($roleOptions as $roleKey => $roleName)
              <option value="{{ $roleKey }}" @selected(request('role') === $roleKey)>{{ $roleName }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3 d-flex gap-1">
          <button type="submit" class="btn btn-secondary btn-sm w-100">Filter</button>
          <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        </div>
      </form>

      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead>
            <tr>
              <th>Nama</th>
              <th>Username</th>
              <th>Peran</th>
              <th>Status</th>
              @if ($canManage)
                <th class="text-end">Aksi</th>
              @endif
            </tr>
          </thead>
          <tbody>
            @forelse ($employees as $employee)
              <tr>
                <td>{{ $employee->name }}</td>
                <td><code>{{ $employee->username }}</code></td>
                <td>{{ $employee->role_label }}</td>
                <td>
                  @if ($employee->is_active)
                    <span class="badge bg-success">Aktif</span>
                  @else
                    <span class="badge bg-secondary">Nonaktif</span>
                  @endif
                </td>
                @if ($canManage)
                  <td class="text-end text-nowrap">
                    <a href="{{ route('employees.wa-template', $employee) }}" class="btn btn-sm btn-outline-success">
                      Format WA
                    </a>
                    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-sm btn-outline-warning">
                      Edit
                    </a>
                    <form action="{{ route('employees.destroy', $employee) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data karyawan ini?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                  </td>
                @endif
              </tr>
            @empty
              <tr>
                <td colspan="{{ $canManage ? 5 : 4 }}" class="text-center text-muted">Belum ada data karyawan.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      {{ $employees->links() }}
    </div>
  </div>
@endsection

@push('scripts')
<script>
  function copyWaMessage() {
    const box = document.getElementById('waMessageBox');
    if (!box) return;
    box.select();
    navigator.clipboard?.writeText(box.value);
  }
</script>
@endpush