@extends('layouts.master')

@section('style')
<link rel="stylesheet" href="{{ asset('assets/css/pages/page_one.css') }}">
@endsection

@section('content')
<div class="ms-layers-template">
  <div class="master-slider ms-skin-black-2 round-skin" id="masterslider">
    <div class="ms-slide" style="z-index: 10">
      <img src="{{ asset('assets/plugins/master-slider/masterslider/style/blank.gif') }}" data-src="{{ asset('assets/img/bg/img2.jpg') }}" alt="">
      <div class="ms-layer ms-promo-info color-light" style="left:15px; top:160px"
      data-effect="bottom(40)"
      data-duration="2000"
      data-delay="700"
      data-ease="easeOutExpo"
      >Introducing</div>

      <div class="ms-layer ms-promo-info ms-promo-info-in color-light" style="left:15px; top:210px"
      data-effect="bottom(40)"
      data-duration="2000"
      data-delay="1000"
      data-ease="easeOutExpo"
      ><span class="color-green">Unify</span> Template</div>

      <div class="ms-layer ms-promo-sub color-light" style="left:15px; top:310px"
      data-effect="bottom(40)"
      data-duration="2000"
      data-delay="1300"
      data-ease="easeOutExpo"
      >We are creative technology company providing <br> key digital services on web and mobile.</div>


      <a class="ms-layer btn-u" style="left:15px; top:390px" href="#"
      data-effect="bottom(40)"
      data-duration="2000"
      data-delay="1300"
      data-ease="easeOutExpo"
      >LEARN MORE</a>

      <a class="ms-layer btn-u btn-u-dark" style="left:150px; top:390px" href="#"
      data-effect="bottom(40)"
      data-duration="2000"
      data-delay="1300"
      data-ease="easeOutExpo"
      >ABOUT US</a>
    </div>

    <div class="ms-slide" style="z-index: 13">
      <img src="{{ asset('assets/plugins/master-slider/masterslider/style/blank.gif') }}" data-src="{{ asset('assets/img/bg/img4.jpg') }}" alt="">

      <img class="ms-layer" src="{{ asset('assets/plugins/master-slider/masterslider/style/blank.gif') }}" data-src="{{ asset('assets/img/mockup/hand-black-iphone-l.png') }}" alt=""
      style="bottom:-10px; left:15px; width:400px; height: auto;"
      data-effect="bottom(100)"
      data-duration="2000"
      data-ease="easeOutExpo"
      data-type="image"
      />

      <h3 class="ms-layer ms-promo-info-in color-light"  style="left:450px; top:170px;"
      data-effect="right(40)"
      data-duration="2300"
      data-delay="1300"
      data-ease="easeOutExpo"
      >MOST</h3>

      <h3 class="ms-layer ms-promo-info-in color-darker"  style="left:450px; top:230px"
      data-effect="left(40)"
      data-duration="2300"
      data-delay="1400"
      data-ease="easeOutBack"
      >INCREDIBLE</h3>

      <h3 class="ms-layer ms-promo-info-in color-darker"  style="left:450px; top:290px"
      data-effect="left(40)"
      data-duration="2300"
      data-delay="1400"
      data-ease="easeOutBack"
      >NEW <span class="color-light">FEATURES</span></h3>

      <a class="ms-layer btn-u" style="left:450px; top:370px" href="#"
      data-effect="bottom(40)"
      data-duration="2000"
      data-delay="1300"
      data-ease="easeOutExpo"
      >LEARN MORE</a>

      <a class="ms-layer btn-u btn-u-dark" style="left:580px; top:370px" href="#"
      data-effect="bottom(40)"
      data-duration="2000"
      data-delay="1300"
      data-ease="easeOutExpo"
      >DOWNLOAD NOW</a>
    </div>

    <div class="ms-slide" style="z-index: 12">
      <img src="{{ asset('assets/plugins/master-slider/masterslider/style/blank.gif') }}" data-src="{{ asset('assets/img/bg/img3.jpg') }}" alt="">

      <div class="ms-layer video-box" style="bottom:125px; right:15px; width:650px; height:370px;"
      data-type="video"
      data-effect="rotate3dright(0,30,0,100,r)"
      data-duration="1500"
      data-ease="easeOutQuad"
      >
      <img class="ms-img-bordered" src="assets/plugins/master-slider/masterslider/style/blank.gif" data-src="assets/img/main/img20.jpg" alt="">
      <iframe src="http://player.vimeo.com/video/70528799" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen> </iframe>
    </div>

    <h3 class="ms-layer ms-promo-info color-light"  style="left:10px; top:170px"
    data-effect="bottom(20)"
    data-duration="2300"
    data-delay="2300"
    data-ease="easeOutExpo"
    >AMAZING</h3>

    <h3 class="ms-layer ms-promo-info-in color-light"  style="left:10px; top:245px"
    data-effect="left(100)"
    data-duration="3300"
    data-delay="1900"
    data-ease="easeOutExpo"
    ><span class="color-green">FEATURES</span></h3>

    <h3 class="ms-layer normal-title color-light"  style="left:10px; top:312px"
    data-effect="bottom(20)"
    data-duration="2300"
    data-delay="2000"
    data-ease="easeOutExpo"
    >UNIFY BOOTSTRAP TEMPLATE</h3>

    <p class="ms-layer ms-promo-sub ms-promo-sub-in color-light"  style="left:10px; top:360px"
    data-effect="right(40)"
    data-duration="2300"
    data-delay="2300"
    data-ease="easeOutExpo"
    >YOUTUBE, VIMEO AND CUSTOM <br> IFRAME SUPPORTED</p>
  </div>
</div>

</div>


<div class="call-action-v1 bg-color-light">
<div class="container">
  <div class="call-action-v1-box">
    <div class="call-action-v1-in">
      <p>{{ Setting::get('about_us_text', '-') }}</p>
    </div>
    <div class="call-action-v1-in inner-btn page-scroll">
      <a href="#portfolio" class="btn-u btn-brd btn-brd-hover btn-u-dark btn-u-block">@lang('global.apply_now')</a>
    </div>
  </div>
</div>
</div>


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
</div>


<div class="parallax-quote parallaxBg">
  <div class="container">
    <div class="parallax-quote-in">
      <p>If you can design one thing <span class="color-green">you can design</span> everything. <br> Just Believe It.</p>
      <small>- HtmlStream -</small>
    </div>
  </div>
</div>

<div class="container content-sm">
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
</div>

@endsection

@section('script')
<script type="text/javascript" src="{{ asset('assets/js/plugins/fancy-box.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/plugins/owl-carousel.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/plugins/master-slider-fw.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/plugins/style-switcher.js') }}"></script>
<script type="text/javascript">
  jQuery(document).ready(function() {
    App.initCounter();
    App.initParallaxBg();
    FancyBox.initFancybox();
    MSfullWidth.initMSfullWidth();
    OwlCarousel.initOwlCarousel();
    StyleSwitcher.initStyleSwitcher();
  });
</script>
@endsection
