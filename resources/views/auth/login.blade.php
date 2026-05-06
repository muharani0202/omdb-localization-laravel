<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>{{ __('auth.login') }} &mdash; OMDB</title>

  <!-- General CSS Files -->
  <link rel="stylesheet" href="{{ asset('assets/modules/bootstrap/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/modules/fontawesome/css/all.min.css') }}">

  <!-- CSS Libraries -->
  <link rel="stylesheet" href="{{ asset('assets/modules/bootstrap-social/bootstrap-social.css') }}">

  <!-- Template CSS -->
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/components.css') }}">
</head>

<body>
  <div id="app">
    <section class="section">
      <div class="container mt-5">
        <div class="row">
          <div class="col-12 col-sm-8 offset-sm-2 col-md-6 offset-md-3 col-lg-6 offset-lg-3 col-xl-4 offset-xl-4">

            <div class="login-brand">
              <img src="{{ asset('assets/img/stisla-fill.svg') }}" alt="logo" width="100" class="shadow-light rounded-circle">
            </div>

            <div class="card card-primary">

              <div class="card-header d-flex justify-content-between align-items-center w-100">
                <h4 class="mb-0">{{ __('auth.login') }}</h4>

                <div>
                  <a href="{{ route('language.switch', 'id') }}"
                     class="btn btn-sm {{ app()->getLocale() == 'id' ? 'btn-primary' : 'btn-light' }}">
                    ID
                  </a>

                  <a href="{{ route('language.switch', 'en') }}"
                     class="btn btn-sm {{ app()->getLocale() == 'en' ? 'btn-primary' : 'btn-light' }}">
                    EN
                  </a>
                </div>
              </div>

              <div class="card-body">
                <form method="POST" action="{{ route('signin') }}" class="needs-validation" novalidate="">
                  @csrf

                  <div class="form-group">
                    <label for="email">{{ __('auth.email') }}</label>

                    <input
                      type="email"
                      class="form-control"
                      name="email"
                      tabindex="1"
                      value="{{ old('email') }}"
                    >

                    @error('email')
                      <span class="text-sm text-danger">{{ $message }}</span>
                    @enderror
                  </div>

                  <div class="form-group">
                    <div class="d-block">
                      <label for="password" class="control-label">{{ __('auth.password') }}</label>
                    </div>

                    <input
                      type="password"
                      class="form-control"
                      name="password"
                      tabindex="2"
                    >

                    @error('password')
                      <span class="text-sm text-danger">{{ $message }}</span>
                    @enderror
                  </div>

                  <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-lg btn-block" tabindex="4">
                      {{ __('auth.login') }}
                    </button>
                  </div>
                </form>
              </div>
            </div>

            <div class="mt-5 text-muted text-center">
              {{ __('auth.dont_have_account') }}
              <a href="{{ url('/register') }}">{{ __('auth.create_one') }}</a>
            </div>

            <div class="simple-footer">
              {{ __('auth.copyright') }} &copy; Stisla <span id="year"></span>
            </div>

          </div>
        </div>
      </div>
    </section>
  </div>

  <!-- General JS Scripts -->
  <script src="{{ asset('assets/modules/jquery.min.js') }}"></script>
  <script src="{{ asset('assets/modules/popper.js') }}"></script>
  <script src="{{ asset('assets/modules/tooltip.js') }}"></script>
  <script src="{{ asset('assets/modules/bootstrap/js/bootstrap.min.js') }}"></script>
  <script src="{{ asset('assets/modules/nicescroll/jquery.nicescroll.min.js') }}"></script>
  <script src="{{ asset('assets/modules/moment.min.js') }}"></script>
  <script src="{{ asset('assets/js/stisla.js') }}"></script>

  <!-- JS Libraries -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- Template JS File -->
  <script src="{{ asset('assets/js/scripts.js') }}"></script>
  <script src="{{ asset('assets/js/custom.js') }}"></script>

  @if(session()->has('success'))
    <script>
      Swal.fire({
        text: "{{ session()->get('success') }}",
        icon: 'success',
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000
      });
    </script>
  @endif

  @if(session()->has('error'))
    <script>
      Swal.fire({
        text: "{{ session()->get('error') }}",
        icon: 'error',
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000
      });
    </script>
  @endif

  <script>
    document.getElementById('year').innerHTML = new Date().getFullYear();
  </script>
</body>
</html>