<nav class="navbar navbar-expand-lg main-navbar">
  <form class="form-inline mr-auto">
    <ul class="navbar-nav mr-3">
      <li>
        <a href="#" data-toggle="sidebar" class="nav-link nav-link-lg">
          <i class="fas fa-bars"></i>
        </a>
      </li>
    </ul>
  </form>

  <ul class="navbar-nav navbar-right align-items-center">

    <li class="nav-item mr-3 d-flex align-items-center">
      <a href="{{ route('language.change', 'id') }}"
        class="btn btn-sm mr-1 border {{ app()->getLocale() == 'id' ? 'btn-light' : 'btn-primary' }}">
        ID
      </a>

      <a href="{{ route('language.change', 'en') }}"
        class="btn btn-sm border {{ app()->getLocale() == 'en' ? 'btn-light' : 'btn-primary' }}">
        EN
      </a>
    </li>

    <li class="dropdown">
      <a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user">
        <img alt="image" src="{{ asset('assets/img/avatar/avatar-1.png') }}" class="rounded-circle mr-1">
        <div class="d-sm-none d-lg-inline-block">
          {{ __('messages.hi') }}, rani
        </div>
      </a>

      <div class="dropdown-menu dropdown-menu-right">
        <div class="dropdown-title">{{ __('messages.logged_in') }}</div>

        <div class="dropdown-divider"></div>

        <form action="{{ route('signout') }}" method="POST">
          @csrf
          <button type="submit"
                  class="dropdown-item has-icon text-danger"
                  style="border:none;background:none;width:100%;text-align:left;">
            <i class="fas fa-sign-out-alt"></i>
            {{ __('messages.logout') }}
          </button>
        </form>
      </div>
    </li>
  </ul>
</nav>