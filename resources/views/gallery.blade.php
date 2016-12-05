@extends('layouts.master')

@section('style')
<link rel="stylesheet" href="{{ asset('assets/css/pages/portfolio-v2.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/fancybox/source/jquery.fancybox.css') }}">
@endsection

@section('content')
<!--=== Breadcrumbs ===-->
<div class="breadcrumbs breadcrumbs-light">
	<div class="container">
		<h1 class="pull-left">{{ $gallery->name }}</h1>
		<ul class="pull-right breadcrumb">
			<li><a href="{{ url('/') }}">@lang('global.home')</a></li>
			<li><a href="{{ url('galeriler') }}">@lang('global.galleries')</a></li>
			<li class="active">{{ $gallery->name }}</li>
		</ul>
	</div>
</div><!--/breadcrumbs-->
<!--=== End Breadcrumbs ===-->

<div class="container content">
	<div class="row  margin-bottom-30">
		@foreach($gallery->photos()->get() as $photo)
		<div class="col-sm-3 sm-margin-bottom-30">
			<a href="{{ $photo->photo('big') }}" rel="gallery1" class="fancybox img-hover-v1" title="{{ $photo->name }}">
				<span><img class="img-responsive" src="{{ $photo->photo('small') }}" alt="" style="width:100%"></span>
			</a>
		</div>
		@endforeach
	</div>
</div>
@endsection

@section('script')
<script type="text/javascript" src="{{ asset('assets/plugins/fancybox/source/jquery.fancybox.pack.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/plugins/fancy-box.js') }}"></script>
<script type="text/javascript">
	jQuery(document).ready(function() {
		FancyBox.initFancybox();
	});
</script>
@endsection
