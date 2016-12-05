
<div id="footer-v6" class="footer-v6">
  <div class="footer">
    <div class="container">
      <div class="row">
        <!-- About Us -->
        <div class="col-md-6 sm-margin-bottom-40">
          <div class="heading-footer"><h2>@lang('global.about_us')</h2></div>
          <p>{{ Setting::get('about_us') }}</p>
        </div>
        <!-- End About Us -->

        <div class="col-md-3 sm-margin-bottom-40">
          <ul class="list-unstyled footer-link-list">
            <li>
              <a href="{{ url('/') }}">
                @lang('global.home')
              </a>
            </li>
            <li>
              <a href="{{ url('etkinlikler') }}">
                @lang('global.events')
              </a>
            </li>
            <li>
              <a href="{{ url('galeriler') }}">
                @lang('global.galleries')
              </a>
            </li>
            <li>
              <a href="{{ url('duyurular') }}">
                @lang('global.announcements')
              </a>
            </li>
            @if (Auth::guest())
            <li><a href="{{ url('/giris') }}">@lang('global.login')</a></li>
            <li><a href="{{ url('/basvuru') }}">@lang('global.application_form')</a></li>
            @endif
          </ul>
        </div>

        <!-- Contacts -->
        <div class="col-md-3">
          <div class="heading-footer"><h2>@lang('global.contact_us')</h2></div>
          <ul class="list-unstyled contacts">
            <li>
              <i class="radius-3x fa fa-map-marker"></i>
              {!! Setting::get('address') !!}
            </li>
            <li>
              <i class="radius-3x fa fa-globe"></i>
              <a href="mailto:{{ Setting::get('email') }}">{{ Setting::get('email') }}</a><br>
              <a href="http://{{ Setting::get('web') }}">{{ Setting::get('web') }}</a>
            </li>
          </ul>
        </div>
        <!-- End Contacts -->
      </div>
    </div><!--/container -->
  </div>

  <div class="copyright">
    <div class="container">
      <div class="row">
        <div class="col-md-8 sm-margon-bottom-10">
          <ul class="list-inline terms-menu">
            <li class="silver">Copyright &copy; 2016 - @lang('global.all_rights_reserved')</li>
            <li><a href="#">@lang('global.contact_us')</a></li>
          </ul>
        </div>
        <div class="col-md-4">
          <ul class="list-inline dark-social pull-right space-bottom-0">
            @if(Setting::get('social_facebook'))
            <li>
              <a data-placement="top" data-toggle="tooltip" class="tooltips" data-original-title="Facebook" href="{{ Setting::get('social_facebook') }}" target="_blank">
                <i class="fa fa-facebook"></i>
              </a>
            </li>
            @endif
            @if(Setting::get('social_twitter'))
            <li>
              <a data-placement="top" data-toggle="tooltip" class="tooltips" data-original-title="Twitter" href="{{ Setting::get('social_twitter') }}" target="_blank">
                <i class="fa fa-twitter"></i>
              </a>
            </li>
            @endif
            @if(Setting::get('social_instagram'))
            <li>
              <a data-placement="top" data-toggle="tooltip" class="tooltips" data-original-title="Instagram" href="{{ Setting::get('social_instagram') }}" target="_blank">
                <i class="fa fa-instagram"></i>
              </a>
            </li>
            @endif
            @if(Setting::get('social_trello'))
            <li>
              <a data-placement="top" data-toggle="tooltip" class="tooltips" data-original-title="Trello" href="{{ Setting::get('social_trello') }}" target="_blank">
                <i class="fa fa-trello"></i>
              </a>
            </li>
            @endif
            @if(Setting::get('social_slack'))
            <li>
              <a data-placement="top" data-toggle="tooltip" class="tooltips" data-original-title="Slack" href="{{ Setting::get('social_slack') }}" target="_blank">
                <i class="fa fa-slack"></i>
              </a>
            </li>
            @endif
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>
