
<!DOCTYPE html>
<!--[if IE 8]> <html lang="{{ config('app.locale', 'tr') }}" class="ie8"> <![endif]-->
<!--[if IE 9]> <html lang="{{ config('app.locale', 'tr') }}" class="ie9"> <![endif]-->
<!--[if !IE]><!--> <html lang="{{ config('app.locale', 'tr') }}"> <!--<![endif]-->
<head>
	<title>{{ isset($title) ? $title.' - ':'' }}{{ config('app.name', 'SCMS') }}</title>

	<!-- Meta -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="">
	<meta name="author" content="">

	<!-- Favicon -->
	<link rel="shortcut icon" href="favicon.ico">

	<!-- Web Fonts -->
	<link rel='stylesheet' type='text/css' href='//fonts.googleapis.com/css?family=Open+Sans:400,300,600&amp;subset=cyrillic,latin'>

	<!-- CSS Global Compulsory -->
	<link rel="stylesheet" href="{{ asset('assets/plugins/bootstrap/css/bootstrap.min.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

	<!-- CSS Header and Footer -->
	<link rel="stylesheet" href="{{ asset('assets/css/headers/header-v6.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/footers/footer-v6.css') }}">

	<!-- CSS Implementing Plugins -->
	<link rel="stylesheet" href="{{ asset('assets/plugins/animate.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/plugins/line-icons/line-icons.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/plugins/font-awesome/css/font-awesome.min.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/plugins/fancybox/source/jquery.fancybox.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/plugins/owl-carousel/owl-carousel/owl.carousel.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/plugins/master-slider/masterslider/style/masterslider.css') }}">
	<link rel='stylesheet' href="{{ asset('assets/plugins/master-slider/masterslider/skins/black-2/style.css') }}">

	<!-- CSS Pages Style -->
	@yield('style')

	<!-- CSS Theme -->
	<link rel="stylesheet" href="{{ asset('assets/css/theme-colors/default.css') }}" id="style_color">
	<link rel="stylesheet" href="{{ asset('assets/css/theme-skins/dark.css') }}">

	<!-- CSS Customization -->
	<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">

  <!-- CSRF Token -->
  <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body class="header-fixed header-fixed-space">
	<div class="wrapper">

    @include('layouts.header')

		@yield('content')

		@include('layouts.footer')
		</div><!--/wrapper-->



		<!-- JS Global Compulsory -->
		<script type="text/javascript" src="{{ asset('assets/plugins/jquery/jquery.min.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/plugins/jquery/jquery-migrate.min.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/plugins/bootstrap/js/bootstrap.min.js') }}"></script>
		<!-- JS Implementing Plugins -->
		<script type="text/javascript" src="{{ asset('assets/plugins/back-to-top.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/plugins/smoothScroll.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/plugins/jquery.parallax.js') }}"></script>
		<script src="{{ asset('assets/plugins/master-slider/masterslider/masterslider.min.js') }}"></script>
		<script src="{{ asset('assets/plugins/master-slider/masterslider/jquery.easing.min.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/plugins/counter/waypoints.min.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/plugins/counter/jquery.counterup.min.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/plugins/fancybox/source/jquery.fancybox.pack.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/plugins/owl-carousel/owl-carousel/owl.carousel.js') }}"></script>
		<!-- JS Customization -->
		<script type="text/javascript" src="{{ asset('assets/js/custom.js') }}"></script>
		<!-- JS Page Level -->
		<script type="text/javascript" src="{{ asset('assets/js/app.js') }}"></script>
		<script type="text/javascript">
		  jQuery(document).ready(function() {
		    App.init();
		  });
		</script>
		@yield('script')

<!--[if lt IE 9]>
	<script src="{{ asset('assets/plugins/respond.js') }}"></script>
	<script src="{{ asset('assets/plugins/html5shiv.js') }}"></script>
	<script src="{{ asset('assets/plugins/placeholder-IE-fixes.js') }}"></script>
	<![endif]-->

</body>
</html>
