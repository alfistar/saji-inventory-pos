<aside id="sidebar" class="sidebar">
  <ul class="sidebar-nav" id="sidebar-nav">

    <li class="nav-item">
      <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : 'collapsed' }}" href="{{ route('dashboard') }}">
        <i class="bi bi-grid"></i>
        <span>Dashboard</span>
      </a>
    </li>

    <li class="nav-heading">Master & Stok</li>

    <li class="nav-item">
      <a class="nav-link {{ request()->routeIs('items.*') ? 'active' : 'collapsed' }}" href="{{ route('items.index') }}">
        <i class="bi bi-boxes"></i>
        <span>Data Barang & Stok</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link {{ request()->routeIs('stock-movements.create') ? 'active' : 'collapsed' }}" href="#">
        <i class="bi bi-arrow-left-right"></i>
        <span>Transaksi Inventori</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link {{ request()->routeIs('damages.*') ? 'active' : 'collapsed' }}" href="#">
        <i class="bi bi-exclamation-triangle"></i>
        <span>Barang Rusak / Exp</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link {{ request()->routeIs('stock-movements.index') ? 'active' : 'collapsed' }}" href="#">
        <i class="bi bi-clock-history"></i>
        <span>Riwayat Stok</span>
      </a>
    </li>

    <li class="nav-heading">Operasional & Laporan</li>

    <li class="nav-item">
      <a class="nav-link {{ request()->routeIs('sales.*') ? 'active' : 'collapsed' }}" href="#">
        <i class="bi bi-cart-check"></i>
        <span>Transaksi Penjualan</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : 'collapsed' }}" href="#">
        <i class="bi bi-file-earmark-bar-graph"></i>
        <span>Laporan</span>
      </a>
    </li>

  </ul>
</aside>