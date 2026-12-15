@php($role = Auth::user()?->role)

<aside id="sidebar" class="sidebar">
  <ul class="sidebar-nav" id="sidebar-nav">

    @if (in_array($role, ['owner', 'supervisor'], true))
      <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : 'collapsed' }}" href="{{ route('dashboard') }}">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li>
    @endif

    @if ($role === 'supervisor')
      <li class="nav-heading">Karyawan</li>
      <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('employees.*') ? 'active' : 'collapsed' }}" href="{{ route('employees.index') }}">
          <i class="bi bi-people"></i>
          <span>Data Karyawan</span>
        </a>
      </li>
    @endif

    @if (in_array($role, ['owner', 'supervisor', 'staff_kitchen'], true))
      <li class="nav-heading">Inventori &amp; Stok</li>

      <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('materials.*') ? 'active' : 'collapsed' }}" href="{{ route('materials.index') }}">
          <i class="bi bi-boxes"></i>
          <span>Bahan &amp; Kemasan</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('assets-inventory.*') ? 'active' : 'collapsed' }}" href="{{ route('assets-inventory.index') }}">
          <i class="bi bi-pc-display"></i>
          <span>Aset Inventaris</span>
        </a>
      </li>

      @if ($role === 'supervisor')
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : 'collapsed' }}" href="{{ route('products.index') }}">
            <i class="bi bi-cup-hot"></i>
            <span>Master Produk / Menu</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('stock-movements.create') ? 'active' : 'collapsed' }}" href="{{ route('stock-movements.create') }}">
            <i class="bi bi-arrow-left-right"></i>
            <span>Transaksi Inventori</span>
          </a>
        </li>
      @endif

      @if (in_array($role, ['supervisor', 'staff_kitchen'], true))
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('damages.*') ? 'active' : 'collapsed' }}" href="{{ route('damages.index') }}">
            <i class="bi bi-exclamation-triangle"></i>
            <span>Barang Rusak / Exp</span>
          </a>
        </li>
      @endif

      <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('stock-movements.index') ? 'active' : 'collapsed' }}" href="{{ route('stock-movements.index') }}">
          <i class="bi bi-clock-history"></i>
          <span>Riwayat Stok</span>
        </a>
      </li>
    @endif

    @if (in_array($role, ['kasir', 'supervisor'], true))
      <li class="nav-heading">Penjualan</li>
      <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('sales.create') || request()->routeIs('sales.index') || request()->routeIs('sales.show') ? 'active' : 'collapsed' }}" href="{{ route('sales.create') }}">
          <i class="bi bi-cart-check"></i>
          <span>Transaksi Penjualan</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('sales.daily-report') ? 'active' : 'collapsed' }}" href="{{ route('sales.daily-report') }}">
          <i class="bi bi-receipt-cutoff"></i>
          <span>Rekap Harian</span>
        </a>
      </li>
    @endif

    @if (in_array($role, ['owner', 'supervisor'], true))
      <li class="nav-heading">Laporan</li>
      <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : 'collapsed' }}" href="{{ route('reports.index') }}">
          <i class="bi bi-file-earmark-bar-graph"></i>
          <span>Laporan</span>
        </a>
      </li>
    @endif

  </ul>
</aside>