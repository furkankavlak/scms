@extends('layouts.master')

@section('style')
<link rel="stylesheet" href="{{ asset('assets/css/pages/page_one.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/revolution-slider/rs-plugin/css/settings.css') }}" type="text/css" media="screen">
<!--[if lt IE 9]><link rel="stylesheet" href="{{ asset('assets/plugins/revolution-slider/rs-plugin/css/settings-ie8.css') }}" type="text/css" media="screen"><![endif]-->
@endsection

@section('content')
<div class="tp-banner-container">
	<div class="tp-banner">
		<ul>
			@foreach(App\Slide::all() as $slide)
			<li class="revolution-mch-1" data-transition="fade" data-slotamount="5" data-masterspeed="1000" data-title="{{ $slide->title }}">
				<img src="{{ url('images/slider/'.$slide->image.'.jpg') }}"  alt="darkblurbg"  data-bgfit="cover" data-bgposition="left top" data-bgrepeat="no-repeat">

				<div class="tp-caption revolution-ch1 sft start"
  				data-x="center"
  				data-hoffset="0"
  				data-y="100"
  				data-speed="1500"
  				data-start="500"
  				data-easing="Back.easeInOut"
  				data-endeasing="Power1.easeIn"
  				data-endspeed="300">
					{{ $slide->title }}
  			</div>
				@if($slide->text)
  			<div class="tp-caption revolution-ch2 sft"
    			data-x="center"
    			data-hoffset="0"
    			data-y="190"
    			data-speed="1400"
    			data-start="2000"
    			data-easing="Power4.easeOut"
    			data-endspeed="300"
    			data-endeasing="Power1.easeIn"
    			data-captionhidden="off"
    			style="z-index: 6">
					{{ $slide->text }}
    		</div>
				@endif
				@if($slide->button_text && $slide->button_url)
				<div class="tp-caption sft"
					data-x="center"
					data-hoffset="0"
					data-y="310"
					data-speed="1600"
					data-start="2800"
					data-easing="Power4.easeOut"
					data-endspeed="300"
					data-endeasing="Power1.easeIn"
					data-captionhidden="off"
					style="z-index: 6">
					<a href="{{ $slide->button_url }}" class="btn-u btn-brd btn-brd-hover btn-u-light">{{ $slide->button_text }}</a>
				</div>
				@endif
      </li>
			@endforeach
    </ul>
    <div class="tp-bannertimer tp-bottom"></div>
  </div>
</div>


<div class="call-action-v1 bg-color-light">
	<div class="container">
	  <div class="call-action-v1-box">
	    <div class="call-action-v1-in">
	      <p>{{ Setting::get('about_us', '-') }}</p>
	    </div>
	    <div class="call-action-v1-in inner-btn page-scroll">
	      <a href="{{ url('basvuru') }}" class="btn-u btn-brd btn-brd-hover btn-u-dark btn-u-block">@lang('global.apply_now')</a>
	    </div>
	  </div>
	</div>
</div>

<!--
<div class="container content-md">
<div class="row">
  <div class="col-md-6">
    <h2 class="title-v2">WE ARE UNIFY</h2>
    <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable.</p>
    <p>If you are going to use a passage of Lorem Ipsum, you need to be sure there isn't anything embarrassing hidden in the middle of text. All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet. It uses a dictionary of over 200 Latin words, combined with a handful of model sentence structures.</p><br>
    <a href="#" class="btn-u btn-brd btn-brd-hover btn-u-dark">Read More</a>
    <a href="#" class="btn-u">View Our Work</a>
  </div>
  <div class="col-md-6">
    <img class="img-responsive" src="{{ asset('assets/img/mockup/mockup1.png') }}" alt="">
  </div>
</div>
</div> -->


<div class="parallax-quote parallaxBg">
  <div class="container">
    <div class="parallax-quote-in">
      <p>{!! Setting::get('slogan', 'Slogan') !!}</p>
    </div>
  </div>
