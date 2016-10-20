<aside>
    <div id="sidebar" class="nav-collapse">
        <!-- sidebar menu start-->
        <div class="leftside-navigation">
            <ul class="sidebar-menu" id="nav-accordion">
                <li>
                    <a href="{{ url('management') }}" @if(Request::is('management')) class="active" @endif >
                        <i class="fa fa-home"></i>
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
                <li class="sub-menu">
                    <a href="javascript:;" @if(Request::is('management/team*')) class="active" @endif >
                        <i class="fa fa-list"></i>
                        <span>@lang('admin.teams')</span>
                    </a>
                    <ul class="sub">
                      <li @if(Request::is('management/team/add')) class="active" @endif >
                        <a href="{{ url('management/team/add') }}">
                          <i class="fa fa-plus"></i>
                          <span>@lang('admin.add_team')</span>
                        </a>
                      </li>
                      <li @if(Request::is('management/team/list')) class="active" @endif >
                        <a href="{{ url('management/team/list') }}">
                          <i class="fa fa-list"></i>
                          <span>@lang('admin.teams_list')</span>
                        </a>
                      </li>
                    </ul>
                </li>
                <li class="sub-menu">
                    <a href="javascript:;" @if(Request::is('management/department*')) class="active" @endif >
                        <i class="fa fa-list"></i>
                        <span>@lang('admin.departments')</span>
                    </a>
                    <ul class="sub">
                      <li @if(Request::is('management/department/add')) class="active" @endif >
                        <a href="{{ url('management/department/add') }}">
                          <i class="fa fa-plus"></i>
                          <span>@lang('admin.add_department')</span>
                        </a>
                      </li>
                      <li @if(Request::is('management/department/list')) class="active" @endif >
                        <a href="{{ url('management/department/list') }}">
                          <i class="fa fa-list"></i>
                          <span>@lang('admin.departments_list')</span>
                        </a>
                      </li>
                    </ul>
                </li>
                <li class="sub-menu">
                    <a href="javascript:;" @if(Request::is('management/event*')) class="active" @endif >
                        <i class="fa fa-calendar"></i>
                        <span>@lang('admin.events')</span>
                    </a>
                    <ul class="sub">
                      <li @if(Request::is('management/event/add')) class="active" @endif >
                        <a href="{{ url('management/event/add') }}">
                          <i class="fa fa-calendar-plus-o"></i>
                          <span>@lang('admin.add_event')</span>
                        </a>
                      </li>
                      <li @if(Request::is('management/event/list')) class="active" @endif >
                        <a href="{{ url('management/event/list') }}">
                          <i class="fa fa-calendar"></i>
                          <span>@lang('admin.events_list')</span>
                        </a>
                      </li>
                    </ul>
                </li>
                <li class="sub-menu">
                    <a href="javascript:;" @if(Request::is('management/gallery*')) class="active" @endif >
                        <i class="fa fa-picture-o"></i>
                        <span>@lang('admin.galleries')</span>
                    </a>
                    <ul class="sub">
                      <li @if(Request::is('management/gallery/add')) class="active" @endif >
                        <a href="{{ url('management/gallery/add') }}">
                          <i class="fa fa-plus"></i>
                          <span>@lang('admin.add_gallery')</span>
                        </a>
                      </li>
                      <li @if(Request::is('management/gallery/list')) class="active" @endif >
                        <a href="{{ url('management/gallery/list') }}">
                          <i class="fa fa-picture-o"></i>
                          <span>@lang('admin.galleries')</span>
                        </a>
                      </li>
                    </ul>
                </li>
                <li class="sub-menu">
                    <a href="javascript:;" @if(Request::is('management/announcement*')) class="active" @endif >
                        <i class="fa fa-bullhorn"></i>
                        <span>@lang('admin.announcements')</span>
                    </a>
                    <ul class="sub">
                      <li @if(Request::is('management/announcement/add')) class="active" @endif >
                        <a href="{{ url('management/announcement/add') }}">
                          <i class="fa fa-plus"></i>
                          <span>@lang('admin.add_announcement')</span>
                        </a>
                      </li>
                      <li @if(Request::is('management/announcement/list')) class="active" @endif >
                        <a href="{{ url('management/announcement/list') }}">
                          <i class="fa fa-list"></i>
                          <span>@lang('admin.announcements')</span>
                        </a>
                      </li>
                    </ul>
                </li>
                <li class="sub-menu">
                    <a href="javascript:;" @if(Request::is('management/meeting*')) class="active" @endif >
                        <i class="fa fa-file-text-o"></i>
                        <span>@lang('admin.meetings')</span>
                    </a>
                    <ul class="sub">
                      <li @if(Request::is('management/meeting/add')) class="active" @endif >
                        <a href="{{ url('management/meeting/add') }}">
                          <i class="fa fa-plus"></i>
                          <span>@lang('admin.add_meeting')</span>
                        </a>
                      </li>
                      <li @if(Request::is('management/meeting/list')) class="active" @endif >
                        <a href="{{ url('management/meeting/list') }}">
                          <i class="fa fa-list"></i>
                          <span>@lang('admin.meetings')</span>
                        </a>
                      </li>
                    </ul>
                </li>
            </ul>
          </div>
        <!-- sidebar menu end-->
    </div>
</aside>
