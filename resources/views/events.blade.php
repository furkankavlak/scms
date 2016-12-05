@extends('layouts.master')

@section('style')
<link rel="stylesheet" href="{{ asset('assets/css/courses.style.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/global.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/owl-carousel2/assets/owl.carousel.css') }}">
@endsection

@section('content')
<!--=== Breadcrumbs ===-->
<div class="breadcrumbs breadcrumbs-light">
	<div class="container">
		<h1 class="pull-left">@lang('global.events')</h1>
		<ul class="pull-right breadcrumb">
			<li><a href="{{ url('/') }}">@lang('global.home')</a></li>
			<li class="active">@lang('global.events')</li>
		</ul>
	</div>
</div><!--/breadcrumbs-->
<!--=== End Breadcrumbs ===-->
<section id="courses">
	<div class="container-fluid no-padding pattern-v1">
		<div class="content-xs g-pr-30 g-pl-30">
			<div class="heading-v13 heading-v13--center text-center g-pt-10 g-mb-40">
				<span class="heading-v13__block-name">@lang('global.upcoming')</span>
				<h1 class="heading-v13__title font-main">@lang('global.events')</h1>
			</div>

			<!-- Owl Carousel v2-->
			<div class="owl2-carousel-v2 owl-theme controls-v1">
        @foreach($upcomingEvents as $event)
				<div class="item text-left">
					<div class="course-info">
						<div class="course-info__block">
              <img class="course-info__img" src="{{ $event->photo('medium') }}" alt="{{ $event->name }}">
							<a href="{{ url('/etkinlik/'.$event->slug) }}" class="course-info__cat g-padding-10">@lang('global.detail')</a>
							<h2 class="course-info__title font-main">
								<a class="course-info__link" href="{{ url('/etkinlik/'.$event->slug) }}">{{ $event->name }}</a>
							</h2>
						</div>

						<div class="course-info__bott g-padding-30">
							<p class="course-info__price g-mb-40">
							<span class="course-info__price--big">@lang('global.price'): <strong>{{ $event->price() }}</strong></span>
							</p>
							<p class="course-info__text g-mb-25">{{ $event->description }}</p>
							<span class="course-info__dur g-mb-20 g-dp-block">
								<i class="fa course-info__icon fa-calendar g-mr-10"></i> {{ $event->date('start') }}
							</span>
							<span class="course-info__level">
								<i class="fa course-info__icon fa-map-marker g-mr-10"></i> {{ $event->place }}
							</span>
						</div>
					</div>
				</div>
        @endforeach
			</div>
		</div>
	</div>


	<div class="container-fluid no-padding pattern-v1">
		<div class="content-xs g-pr-30 g-pl-30">
			<div class="heading-v13 heading-v13--center text-center g-pt-10 g-mb-40">
				<span class="heading-v13__block-name">@lang('global.past')</span>
				<h1 class="heading-v13__title font-main">@lang('global.events')</h1>
			</div>

			<!-- Owl Carousel v2-->
			<div class="owl2-carousel-v2 owl-theme controls-v1">
        @foreach($pastEvents as $event)
				<div class="item text-left">
					<div class="course-info">
						<div class="course-info__block">
              <img class="course-info__img" src="{{ $event->photo('medium') }}" alt="{{ $event->name }}">
							<a href="{{ url('/etkinlik/'.$event->slug) }}" class="course-info__cat g-padding-10">@lang('global.detail')</a>
							<h2 class="course-info__title font-main">
								<a class="course-info__link" href="{{ url('/etkinlik/'.$event->slug) }}">{{ $event->name }}</a>
							</h2>
						</div>

						<div class="course-info__bott g-padding-30">
							<p class="course-info__price g-mb-40">
							<span class="course-info__price--big">@lang('global.price'): <strong>{{ $event->price() }}</strong></span>
							</p>
							<p class="course-info__text g-mb-25">{{ $event->description }}</p>
							<span class="course-info__dur g-mb-20 g-dp-block">
								<i class="fa course-info__icon fa-calendar g-mr-10"></i> {{ date('d/m/Y H:i', strtotime($event->start_at)) }}
							</span>
							<span class="course-info__level">
								<i class="fa course-info__icon fa-map-marker g-mr-10"></i> {{ $event->place }}
							</span>
						</div>
					</div>
				</div>
        @endforeach
			</div>
		</div>
	</div>
</section>
@endsection

@section('script')
<script src="{{ asset('assets/plugins/owl-carousel2/owl.carousel.min.js') }}"></script>
	<script>
    var Owl2Carouselv2 = function () {

    	return {

    		// Owl Carousel v2
    		initOwl2Carouselv2: function () {
    			$('.owl2-carousel-v2').owlCarousel({
    				items: 4,
    				margin: 30,
    				loop: true,
            touchDrag: false,
            mouseDrag: false,
    				nav: true,
    				navText: ["<span class='glyphicon glyphicon-chevron-left'></span>","<span class='glyphicon glyphicon-chevron-right'></span>"],
    				navContainerClass: 'owl-buttons',
            responsive: {
    					300:{
                items: 1
              },
              768:{
                items: 2
              },
              992:{
                items: 3
              },
              1200:{
                items: 4
              },
            },
    			})
    		}

    	};

    }();

      $(function() {
        Owl2Carouselv2.initOwl2Carouselv2();
      });
	</script>
@endsection
