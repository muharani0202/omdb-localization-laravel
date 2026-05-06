<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>{{ __('regis.title') }} &mdash; OMDB</title>

  <!-- General CSS Files -->
  <link rel="stylesheet" href="{{ asset('assets/modules/bootstrap/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/modules/fontawesome/css/all.min.css') }}">

  <!-- CSS Libraries -->
  <link rel="stylesheet" href="{{ asset('assets/modules/jquery-selectric/selectric.css') }}">

  <!-- Template CSS -->
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/components.css') }}">

  <!-- Start GA -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=UA-94034622-3"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'UA-94034622-3');
  </script>
  <!-- /END GA -->
</head>

<body>
  <div id="app">
    <section class="section">
      <div class="container mt-5">
        <div class="row">
          <div class="col-12 col-sm-10 offset-sm-1 col-md-8 offset-md-2 col-lg-8 offset-lg-2 col-xl-8 offset-xl-2">

            <div class="login-brand">
              <img src="{{ asset('assets/img/stisla-fill.svg') }}" alt="logo" width="100" class="shadow-light rounded-circle">
            </div>

            <div class="card card-primary">

              <div class="card-header d-flex justify-content-between align-items-center w-100">
                <h4 class="mb-0">{{ __('regis.title') }}</h4>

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
                <form method="POST" action="{{ url('/register') }}">
                  @csrf

                  <div class="form-group">
                    <label for="name">{{ __('regis.full_name') }}</label>
                    <input
                      id="name"
                      type="text"
                      class="form-control"
                      name="name"
                      value="{{ old('name') }}"
                    >

                    @error('name')
                      <span class="text-danger text-sm">{{ $message }}</span>
                    @enderror
                  </div>

                  <div class="form-group">
                    <label for="email">{{ __('regis.email') }}</label>
                    <input
                      id="email"
                      type="email"
                      class="form-control"
                      name="email"
                      value="{{ old('email') }}"
                    >

                    @error('email')
                      <span class="text-danger text-sm">{{ $message }}</span>
                    @enderror
                  </div>

                  <div class="row">
                    <div class="form-group col-6">
                      <label for="password" class="d-block">{{ __('regis.password') }}</label>

                      <input
                        id="password"
                        type="password"
                        class="form-control pwstrength"
                        data-indicator="pwindicator"
                        name="password"
                      >

                      <div id="pwindicator" class="pwindicator">
                        <div class="bar"></div>
                        <div class="label"></div>
                      </div>

                      @error('password')
                        <span class="text-danger text-sm">{{ $message }}</span>
                      @enderror
                    </div>

                    <div class="form-group col-6">
                      <label for="password2" class="d-block">
                        {{ __('regis.password_confirmation') }}
                      </label>

                      <input
                        id="password2"
                        type="password"
                        class="form-control"
                        name="password_confirmation"
                      >
                    </div>
                  </div>

                  <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-lg btn-block">
                      {{ __('regis.title') }}
                    </button>
                  </div>
                </form>
              </div>
            </div>

            <div class="mt-5 text-muted text-center">
              {{ __('regis.already_have_account') }}
              <a href="{{ route('login') }}">{{ __('regis.login_here') }}</a>
            </div>

            <div class="simple-footer">
              {{ __('regis.copyright') }} &copy; Stisla
              <span id="year"></span>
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
  <script src="{{ asset('assets/modules/jquery-pwstrength/jquery.pwstrength.min.js') }}"></script>
  <script src="{{ asset('assets/modules/jquery-selectric/jquery.selectric.min.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- Page Specific JS File -->
  <script src="{{ asset('assets/js/page/auth-register.js') }}"></script>

  <!-- Template JS File -->
  <script src="{{ asset('assets/js/scripts.js') }}"></script>
  <script src="{{ asset('assets/js/custom.js') }}"></script>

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