</div>

<!--<div class="container content-sm">
<div class="headline-center margin-bottom-60">
  <h2>MEET OUR TEAM</h2>
  <p>Phasellus vitae ipsum ex. Etiam eu vestibulum ante. <br>
    Lorem ipsum <strong>dolor</strong> sit amet, consectetur adipiscing elit. Morbi libero libero, imperdiet fringilla </p>
  </div>

  <div class="row team-v4">
    <div class="col-md-3 col-sm-6 md-margin-bottom-50">
      <img class="img-responsive" src="assets/img/team/img15-md.jpg" alt="">
      <span>Daniel Wearne</span>
      <small>- Technica Director -</small>
      <p>Lorem ipsum dolor sit amet, consect etur adipiscing elit, sed a nulla non</p>
      <ul class="list-inline team-social-v4">
        <li><a href="#"><i class="rounded-x fa fa-facebook"></i></a></li>
        <li><a href="#"><i class="rounded-x fa fa-twitter"></i></a></li>
        <li><a href="#"><i class="rounded-x fa fa-linkedin"></i></a></li>
      </ul>
    </div>
    <div class="col-md-3 col-sm-6 md-margin-bottom-50">
      <img class="img-responsive" src="assets/img/team/img31-md.jpg" alt="">
      <span>Sara Lisbon</span>
      <small>- UI Designer -</small>
      <p>Lorem ipsum dolor sit amet, consect etur adipiscing elit, sed a nulla non</p>
      <ul class="list-inline team-social-v4">
        <li><a href="#"><i class="rounded-x fa fa-facebook"></i></a></li>
        <li><a href="#"><i class="rounded-x fa fa-twitter"></i></a></li>
        <li><a href="#"><i class="rounded-x fa fa-linkedin"></i></a></li>
      </ul>
    </div>
    <div class="col-md-3 col-sm-6 sm-margin-bottom-50">
      <img class="img-responsive" src="assets/img/team/img18-md.jpg" alt="">
      <span>John Doe</span>
      <small>- Backend Developer -</small>
      <p>Lorem ipsum dolor sit amet, consect etur adipiscing elit, sed a nulla non</p>
      <ul class="list-inline team-social-v4">
        <li><a href="#"><i class="rounded-x fa fa-facebook"></i></a></li>
        <li><a href="#"><i class="rounded-x fa fa-twitter"></i></a></li>
        <li><a href="#"><i class="rounded-x fa fa-linkedin"></i></a></li>
      </ul>
    </div>
    <div class="col-md-3 col-sm-6">
      <img class="img-responsive" src="assets/img/team/img37-md.jpg" alt="">
      <span>Alice Williams</span>
      <small>- Customer Support -</small>
      <p>Lorem ipsum dolor sit amet, consect etur adipiscing elit, sed a nulla non</p>
      <ul class="list-inline team-social-v4">
        <li><a href="#"><i class="rounded-x fa fa-facebook"></i></a></li>
        <li><a href="#"><i class="rounded-x fa fa-twitter"></i></a></li>
        <li><a href="#"><i class="rounded-x fa fa-linkedin"></i></a></li>
      </ul>
    </div>
  </div>
</div>-->

@endsection

@section('script')
<script type="text/javascript" src="{{ asset('assets/js/plugins/fancy-box.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/plugins/owl-carousel.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/plugins/master-slider-fw.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/plugins/style-switcher.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/plugins/revolution-slider/rs-plugin/js/jquery.themepunch.tools.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/plugins/revolution-slider/rs-plugin/js/jquery.themepunch.revolution.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/plugins/revolution-slider.js') }}"></script>
<script type="text/javascript">
  jQuery(document).ready(function() {
    App.initCounter();
    App.initParallaxBg();
    FancyBox.initFancybox();
    MSfullWidth.initMSfullWidth();
    StyleSwitcher.initStyleSwitcher();
		RevolutionSlider.initRSfullWidth();
  });
</script>
@endsection
