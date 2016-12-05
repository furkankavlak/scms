<aside>
    <div id="sidebar" class="nav-collapse">
        <!-- sidebar menu start-->
        <div class="leftside-navigation">
            <ul class="sidebar-menu" id="nav-accordion">
                <li>
                    <a href="{{ url('management') }}" @if(Request::is('management')) class="active" @endif >
                        <i class="fa fa-home"></i>
                        <span>@lang('global.home')</span>
                    </a>
                </li>
                <li class="sub-menu">
                    <a href="javascript:;" @if(Request::is('management/member*')) class="active" @endif >
                        <i class="fa fa-users"></i>
                        <span>@lang('global.members')</span>
                    </a>
                    <ul class="sub">
                      <li @if(Request::is('management/member/applications')) class="active" @endif >
                        <a href="{{ url('management/member/applications') }}">
                          <i class="fa fa-user-plus"></i>
                          <span>@lang('global.applications')</span>
                        </a>
                      </li>
                      <li @if(Request::is('management/member/list')) class="active" @endif >
                        <a href="{{ url('management/member/list') }}">
                          <i class="fa fa-users"></i>
                          <span>@lang('global.member_list')</span>
                        </a>
                      </li>
                    </ul>
                </li>
                <li class="sub-menu">
                    <a href="javascript:;" @if(Request::is('management/team*')) class="active" @endif >
                        <i class="fa fa-list"></i>
                        <span>@lang('global.teams')</span>
                    </a>
                    <ul class="sub">
                      <li @if(Request::is('management/team/add')) class="active" @endif >
                        <a href="{{ url('management/team/add') }}">
                          <i class="fa fa-plus"></i>
                          <span>@lang('global.add_team')</span>
                        </a>
                      </li>
                      <li @if(Request::is('management/team/list')) class="active" @endif >
                        <a href="{{ url('management/team/list') }}">
                          <i class="fa fa-list"></i>
                          <span>@lang('global.teams_list')</span>
                        </a>
                      </li>
                    </ul>
                </li>
                <li class="sub-menu">
                    <a href="javascript:;" @if(Request::is('management/department*')) class="active" @endif >
                        <i class="fa fa-graduation-cap"></i>
                        <span>@lang('global.departments')</span>
                    </a>
                    <ul class="sub">
                      <li @if(Request::is('management/department/add')) class="active" @endif >
                        <a href="{{ url('management/department/add') }}">
                          <i class="fa fa-plus"></i>
                          <span>@lang('global.add_department')</span>
                        </a>
                      </li>
                      <li @if(Request::is('management/department/list')) class="active" @endif >
                        <a href="{{ url('management/department/list') }}">
                          <i class="fa fa-list"></i>
                          <span>@lang('global.departments_list')</span>
                        </a>
                      </li>
                    </ul>
                </li>
                <li class="sub-menu">
                    <a href="javascript:;" @if(Request::is('management/event*')) class="active" @endif >
                        <i class="fa fa-calendar"></i>
                        <span>@lang('global.events')</span>
                    </a>
                    <ul class="sub">
                      <li @if(Request::is('management/event/add')) class="active" @endif >
                        <a href="{{ url('management/event/add') }}">
                          <i class="fa fa-calendar-plus-o"></i>
                          <span>@lang('global.add_event')</span>
                        </a>
                      </li>
                      <li @if(Request::is('management/event/list')) class="active" @endif >
                        <a href="{{ url('management/event/list') }}">
                          <i class="fa fa-calendar"></i>
                          <span>@lang('global.events_list')</span>
                        </a>
                      </li>
                    </ul>
                </li>
                <li class="sub-menu">
                    <a href="javascript:;" @if(Request::is('management/gallery*')) class="active" @endif >
                        <i class="fa fa-picture-o"></i>
                        <span>@lang('global.galleries')</span>
                    </a>
                    <ul class="sub">
                      <li @if(Request::is('management/gallery/add')) class="active" @endif >
                        <a href="{{ url('management/gallery/add') }}">
                          <i class="fa fa-plus"></i>
                          <span>@lang('global.add_gallery')</span>
                        </a>
                      </li>
                      <li @if(Request::is('management/gallery/list')) class="active" @endif >
                        <a href="{{ url('management/gallery/list') }}">
                          <i class="fa fa-picture-o"></i>
                          <span>@lang('global.galleries')</span>
                        </a>
                      </li>
                    </ul>
                </li>
                <li class="sub-menu">
                    <a href="javascript:;" @if(Request::is('management/slide*')) class="active" @endif >
                        <i class="fa fa-picture-o"></i>
                        <span>@lang('global.slides')</span>
                    </a>
                    <ul class="sub">
                      <li @if(Request::is('management/slide/add')) class="active" @endif >
                        <a href="{{ url('management/slide/add') }}">
                          <i class="fa fa-calendar-plus-o"></i>
                          <span>@lang('global.add_slide')</span>
                        </a>
                      </li>
                      <li @if(Request::is('management/slide/list')) class="active" @endif >
                        <a href="{{ url('management/slide/list') }}">
                          <i class="fa fa-calendar"></i>
                          <span>@lang('global.slides')</span>
                        </a>
                      </li>
                    </ul>
                </li>
                <li class="sub-menu">
                    <a href="javascript:;" @if(Request::is('management/announcement*')) class="active" @endif >
                        <i class="fa fa-bullhorn"></i>
                        <span>@lang('global.announcements')</span>
                    </a>
                    <ul class="sub">
                      <li @if(Request::is('management/announcement/add')) class="active" @endif >
                        <a href="{{ url('management/announcement/add') }}">
                          <i class="fa fa-plus"></i>
                          <span>@lang('global.add_announcement')</span>
                        </a>
                      </li>
                      <li @if(Request::is('management/announcement/list')) class="active" @endif >
                        <a href="{{ url('management/announcement/list') }}">
                          <i class="fa fa-list"></i>
                          <span>@lang('global.announcements')</span>
                        </a>
                      </li>
                    </ul>
                </li>
                <li class="sub-menu">
                    <a href="javascript:;" @if(Request::is('management/meeting*')) class="active" @endif >
                        <i class="fa fa-file-text-o"></i>
                        <span>@lang('global.meetings')</span>
                    </a>
                    <ul class="sub">
                      <li @if(Request::is('management/meeting/add')) class="active" @endif >
                        <a href="{{ url('management/meeting/add') }}">
                          <i class="fa fa-plus"></i>
                          <span>@lang('global.add_meeting')</span>
                        </a>
                      </li>
                      <li @if(Request::is('management/meeting/list')) class="active" @endif >
                        <a href="{{ url('management/meeting/list') }}">
                          <i class="fa fa-list"></i>
                          <span>@lang('global.meetings')</span>
                        </a>
                      </li>
                    </ul>
                </li>
                <li>
                    <a href="{{ url('management/settings') }}" @if(Request::is('management/setting*')) class="active" @endif >
                        <i class="fa fa-cogs"></i>
                        <span>@lang('global.settings')</span>
                    </a>
                </li>
            </ul>
          </div>
        <!-- sidebar menu end-->
    </div>
</aside>
