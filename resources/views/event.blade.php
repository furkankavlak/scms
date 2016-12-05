@extends('layouts.master')

@section('style')
<link rel="stylesheet" href="{{ asset('assets/css/pages/portfolio-v1.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/animate.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/line-icons/line-icons.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/font-awesome/css/font-awesome.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/fancybox/source/jquery.fancybox.css') }}">
@endsection

@section('content')
<!--=== Breadcrumbs ===-->
<div class="breadcrumbs breadcrumbs-light">
	<div class="container">
		<h1 class="pull-left">{{ $event->name }}</h1>
		<ul class="pull-right breadcrumb">
			<li><a href="{{ url('/') }}">@lang('global.home')</a></li>
			<li><a href="{{ url('etkinlikler') }}">@lang('global.events')</a></li>
			<li class="active">{{ $event->name }}</li>
		</ul>
	</div>
</div><!--/breadcrumbs-->
<!--=== End Breadcrumbs ===-->
<!--=== Content Part ===-->
		<div class="container content">
			<div class="row portfolio-item margin-bottom-50">
				<!-- Carousel -->
				<div class="col-sm-5">
					<img src="{{ $event->photo('medium') }}" style="width: 90%; margin: 0 5%" alt="">
				</div>
				<!-- End Carousel -->

				<!-- Content Info -->
				<div class="col-sm-7">
					<h2>{{ $event->name }}</h2>
					<p>{!! $event->description !!}</p>
					<ul class="list-unstyled">
						@if($event->hide_quota==0 && $event->quota)
						<li><i class="fa fa-server color-green" style="width: 20px"></i> <b>@lang('global.quota'):</b> {{ $event->quota-$event->applications->count() }}</li>
						@endif
						<li><i class="fa fa-money color-green" style="width: 20px"></i> {{ $event->price() }}</li>
						<li><i class="fa fa-calendar color-green" style="width: 20px"></i> {{ $event->date('interval') }}</li>
						<li><i class="fa fa-map-marker color-green" style="width: 20px"></i> {{ $event->place }}</li>
						<li><i class="fa fa-map color-green" style="width: 20px"></i> {{ $event->address }}</li>
					</ul>
					@if($event->link)
					<a href="{{ $event->link }}" target="_blank" class="btn-u btn-u-large">@lang('global.event_page')</a>
					@endif
				</div>
				<!-- End Content Info -->
			</div><!--/row-->

			<div class="margin-bottom-20 clearfix"></div>

			@if($event->gallery()->count())
			<div class="owl-carousel-v1 owl-work-v1 margin-bottom-40">
				<div class="headline"><h2 class="pull-left">@lang('global.gallery')</h2>
					<div class="owl-navigation">
						<div class="customNavigation">
							<a class="owl-btn prev-v2"><i class="fa fa-angle-left"></i></a>
							<a class="owl-btn next-v2"><i class="fa fa-angle-right"></i></a>
						</div>
					</div><!--/navigation-->
				</div>

				<div class="owl-recent-works-v1">
						@foreach($event->gallery->photos()->get() as $photo)
						<div class="item">
							<a href="{{ $photo->photo('big') }}" rel="gallery" class="fancybox img-hover-v1" title="{{ $photo->name }}">
								<em class="overflow-hidden">
									<img class="img-responsive" src="{{ $photo->photo('small') }}" alt="">
								</em>
								<span>
									<strong>{{ $photo->name }}</strong>
								</span>
							</a>
						</div>
						@endforeach
				</div>
			</div>
			@endif
		</div><!--/container-->
		<!--=== End Content Part ===-->
@endsection

@section('script')
<script type="text/javascript" src="{{ asset('assets/js/plugins/style-switcher.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/plugins/owl-recent-works.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/plugins/fancybox/source/jquery.fancybox.pack.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/plugins/fancy-box.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/plugins/style-switcher.js') }}"></script>
<script type="text/javascript">
	jQuery(document).ready(function() {
		StyleSwitcher.initStyleSwitcher();
		OwlRecentWorks.initOwlRecentWorksV1();

		FancyBox.initFancybox();
		StyleSwitcher.initStyleSwitcher();
	});
</script>
@endsection
