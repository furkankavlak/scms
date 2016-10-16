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
                      <li @if(Request::is('management/member/applications')) class="active" @endif >
                        <a href="{{ url('management/member/applications') }}">
                          <i class="fa fa-user-plus"></i>
                          <span>@lang('admin.applications')</span>
                        </a>
                      </li>
                      <li @if(Request::is('management/member/list')) class="active" @endif >
                        <a href="{{ url('management/member/list') }}">
                          <i class="fa fa-users"></i>
                          <span>@lang('admin.member_list')</span>
                        </a>
                      </li>
                    </ul>
                </li>
            </ul>
          </div>
        <!-- sidebar menu end-->
    </div>
</aside>
