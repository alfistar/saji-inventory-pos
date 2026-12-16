<!DOCTYPE html>
<html lang="id">

@include('layout.partials.head')

<body>

  @include('layout.partials.header')
  @include('layout.partials.sidebar')

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>@yield('page_title', 'Dashboard')</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
          <li class="breadcrumb-item active">@yield('page_title', 'Dashboard')</li>
        </ol>
      </nav>
    </div>

    @if (session('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif

    @if (session('error'))
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif

    <section class="section dashboard">
      @hasSection('content')
        @yield('content')
      @else
        @php
          $role = Auth::user()?->role;
          $canAccess = fn (array $roles): bool => $role !== null && in_array($role, $roles, true);

          $allowSales = $canAccess(['kasir', 'supervisor']);
          $allowMaterials = $canAccess(['owner', 'supervisor', 'staff_kitchen']);
          $allowStockMovement = $canAccess(['supervisor']);
          $allowReports = $canAccess(['owner', 'supervisor']);
          $hasQuickActions = $allowSales || $allowMaterials || $allowStockMovement || $allowReports;
          $criticalStockItems = $criticalStockItems ?? collect();
          $criticalStockCount = $criticalStockCount ?? $criticalStockItems->count();
        @endphp

        <div class="row g-3">

          <!-- Total Barang Aktual -->
          <div class="col-xxl-3 col-md-6">
            <div class="card info-card">
              <div class="card-body">
                <h5 class="card-title">Total Barang <span>| Aktual</span></h5>
                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center" style="background-color: #FFEDD5; color: #EA580C;">
                    <i class="bi bi-boxes"></i>
                  </div>
                  <div class="ps-3">
                    <h6>{{ $totalItems }} Item</h6>
                    <span class="text-muted small pt-2">Bahan, kemasan &amp; aset</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Stok Minimum Aktual -->
          <div class="col-xxl-3 col-md-6">
            <div class="card info-card">
              <div class="card-body">
                <h5 class="card-title">Stok Minimum <span>| Aktual</span></h5>
                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center" style="background-color: #FEF3C7; color: #D97706;">
                    <i class="bi bi-exclamation-circle"></i>
                  </div>
                  <div class="ps-3">
                    <h6>{{ $lowStockCount }} Item</h6>
                    <span class="text-muted small pt-2">Perlu restok segera</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Barang Rusak / Exp Hari Ini -->
          <div class="col-xxl-3 col-md-6">
            <div class="card info-card">
              <div class="card-body">
                <h5 class="card-title">Barang Rusak / Exp <span>| Hari Ini</span></h5>
                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center" style="background-color: #FEF3C7; color: #EA580C;">
                    <i class="bi bi-exclamation-triangle"></i>
                  </div>
                  <div class="ps-3">
                    <h6>{{ $damageTodayCount }} Catatan</h6>
                    <span class="text-muted small pt-2">Hari ini</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Penjualan Hari Ini -->
          <div class="col-xxl-3 col-md-6">
            <div class="card info-card">
              <div class="card-body">
                <h5 class="card-title">Penjualan Hari Ini <span>| Aktual</span></h5>
                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center" style="background-color: #FFEDD5; color: #EA580C;">
                    <i class="bi bi-cash-stack"></i>
                  </div>
                  <div class="ps-3">
                    <h6>Rp {{ number_format($todaySalesTotal, 0, ',', '.') }}</h6>
                    <span class="text-muted small pt-2">Cash &amp; QRIS</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Akses Cepat -->
          @if ($hasQuickActions)
            <div class="col-12">
              <div class="card">
                <div class="card-body py-3">
                  <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <span class="fw-semibold small text-muted">Akses Cepat:</span>
                    <div class="d-flex flex-wrap gap-2">
                      @if ($allowSales)
                        <a href="{{ route('sales.create') }}" class="btn btn-sm btn-brand">
                          <i class="bi bi-cart-check"></i> Kasir Penjualan
                        </a>
                      @endif
                      @if ($allowMaterials)
                        <a href="{{ route('materials.index') }}" class="btn btn-sm btn-outline-primary">
                          <i class="bi bi-boxes"></i> Bahan &amp; Kemasan
                        </a>
                      @endif
                      @if ($allowStockMovement)
                        <a href="{{ route('stock-movements.create') }}" class="btn btn-sm btn-outline-secondary">
                          <i class="bi bi-arrow-left-right"></i> Catat Transaksi
                        </a>
                      @endif
                      @if ($allowReports)
                        <a href="{{ route('reports.index') }}" class="btn btn-sm btn-outline-secondary">
                          <i class="bi bi-file-earmark-bar-graph"></i> Lihat Laporan
                        </a>
                      @endif
                    </div>
                  </div>
                </div>
              </div>
            </div>
          @endif

          <!-- Diagram 1: Line Chart Tren Penjualan 7 Hari Terakhir -->
          <div class="col-lg-8">
            <div class="card h-100">
              <div class="card-body">
                <h5 class="card-title">Tren Penjualan 7 Hari Terakhir <span>| Aktual</span></h5>
                <div style="height: 280px;">
                  <canvas id="salesTrendChart"></canvas>
                </div>
              </div>
            </div>
          </div>

          <!-- Diagram 2: Doughnut Chart Komposisi Jenis Barang -->
          <div class="col-lg-4">
            <div class="card h-100">
              <div class="card-body">
                <h5 class="card-title">Komposisi Jenis Stok <span>| Aktual</span></h5>
                <div style="height: 280px;">
                  <canvas id="itemCompositionChart"></canvas>
                </div>
              </div>
            </div>
          </div>

          <!-- Daftar Barang Habis & Stok Minimum -->
          <div class="col-12">
            <div class="card">
              <div class="card-body pt-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                  <div>
                    <h5 class="card-title p-0 m-0">Daftar Barang Habis &amp; Stok Minimum <span>| Aktual</span></h5>
                    <small class="text-muted">Barang yang stoknya habis atau menyentuh batas minimum dan perlu segera restok.</small>
                  </div>
                  <span class="badge bg-warning text-dark">{{ $criticalStockCount }} Barang Perlu Perhatian</span>
                </div>

                @if ($criticalStockItems->isEmpty())
                  <div class="alert alert-success py-2 px-3 mb-0 small">
                    Semua barang inventori berada di atas batas stok minimum.
                  </div>
                @else
                  <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle mb-0">
                      <thead>
                        <tr>
                          <th>#</th>
                          <th>Nama Barang</th>
                          <th>Jenis</th>
                          <th>Kategori</th>
                          <th>Stok</th>
                          <th>Min. Stok</th>
                          <th>Status</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach ($criticalStockItems as $idx => $critItem)
                          @php
                            $isOut = (float) $critItem->stock <= 0;
                            $stockFmt = rtrim(rtrim(number_format((float) $critItem->stock, 2, '.', ''), '0'), '.') . ($critItem->unit ? ' ' . $critItem->unit : '');
                            $minFmt = rtrim(rtrim(number_format((float) $critItem->min_stock, 2, '.', ''), '0'), '.') . ($critItem->unit ? ' ' . $critItem->unit : '');
                          @endphp
                          <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td class="fw-semibold">{{ $critItem->name }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $critItem->type_label ?? ucfirst((string) $critItem->type) }}</span></td>
                            <td>{{ $critItem->category ?? '-' }}</td>
                            <td class="fw-semibold">{{ $stockFmt }}</td>
                            <td>{{ $minFmt }}</td>
                            <td>
                              @if ($isOut)
                                <span class="badge bg-danger">Habis</span>
                              @else
                                <span class="badge bg-warning text-dark">Stok Minimum</span>
                              @endif
                            </td>
                          </tr>
                        @endforeach
                      </tbody>
                    </table>
                  </div>
                @endif
              </div>
            </div>
          </div>

        </div>
      @endif
    </section>

  </main>

  @include('layout.partials.footer')
  @include('layout.partials.scripts')

  @unless (View::hasSection('content'))
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        const trendCanvas = document.getElementById('salesTrendChart');
        if (trendCanvas) {
          new Chart(trendCanvas, {
            type: 'line',
            data: {
              labels: @json($trendLabels),
              datasets: [{
                label: 'Penjualan (Ribu Rp)',
                data: @json($trendValues),
                borderColor: '#F97316',
                backgroundColor: 'rgba(249, 115, 22, 0.14)',
                fill: true,
                tension: 0.35,
                pointBackgroundColor: '#EA580C',
                pointRadius: 4
              }]
            },
            options: {
              responsive: true,
              maintainAspectRatio: false,
              plugins: { legend: { display: false } },
              scales: {
                y: { beginAtZero: true, grid: { color: '#F1F5F9' } },
                x: { grid: { display: false } }
              }
            }
          });
        }

        const compositionCanvas = document.getElementById('itemCompositionChart');
        if (compositionCanvas) {
          new Chart(compositionCanvas, {
            type: 'doughnut',
            data: {
              labels: ['Bahan Baku', 'Kemasan', 'Aset Inventaris'],
              datasets: [{
                data: [{{ $bahanCount }}, {{ $kemasanCount }}, {{ $asetCount }}],
                backgroundColor: ['#F97316', '#FBBF24', '#1D4ED8'],
                borderWidth: 1
              }]
            },
            options: {
              responsive: true,
              maintainAspectRatio: false,
              plugins: { legend: { position: 'bottom' } }
            }
          });
        }
      });
    </script>
  @endunless

</body>
</html>