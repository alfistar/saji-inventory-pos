<header id="header" class="header fixed-top d-flex align-items-center">

  <div class="d-flex align-items-center justify-content-between">
    <a href="{{ route('dashboard') }}" class="logo d-flex align-items-center">
      <img src="{{ asset('assets/img/logo.png') }}" alt="Logo SAJI">
      <span class="d-none d-lg-block">SAJI</span>
    </a>
    <i class="bi bi-list toggle-sidebar-btn"></i>
  </div>

  <nav class="header-nav ms-auto">
    <ul class="d-flex align-items-center">
      <li class="nav-item dropdown pe-3">
        <a class="nav-link nav-profile d-flex align-items-center gap-2 pe-0" href="#" data-bs-toggle="dropdown">
          <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 36px; height: 36px; background-color: #FFEDD5; color: #EA580C; flex-shrink: 0;">
            <i class="bi bi-person-fill fs-6"></i>
          </span>
          <span class="d-none d-md-flex flex-column text-start lh-1">
            <span class="fw-semibold small">{{ Auth::user()->name }}</span>
            <span class="text-muted mt-1" style="font-size: 0.72rem;">{{ Auth::user()->role_label ?? 'User' }}</span>
          </span>
          <i class="bi bi-chevron-down small text-muted d-none d-md-inline"></i>
        </a>

        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile p-2" style="min-width: 220px;">
          <li class="dropdown-header px-2 py-2 rounded" style="background-color: #FFFDF9; border: 1px solid #FDE68A;">
            <div class="d-flex align-items-center gap-2">
              <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 34px; height: 34px; background-color: #FEF3C7; color: #EA580C; flex-shrink: 0;">
                <i class="bi bi-person-badge"></i>
              </span>
              <div class="text-start">
                <h6 class="mb-0 small fw-bold">{{ Auth::user()->name }}</h6>
                <small class="text-muted d-block">{{ Auth::user()->role_label ?? '-' }}</small>
                @if (!empty(Auth::user()->username))
                  <small class="text-muted d-block" style="font-size: 0.72rem;">@<span>{{ Auth::user()->username }}</span></small>
                @endif
              </div>
            </div>
          </li>
          <li><hr class="dropdown-divider my-2"></li>
          <li>
            <form action="{{ route('logout') }}" method="POST">
              @csrf
              <button type="submit" class="dropdown-item d-flex align-items-center gap-2 rounded text-danger">
                <i class="bi bi-box-arrow-right"></i>
                <span>Keluar</span>
              </button>
            </form>
          </li>
        </ul>
      </li>
    </ul>
  </nav>

</header>