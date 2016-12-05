
  <div class="header-v6 header-classic-white header-sticky">
    <!-- Navbar -->
    <div class="navbar mega-menu" role="navigation">
      <div class="container">
        <!-- Brand and toggle get grouped for better mobile display -->
        <div class="menu-container">
          <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-responsive-collapse">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>

          <!-- Navbar Brand -->
          <div class="navbar-brand">
            <a href="{{ url('/') }}">
              <img class="shrink-logo" src="{{ asset('assets/img/logo.png') }}" alt="{{ config('app.name', 'SCMS') }}">
            </a>
          </div>
          <!-- ENd Navbar Brand -->
        </div>

        <!-- Collect the nav links, forms, and other content for toggling -->
        <div class="collapse navbar-collapse navbar-responsive-collapse">
          <div class="menu-container">
            <ul class="nav navbar-nav">
              <li @if(Request::is('/')) class="active" @endif>
                <a href="{{ url('/') }}">
                  @lang('global.home')
                </a>
              </li>
              <li @if(Request::is('etkinlik*')) class="active" @endif>
                <a href="{{ url('etkinlikler') }}">
                  @lang('global.events')
                </a>
              </li>
              <li @if(Request::is('galeri*')) class="active" @endif>
                <a href="{{ url('galeriler') }}">
                  @lang('global.galleries')
                </a>
              </li>
              <li @if(Request::is('duyuru*')) class="active" @endif>
                <a href="{{ url('duyurular') }}">
                  @lang('global.announcements')
                </a>
              </li>
              @if (Auth::guest())
              <li><a href="{{ url('/giris') }}">@lang('global.login')</a></li>
              <li><a href="{{ url('/basvuru') }}">@lang('global.application_form')</a></li>
              @else
              <li class="dropdown">
                  <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false">
                      {{ Auth::user()->name }} <span class="caret"></span>
                  </a>

                  <ul class="dropdown-menu" role="menu">
                      <li>
                          <a href="{{ url('/cikis') }}"
                              onclick="event.preventDefault();
                                       document.getElementById('logout-form').submit();">
                              @lang('auth.logout')
                          </a>

                          <form id="logout-form" action="{{ url('/cikis') }}" method="POST" style="display: none;">
                              {{ csrf_field() }}
                          </form>
                      </li>
                  </ul>
              </li>
              @endif
            </ul>
          </div>
        </div><!--/navbar-collapse-->
      </div>
    </div>
    <!-- End Navbar -->
  </div>
