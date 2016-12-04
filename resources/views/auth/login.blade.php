<!DOCTYPE html>
<!--[if IE 8]> <html lang="{{ config('app.locale', 'tr') }}" class="ie8"> <![endif]-->
<!--[if IE 9]> <html lang="{{ config('app.locale', 'tr') }}" class="ie9"> <![endif]-->
<!--[if !IE]><!--> <html lang="{{ config('app.locale', 'tr') }}"> <!--<![endif]-->
<head>
	<title>@lang('global.login') - {{ config('app.name', 'SCMS') }}</title>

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

			<div class="col-md-6 col-sm-6 form-block equal-height-column">
				<a href="{{ url('./') }}">
					<img src="{{ asset('assets/img/logo.png') }}" alt="" style="width: 70%">
				</a>
				<h2 class="margin-bottom-30">@lang('auth.login')</h2>
				<form class="form-horizontal" role="form" method="POST" action="{{ url('/login') }}">
					{{ csrf_field() }}
					<div class="login-block">
						@if ($errors->has('email'))
                <span class="help-block">
                    <strong>{{ $errors->first('email') }}</strong>
                </span>
            @endif
	          <div class="input-group margin-bottom-20{{ $errors->has('name') ? ' has-error' : '' }}">
							<span class="input-group-addon rounded-left"><i class="icon-envelope color-green"></i></span>
              <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" placeholder="@lang('auth.email')" required autofocus>
	          </div>

						@if ($errors->has('password'))
                <span class="help-block">
                    <strong>{{ $errors->first('password') }}</strong>
                </span>
            @endif
	          <div class="input-group margin-bottom-20{{ $errors->has('student_number') ? ' has-error' : '' }}">
							<span class="input-group-addon rounded-left"><i class="icon-lock color-green"></i></span>
              <input id="password" type="password" class="form-control" name="password" placeholder="@lang('auth.password')" required>
	          </div>

						<div class="checkbox">
							<ul class="list-inline">
								<li>
									<label>
										<input type="checkbox" name="remember"> @lang('auth.remember_me')
									</label>
								</li>

								<li class="pull-right">
									<a href="{{ url('/password/reset') }}">@lang('auth.forgot_password')</a>
								</li>
							</ul>
						</div>

						<div class="row margin-bottom-70">
							<div class="col-md-12">
								<button type="submit" class="btn-u btn-block rounded">@lang('auth.login')</button>
							</div>
						</div>

						<div class="social-login text-center">
							<p>@lang('auth.not_a_member') <a href="{{ url('/register') }}">@lang('global.apply_now')</a></p>
						</div>
					</div>
				</form>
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
