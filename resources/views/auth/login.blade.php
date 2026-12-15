<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Login - SAJI</title>

  <!-- Favicons -->
  <link href="{{ asset('assets/img/logo.png') }}" rel="icon">
  <link href="{{ asset('assets/img/logo.png') }}" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/remixicon/remixicon.css') }}" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

  <!-- Custom Theme SAJI -->
  <link href="{{ asset('css/saji-theme.css') }}" rel="stylesheet">
</head>

<body>

  <main>
    <div class="container">

      <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

              <div class="d-flex justify-content-center py-4">
                <a href="{{ url('/') }}" class="logo-login d-flex align-items-center w-auto">
                  <img src="{{ asset('assets/img/logo.png') }}" alt="Logo SAJI">
                </a>
              </div><!-- End Logo -->

              <div class="card mb-3 w-100">
                <div class="card-body">

                  <div class="pt-4 pb-2">
                    <h5 class="card-title text-center pb-0 fs-4">SELAMAT DATANG</h5>
                    <p class="text-center small text-muted">Masukkan username &amp; password akun operasional</p>
                  </div>

                  @if ($errors->any())
                    <div class="alert alert-danger py-2 small" role="alert">
                      {{ $errors->first() }}
                    </div>
                  @endif

                  <form action="{{ route('login.attempt') }}" method="POST" class="row g-3 needs-validation" novalidate>
                    @csrf

                    <div class="col-12">
                      <label for="username" class="form-label">Username</label>
                      <div class="input-group has-validation">
                        <span class="input-group-text" id="inputGroupPrepend"><i class="bi bi-person"></i></span>
                        <input
                          type="text"
                          name="username"
                          value="{{ old('username') }}"
                          class="form-control @error('username') is-invalid @enderror"
                          id="username"
                          placeholder="Masukkan username"
                          autocomplete="username"
                          required
                          autofocus
                        >
                        <div class="invalid-feedback">
                          @error('username')
                            {{ $message }}
                          @else
                            Masukkan username yang valid.
                          @enderror
                        </div>
                      </div>
                    </div>

                    <div class="col-12">
                      <label for="password" class="form-label">Password</label>
                      <div class="input-group has-validation">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>

                        <div class="password-wrapper">
                          <input
                            type="password"
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            id="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                          >
                          <button
                            type="button"
                            class="password-toggle-btn"
                            id="togglePassword"
                            aria-label="Tampilkan atau sembunyikan password"
                            title="Tampilkan / Sembunyikan Password"
                          >
                            <i class="bi bi-eye" id="togglePasswordIcon"></i>
                          </button>
                        </div>

                        <div class="invalid-feedback">
                          @error('password')
                            {{ $message }}
                          @else
                            Masukkan password Anda.
                          @enderror
                        </div>
                      </div>
                    </div>

                    <div class="col-12">
                      <button class="btn btn-brand w-100" type="submit">Login</button>
                    </div>
                  </form>

                </div>
              </div>

              <div class="credits small text-muted">
                &copy; {{ date('Y') }} <strong><span>SAJI</span></strong>. Sistem Administrasi dan Jejak Inventori.
              </div>

            </div>
          </div>
        </div>
      </section>

    </div>
  </main><!-- End #main -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center">
    <i class="bi bi-arrow-up-short"></i>
  </a>

  <!-- Vendor JS Files -->
  <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

  <!-- Template Main JS File -->
  <script src="{{ asset('assets/js/main.js') }}"></script>

  <!-- Toggle tampil/sembunyi password & ganti ikon mata -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const togglePasswordBtn = document.getElementById('togglePassword');
      const passwordInput = document.getElementById('password');
      const togglePasswordIcon = document.getElementById('togglePasswordIcon');

      if (togglePasswordBtn && passwordInput && togglePasswordIcon) {
        togglePasswordBtn.addEventListener('click', function () {
          const isPassword = passwordInput.getAttribute('type') === 'password';
          passwordInput.setAttribute('type', isPassword ? 'text' : 'password');

          togglePasswordIcon.classList.toggle('bi-eye', !isPassword);
          togglePasswordIcon.classList.toggle('bi-eye-slash', isPassword);
        });
      }
    });
  </script>

</body>

</html>