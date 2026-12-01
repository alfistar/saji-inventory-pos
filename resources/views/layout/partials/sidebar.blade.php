<aside id="sidebar" class="sidebar">
  <ul class="sidebar-nav" id="sidebar-nav">

    <!-- Menu utama dashboard -->
    <li class="nav-item">
      <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : 'collapsed' }}" href="{{ route('dashboard') }}">
        <i class="bi bi-grid"></i>
        <span>Dashboard</span>
      </a>
    </li>

    <li class="nav-heading">Master &amp; Stok</li>

    <!-- Master bahan baku & kemasan -->
    <li class="nav-item">
      <a class="nav-link {{ request()->routeIs('materials.*') ? 'active' : 'collapsed' }}" href="{{ route('materials.index') }}">
        <i class="bi bi-boxes"></i>
        <span>Bahan &amp; Kemasan</span>
      </a>
    </li>

    <!-- Master aset inventaris kafe -->
    <li class="nav-item">
      <a class="nav-link {{ request()->routeIs('assets-inventory.*') ? 'active' : 'collapsed' }}" href="{{ route('assets-inventory.index') }}">
        <i class="bi bi-pc-display"></i>
        <span>Aset Inventaris</span>
      </a>
    </li>

    <!-- Master produk / menu kasir + komposisi bahan -->
    <li class="nav-item">
      <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : 'collapsed' }}" href="{{ route('products.index') }}">
        <i class="bi bi-cup-hot"></i>
        <span>Master Produk / Menu</span>
      </a>
    </li>

    <!-- Form transaksi mutasi stok -->
    <li class="nav-item">
      <a class="nav-link {{ request()->routeIs('stock-movements.create') ? 'active' : 'collapsed' }}" href="{{ route('stock-movements.create') }}">
        <i class="bi bi-arrow-left-right"></i>
        <span>Transaksi Inventori</span>
      </a>
    </li>

    <!-- Pencatatan barang rusak / kedaluwarsa -->
    <li class="nav-item">
      <a class="nav-link {{ request()->routeIs('damages.*') ? 'active' : 'collapsed' }}" href="{{ route('damages.index') }}">
        <i class="bi bi-exclamation-triangle"></i>
        <span>Barang Rusak / Exp</span>
      </a>
    </li>

    <!-- Riwayat pergerakan stok -->
    <li class="nav-item">
      <a class="nav-link {{ request()->routeIs('stock-movements.index') ? 'active' : 'collapsed' }}" href="{{ route('stock-movements.index') }}">
        <i class="bi bi-clock-history"></i>
        <span>Riwayat Stok</span>
      </a>
    </li>

    <li class="nav-heading">Operasional &amp; Laporan</li>

    <!-- Kasir penjualan -->
    <li class="nav-item">
      {{-- <a class="nav-link {{ request()->routeIs('sales.*') ? 'active' : 'collapsed' }}" href="{{ route('sales.create') }}"> --}}
        <i class="bi bi-cart-check"></i>
        <span>Transaksi Penjualan</span>
      </a>
    </li>

    <!-- Laporan stok & penjualan -->
    <li class="nav-item">
      {{-- <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : 'collapsed' }}" href="{{ route('reports.index') }}"> --}}
        <i class="bi bi-file-earmark-bar-graph"></i>
        <span>Laporan</span>
      </a>
    </li>

  </ul>
</aside>