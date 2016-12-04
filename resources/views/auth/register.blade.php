<!--
<div class="container">
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-default">
                <div class="panel-heading">@lang('auth.register')</div>
                <div class="panel-body">
                    <form class="form-horizontal" role="form" method="POST" action="{{ url('/register') }}">
                        {{ csrf_field() }}

                        <div class="form-group{{ $errors->has('name') ? ' has-error' : '' }}">
                            <label for="name" class="col-md-4 control-label">@lang('auth.name')</label>

                            <div class="col-md-6">
                                <input id="name" type="text" class="form-control" name="name" value="{{ old('name') }}" required autofocus>

                                @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group{{ $errors->has('student_number') ? ' has-error' : '' }}">
                            <label for="student_number" class="col-md-4 control-label">@lang('auth.student_number')</label>

                            <div class="col-md-6">
                                <input id="student_number" type="text" class="form-control" name="student_number" value="{{ old('student_number') }}" required>

                                @if ($errors->has('student_number'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('student_number') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group{{ $errors->has('department') ? ' has-error' : '' }}">
                            <label for="department" class="col-md-4 control-label">@lang('auth.department')</label>

                            <div class="col-md-6">
                                <select class="form-control" name="department">
                                  <option value="0"></option>
                                  @foreach(App\Department::all() as $department)
                                  <option value="{{ $department['id'] }}"{{ $department['id']==old('department') ? ' selected':'' }}>{{ $department['name'] }}</option>
                                  @endforeach
                                </select>

                                @if ($errors->has('department'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('department') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group{{ $errors->has('grade') ? ' has-error' : '' }}">
                            <label for="grade" class="col-md-4 control-label">@lang('auth.grade')</label>

                            <div class="col-md-6">
                                <select class="form-control" name="grade">
                                  @foreach(App\User::getGrades() as $key => $grade)
                                  <option value="{{ $key }}"{{ $key==old('grade') ? ' selected':'' }}>{{ $grade }}</option>
                                  @endforeach
                                </select>

                                @if ($errors->has('grade'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('grade') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group{{ $errors->has('gender') ? ' has-error' : '' }}">
                            <label for="gender" class="col-md-4 control-label">@lang('auth.gender')</label>

                            <div class="col-md-6">
                                <select class="form-control" name="gender">
                                  @foreach(App\User::getGenders() as $key => $gender)
                                  <option value="{{ $key }}"{{ $key==old('gender') ? ' selected':'' }}>{{ $gender }}</option>
                                  @endforeach
                                </select>

                                @if ($errors->has('gender'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('gender') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group{{ $errors->has('birthday') ? ' has-error' : '' }}">
                            <label for="birthday" class="col-md-4 control-label">@lang('auth.birthday')</label>

                            <div class="col-md-6">
                                <input id="birthday" type="text" class="form-control" name="birthday" value="{{ old('birthday') }}" required>

                                @if ($errors->has('birthday'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('birthday') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group{{ $errors->has('phone') ? ' has-error' : '' }}">
                            <label for="phone" class="col-md-4 control-label">@lang('auth.phone')</label>

                            <div class="col-md-6">
                                <input id="phone" type="text" class="form-control" name="phone" value="{{ old('phone') }}" required>

                                @if ($errors->has('phone'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('phone') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
                            <label for="email" class="col-md-4 control-label">E-Mail Address</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required>

                                @if ($errors->has('email'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
                            <label for="password" class="col-md-4 control-label">Password</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control" name="password" required>

                                @if ($errors->has('password'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group{{ $errors->has('password_confirmation') ? ' has-error' : '' }}">
                            <label for="password-confirm" class="col-md-4 control-label">Confirm Password</label>

                            <div class="col-md-6">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required>

                                @if ($errors->has('password_confirmation'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('password_confirmation') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group{{ $errors->has('whatsapp') ? ' has-error' : '' }}">

                            <div class="col-md-offset-4">

                                <label for="whatsapp">
                                  <input id="whatsapp" type="checkbox" name="whatsapp" value="1" {{ old('whatsapp') ? ' checked':'' }}>
                                  @lang('auth.whatsapp')
                                </label>

                                @if ($errors->has('whatsapp'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('whatsapp') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-md-6 col-md-offset-4">
                                <button type="submit" class="btn btn-primary">
                                    @lang('auth.submit')
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
-->



<!DOCTYPE html>
<!--[if IE 8]> <html lang="en" class="ie8"> <![endif]-->
<!--[if IE 9]> <html lang="en" class="ie9"> <![endif]-->
<!--[if !IE]><!--> <html lang="en"> <!--<![endif]-->
<head>
	<title>Regsitration 2 | Unify - Responsive Website Template</title>

	<!-- Meta -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="">
	<meta name="author" content="">

	<!-- Favicon -->
	<link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

	<!-- Web Fonts -->
	<link rel="stylesheet" type="text/css" href="//fonts.googleapis.com/css?family=Open+Sans:400,300,700&amp;subset=cyrillic,latin">

	<!-- CSS Global Compulsory -->
	<link rel="stylesheet" href="{{ asset('assets/plugins/bootstrap/css/bootstrap.min.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

	<!-- CSS Implementing Plugins -->
	<link rel="stylesheet" href="{{ asset('assets/plugins/animate.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/plugins/line-icons/line-icons.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/plugins/font-awesome/css/font-awesome.min.css') }}">

	<!-- CSS Page Style -->
	<link rel="stylesheet" href="{{ asset('assets/css/pages/page_log_reg_v4.css') }}">

	<!-- CSS Customization -->
	<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
</head>
<body>
	<!--=== Content Part ===-->
	<div class="container-fluid">
		<div class="row equal-height-columns">
			<div class="col-md-6 col-sm-6 hidden-xs image-block equal-height-column"></div>

			<div class="col-md-6 col-sm-6 form-block equal-height-column text-center">
				<div class="reg-block">
					<a href="{{ url('./') }}">
						<img src="{{ asset('assets/img/logo.png') }}" alt="" style="width: 70%">
					</a>
					<h2 class="margin-bottom-30">@lang('global.application_form')</h2>

					<form class="form-horizontal" role="form" method="POST" action="{{ url('/register') }}">
						{{ csrf_field() }}

            @if ($errors->has('name'))
                <span class="help-block">
                    <strong>{{ $errors->first('name') }}</strong>
                </span>
            @endif
	          <div class="input-group margin-bottom-20{{ $errors->has('name') ? ' has-error' : '' }}">
							<span class="input-group-addon rounded-left"><i class="icon-user color-green"></i></span>
	            <input id="name" type="text" class="form-control" name="name" value="{{ old('name') }}" placeholder="@lang('auth.name')" required autofocus>
	          </div>

            @if ($errors->has('student_number'))
                <span class="help-block">
                    <strong>{{ $errors->first('student_number') }}</strong>
                </span>
            @endif
	          <div class="input-group margin-bottom-20{{ $errors->has('student_number') ? ' has-error' : '' }}">
							<span class="input-group-addon rounded-left"><i class="fa fa-id-card-o color-green"></i></span>
	            <input id="student_number" type="text" class="form-control" name="student_number" value="{{ old('student_number') }}" placeholder="@lang('auth.student_number')" required>
	          </div>

            @if ($errors->has('department'))
                <span class="help-block">
                    <strong>{{ $errors->first('department') }}</strong>
                </span>
            @endif
	          <div class="input-group margin-bottom-20{{ $errors->has('department') ? ' has-error' : '' }}">
							<span class="input-group-addon rounded-left"><i class="fa fa-building-o color-green"></i></span>
	            <select class="form-control" name="department">
	              <option value="" disabled selected>@lang('auth.department')</option>
	              @foreach(App\Department::all() as $department)
	              <option value="{{ $department['id'] }}"{{ $department['id']==old('department') ? ' selected':'' }}>{{ $department['name'] }}</option>
	              @endforeach
	            </select>
	          </div>

            @if ($errors->has('grade'))
                <span class="help-block">
                    <strong>{{ $errors->first('grade') }}</strong>
                </span>
            @endif
	          <div class="input-group margin-bottom-20{{ $errors->has('grade') ? ' has-error' : '' }}">
							<span class="input-group-addon rounded-left"><i class="fa fa-graduation-cap color-green"></i></span>
	            <select class="form-control" name="grade">
	              <option value="" disabled selected>@lang('auth.grade')</option>
	              @foreach(App\User::getGrades() as $key => $grade)
	              <option value="{{ $key }}"{{ old('grade') && $key==old('grade') ? ' selected':'' }}>@lang('auth.'.$grade)</option>
	              @endforeach
	            </select>
	          </div>

            @if ($errors->has('gender'))
                <span class="help-block">
                    <strong>{{ $errors->first('gender') }}</strong>
                </span>
            @endif
	          <div class="input-group margin-bottom-20{{ $errors->has('gender') ? ' has-error' : '' }}">
							<span class="input-group-addon rounded-left"><i class="fa fa-venus-mars color-green"></i></span>
	            <select class="form-control" name="gender">
	              <option value="" disabled selected>@lang('auth.gender')</option>
	              @foreach(App\User::getGenders() as $key => $gender)
	              <option value="{{ $key }}"{{ $key==old('gender') ? ' selected':'' }}>@lang('auth.'.$gender)</option>
	              @endforeach
	            </select>
	          </div>

            @if ($errors->has('birthday'))
                <span class="help-block">
                    <strong>{{ $errors->first('birthday') }}</strong>
                </span>
            @endif
	          <div class="input-group margin-bottom-20{{ $errors->has('birthday') ? ' has-error' : '' }}">
							<span class="input-group-addon rounded-left"><i class="fa fa-birthday-cake color-green"></i></span>
	            <!-- <input id="birthday" type="text" class="form-control" name="birthday" value="{{ old('birthday') }}" placeholder="@lang('auth.birthday')" required> -->
							<div class="row">
								<div class="col-xs-2 nopadding">
			            <select class="form-control" name="b_day">
			              <option value="" disabled selected>@lang('auth.day')</option>
			              @for($i=1;$i<=31;$i++)
			              <option value="{{ $i }}"{{ $i==old('b_day') ? ' selected':'' }}>{{ $i }}</option>
			              @endfor
			            </select>
								</div>
								<div class="col-xs-6 nopadding">
			            <select class="form-control" name="b_month">
			              <option value="" disabled selected>@lang('auth.month')</option>
			              @for($i=1;$i<=12;$i++)
			              <option value="{{ $i }}"{{ $i==old('b_month') ? ' selected':'' }}>@lang('auth.month_'.$i)</option>
			              @endfor
			            </select>
								</div>
								<div class="col-xs-4 nopadding">
			            <select class="form-control" name="b_year">
			              <option value="" disabled selected>@lang('auth.year')</option>
			              @for($i=Carbon\Carbon::now()->year;$i>=1960;$i--)
			              <option value="{{ $i }}"{{ $i==old('b_year') ? ' selected':'' }}>{{ $i }}</option>
			              @endfor
			            </select>
								</div>
							</div>
	          </div>

            @if ($errors->has('phone'))
                <span class="help-block">
                    <strong>{{ $errors->first('phone') }}</strong>
                </span>
            @endif
	          <div class="input-group margin-bottom-20{{ $errors->has('phone') ? ' has-error' : '' }}">
							<span class="input-group-addon rounded-left"><i class="fa fa-phone color-green"></i></span>
	            <input id="phone" type="text" class="form-control" name="phone" value="{{ old('phone') }}" placeholder="@lang('auth.phone')" required>
	          </div>

            @if ($errors->has('email'))
                <span class="help-block">
                    <strong>{{ $errors->first('email') }}</strong>
                </span>
            @endif
	          <div class="input-group margin-bottom-20{{ $errors->has('email') ? ' has-error' : '' }}">
							<span class="input-group-addon rounded-left"><i class="icon-envelope color-green"></i></span>
	            <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" placeholder="@lang('auth.email')" required>
	          </div>

            @if ($errors->has('password'))
                <span class="help-block">
                    <strong>{{ $errors->first('password') }}</strong>
                </span>
            @endif
	          <div class="input-group margin-bottom-20{{ $errors->has('password') ? ' has-error' : '' }}">
							<span class="input-group-addon rounded-left"><i class="icon-lock color-green"></i></span>
	            <input id="password" type="password" class="form-control" name="password" placeholder="@lang('auth.password')" required>
	          </div>

            @if ($errors->has('password_confirmation'))
                <span class="help-block">
                    <strong>{{ $errors->first('password_confirmation') }}</strong>
                </span>
            @endif
	          <div class="input-group margin-bottom-20{{ $errors->has('password_confirmation') ? ' has-error' : '' }}">
							<span class="input-group-addon rounded-left"><i class="icon-lock color-green"></i></span>
	            <input id="password-confirm" type="password" class="form-control" name="password_confirmation" placeholder="@lang('auth.confirm_password')" required>
	          </div>

            @if ($errors->has('whatsapp'))
                <span class="help-block">
                    <strong>{{ $errors->first('whatsapp') }}</strong>
                </span>
            @endif
	          <div class="checkbox margin-bottom-30{{ $errors->has('whatsapp') ? ' has-error' : '' }}">
	            <label for="whatsapp">
	              <input id="whatsapp" type="checkbox" name="whatsapp" value="1" {{ old('whatsapp') ? ' checked':'' }}>
	              @lang('auth.whatsapp')
	            </label>
	          </div>
						<button type="submit" class="btn-u btn-block rounded">@lang('auth.apply')</button>
					</form>
				</div>
			</div>
		</div>
	</div><!--/container-->
	<!--=== End Content Part ===-->

	<!--=== Sticky Footer ===-->
	<div class="container sticky-footer">
		<ul class="list-unstyled list-inline social-links margin-bottom-30">
			@if(Setting::get('social_facebook'))
			<li>
				<a href="{{ Setting::get('social_facebook') }}" target="_blank">
					<i class="icon-custom icon rounded-x icon-bg-u fa fa-facebook"></i>
				</a>
			</li>
			@endif
			@if(Setting::get('social_twitter'))
			<li>
				<a href="{{ Setting::get('social_twitter') }}" target="_blank">
					<i class="icon-custom icon rounded-x icon-bg-u fa fa-twitter"></i>
				</a>
			</li>
			@endif
			@if(Setting::get('social_instagram'))
			<li>
				<a href="{{ Setting::get('social_instagram') }}" target="_blank">
					<i class="icon-custom icon rounded-x icon-bg-u fa fa-instagram"></i>
				</a>
			</li>
			@endif
			@if(Setting::get('social_trello'))
			<li>
				<a href="{{ Setting::get('social_trello') }}" target="_blank">
					<i class="icon-custom icon rounded-x icon-bg-u fa fa-trello"></i>
				</a>
			</li>
			@endif
			@if(Setting::get('social_slack'))
			<li>
				<a href="{{ Setting::get('social_slack') }}" target="_blank">
					<i class="icon-custom icon rounded-x icon-bg-u fa fa-slack"></i>
				</a>
			</li>
			@endif
		</ul>
		<p class="copyright-space">
			Copyright &copy; 2016 - @lang('global.all_rights_reserved')
		</p>
	</div>
	<!--=== End Sticky Footer ===-->

	<!-- JS Global Compulsory -->
	<script src="{{ asset('assets/plugins/jquery/jquery.min.js') }}"></script>
	<script src="{{ asset('assets/plugins/jquery/jquery-migrate.min.js') }}"></script>
	<script src="{{ asset('assets/plugins/bootstrap/js/bootstrap.min.js') }}"></script>

	<!-- JS Implementing Plugins -->
	<script src="{{ asset('assets/plugins/back-to-top.js') }}"></script>
	<script src="{{ asset('assets/plugins/backstretch/jquery.backstretch.min.js') }}"></script>

	<!-- JS Customization -->
	<script src="{{ asset('assets/js/custom.js') }}"></script>

	<!-- JS Page Level -->
	<script src="{{ asset('assets/js/app.js') }}"></script>
	<script>
		jQuery(document).ready(function() {
			App.init();
		});
	</script>
	<script>
		$(".image-block").backstretch([
			"{{ asset('assets/img/register-1.jpg') }}",
			"{{ asset('assets/img/register-2.jpg') }}",
			"{{ asset('assets/img/register-3.jpg') }}",
			], {
				fade: 1000,
				duration: 7000
			});
	</script>
<!--[if lt IE 9]>
	<script src="{{ asset('assets/plugins/respond.js') }}"></script>
	<script src="{{ asset('assets/plugins/html5shiv.js') }}"></script>
	<script src="{{ asset('assets/plugins/placeholder-IE-fixes.js') }}"></script>
	<![endif]-->
</body>
</html>
