<header class="main-header">
  <a href="{{ route('home') }}" class="logo">
    <span class="logo-mini">{!! \App\Models\Config::find(1)->app_name_abv !!}</span>
    <span class="logo-lg">{!! \App\Models\Config::find(1)->app_name !!}</span>
  </a>
  <nav class="navbar navbar-static-top">
    <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
      <span class="sr-only">Toggle navigation</span>
    </a>
    <div class="navbar-custom-menu">
      <ul class="nav navbar-nav">
        @if(Auth::check())
          <li class="dropdown user user-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              @if(Auth::user()->avatar && file_exists(Auth::user()->avatar))
                <img src="{{ asset(Auth::user()->avatar) }}" class="user-image">
              @else
                <img src="{{ asset('public/img/config/nopic.png') }}" class="user-image">
              @endif            
              <span class="hidden-xs">
                {{ Auth::user()->name ?? 'User' }}
              </span>
            </a>
            <ul class="dropdown-menu">
              <li class="user-header">
                @if(Auth::user()->avatar && file_exists(Auth::user()->avatar))
                  <img src="{{ asset(Auth::user()->avatar) }}" class="img-circle">
                @else
                  <img src="{{ asset('public/img/config/nopic.png') }}" class="img-circle">
                @endif
                <p>
                  {{ Auth::user()->name ?? 'User' }}
                  <small>Member Since {{ Auth::user()->created_at->format('M Y') }}</small>
                </p>
              </li>
              <li class="user-footer">
                <div class="pull-left">
                  <a href="{{ route('profile') }}" class="btn btn-default btn-flat">Profile</a>
                </div>
                <div class="pull-right">
                  <a href="{{ route('logout') }}" class="btn btn-default btn-flat" onclick="event.preventDefault();document.getElementById('logout-form').submit();">Logout</a>
                  <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                      {{ csrf_field() }}
                  </form>
                </div>
              </li>
            </ul>
          </li>
        @else
          <li>
            <a href="{{ route('login') }}" class="btn btn-default btn-flat">Login</a>
          </li>
          <li>
            <a href="{{ route('register') }}" class="btn btn-default btn-flat">Register</a>
          </li>
        @endif
      </ul>
    </div>
  </nav>
</header>