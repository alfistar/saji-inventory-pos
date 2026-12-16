<!DOCTYPE html>
<html lang="id">

@include('layout.partials.head')

<body>

  @include('layout.partials.header')
  @include('layout.partials.sidebar')

  <style>
    main svg,
    .section.dashboard svg,
    .pagination svg,
    nav[aria-label="Pagination Navigation"] svg {
      width: 1em !important;
      height: 1em !important;
      max-width: 20px !important;
      max-height: 20px !important;
      vertical-align: -0.125em;
    }
  </style>

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>@yield('page_title', 'App')</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
          <li class="breadcrumb-item active">@yield('page_title', 'App')</li>
        </ol>
      </nav>
    </div>

    @if (session('success'))
      <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill fs-5"></i>
        <div>{{ session('success') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
      </div>
    @endif

    @if (session('error'))
      <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm" role="alert">
        <i class="bi bi-exclamation-octagon-fill fs-5"></i>
        <div>{{ session('error') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
      </div>
    @endif

    <section class="section dashboard">
      @yield('content')
    </section>

  </main>

  @include('layout.partials.footer')
  @include('layout.partials.scripts')

</body>
</html>