<aside>
    <div id="sidebar" class="nav-collapse">
        <!-- sidebar menu start-->
        <div class="leftside-navigation">
            <ul class="sidebar-menu" id="nav-accordion">
                <li>
                    <a href="{{ url('management') }}" @if(Request::is('management')) class="active" @endif >
                        <i class="fa fa-flag"></i>
                        <span>@lang('admin.home')</span>
                    </a>
                </li>
                <li class="sub-menu">
                    <a href="javascript:;" @if(Request::is('management/member*')) class="active" @endif >
                        <i class="fa fa-users"></i>
                        <span>@lang('admin.members')</span>
                    </a>
                    <ul class="sub">
                      <li @if(Request::is('management/member/list')) class="active" @endif >
                        <a href="{{ url('management/member/list') }}">
                          <i class="fa fa-users"></i>
                          <span>@lang('admin.member_list')</span>
                        </a>
                      </li>
                    </ul>
                </li>

                <li>
                  <a href="{{ url('/logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fa fa-sign-out"></i>
                    <span>@lang('admin.logout')</span>
                  </a>
                </li>
                <form id="logout-form" action="{{ url('/logout') }}" method="POST" style="display: none;">
                    {{ csrf_field() }}
                </form>
            </ul>
          </div>
        <!-- sidebar menu end-->
    </div>
</aside>
