@extends('layouts.master')

@section('style')
<link rel="stylesheet" href="{{ asset('assets/css/pages/portfolio-v2.css') }}">
@endsection

@section('content')
<!--=== Breadcrumbs ===-->
<div class="breadcrumbs breadcrumbs-light">
	<div class="container">
		<h1 class="pull-left">@lang('global.galleries')</h1>
		<ul class="pull-right breadcrumb">
			<li><a href="{{ url('/') }}">@lang('global.home')</a></li>
			<li class="active">@lang('global.galleries')</li>
		</ul>
	</div>
</div><!--/breadcrumbs-->
<!--=== End Breadcrumbs ===-->
<!--=== Content Part ===-->
<div class="container content">
	<!-- Portfolio Sorting Blocks -->
	<div class="sorting-block">

		<ul class="row sorting-grid">
			@foreach($galleries as $gallery)
			<li class="col-md-3 col-sm-6 col-xs-12">
				<a href="{{ url('galeri/'.$gallery->slug) }}">
					<img class="img-responsive" src="{{ $gallery->photos->first()->photo('small') }}" alt="">
					<span class="sorting-cover">
						<span>{{ $gallery->name }}</span>
						<p>{{ $gallery->event()->count() ? trans('global.event').': '.$gallery->event->name : '' }}</p>
					</span>
				</a>
			</li>
			@endforeach
		</ul>

		<div class="clearfix"></div>
	</div>
	<!-- End Portfolio Sorting Blocks -->
</div><!--/container-->
<!--=== End Content Part ===-->
@endsection
