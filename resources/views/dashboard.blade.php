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
      @yield('content')
    </section>

  </main>

  @include('layout.partials.footer')
  @include('layout.partials.scripts')

</body>
</html>