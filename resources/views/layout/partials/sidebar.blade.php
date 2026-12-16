@php
  $role = Auth::user()?->role;
  $can = fn (array $roles): bool => $role !== null && in_array($role, $roles, true);

  $allowEmp = $can(['supervisor', 'owner']);
  $allowMatView = $can(['owner', 'supervisor', 'staff_kitchen']);
  $allowAssetView = $can(['owner', 'supervisor', 'staff_kitchen']);
  $allowProducts = $can(['supervisor']);
  $allowStockCreate = $can(['supervisor']);
  $allowDamages = $can(['supervisor', 'staff_kitchen']);
  $allowStockHistory = $can(['owner', 'supervisor', 'staff_kitchen']);
  $allowSales = $can(['kasir', 'supervisor']);
  $allowDaily = $can(['kasir', 'supervisor']);
  $allowReports = $can(['owner', 'supervisor']);

  $hasInventorySection = $allowMatView || $allowAssetView || $allowProducts || $allowStockCreate || $allowDamages || $allowStockHistory;
  $hasSalesSection = $allowSales || $allowDaily;
@endphp

<aside id="sidebar" class="sidebar">
  <ul class="sidebar-nav" id="sidebar-nav">

    <li class="nav-item">
      <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : 'collapsed' }}" href="{{ route('dashboard') }}">
        <i class="bi bi-grid"></i>
        <span>Dashboard</span>
      </a>
    </li>

    @if ($allowEmp)
      <li class="nav-heading">Karyawan</li>
      <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('employees.*') ? 'active' : 'collapsed' }}" href="{{ route('employees.index') }}">
          <i class="bi bi-people"></i>
          <span>Data Karyawan</span>
        </a>
      </li>
    @endif

    @if ($hasInventorySection)
      <li class="nav-heading">Inventori &amp; Stok</li>

      @if ($allowMatView)
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('materials.*') ? 'active' : 'collapsed' }}" href="{{ route('materials.index') }}">
            <i class="bi bi-boxes"></i>
            <span>Bahan &amp; Kemasan</span>
          </a>
        </li>
      @endif

      @if ($allowAssetView)
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('assets-inventory.*') ? 'active' : 'collapsed' }}" href="{{ route('assets-inventory.index') }}">
            <i class="bi bi-pc-display"></i>
            <span>Aset Inventaris</span>
          </a>
        </li>
      @endif

      @if ($allowProducts)
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : 'collapsed' }}" href="{{ route('products.index') }}">
            <i class="bi bi-cup-hot"></i>
            <span>Master Produk / Menu</span>
          </a>
        </li>
      @endif

      @if ($allowStockCreate)
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('stock-movements.create') ? 'active' : 'collapsed' }}" href="{{ route('stock-movements.create') }}">
            <i class="bi bi-arrow-left-right"></i>
            <span>Transaksi Inventori</span>
          </a>
        </li>
      @endif

      @if ($allowDamages)
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('damages.*') ? 'active' : 'collapsed' }}" href="{{ route('damages.index') }}">
            <i class="bi bi-exclamation-triangle"></i>
            <span>Barang Rusak / Exp</span>
          </a>
        </li>
      @endif

      @if ($allowStockHistory)
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('stock-movements.index') ? 'active' : 'collapsed' }}" href="{{ route('stock-movements.index') }}">
            <i class="bi bi-clock-history"></i>
            <span>Riwayat Stok</span>
          </a>
        </li>
      @endif
    @endif

    @if ($hasSalesSection)
      <li class="nav-heading">Penjualan</li>

      @if ($allowSales)
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('sales.create') || request()->routeIs('sales.index') || request()->routeIs('sales.show') ? 'active' : 'collapsed' }}" href="{{ route('sales.create') }}">
            <i class="bi bi-cart-check"></i>
            <span>Transaksi Penjualan</span>
          </a>
        </li>
      @endif

      @if ($allowDaily)
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('sales.daily-report') ? 'active' : 'collapsed' }}" href="{{ route('sales.daily-report') }}">
            <i class="bi bi-receipt-cutoff"></i>
            <span>Rekap Harian</span>
          </a>
        </li>
      @endif
    @endif

    @if ($allowReports)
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