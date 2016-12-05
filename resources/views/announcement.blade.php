@extends('layouts.master')

@section('style')
@endsection

@section('content')
<!--=== Breadcrumbs ===-->
<div class="breadcrumbs breadcrumbs-light">
	<div class="container">
		<h1 class="pull-left">{{ $announcement->title }}</h1>
		<ul class="pull-right breadcrumb">
			<li><a href="{{ url('/') }}">@lang('global.home')</a></li>
			<li><a href="{{ url('duyurular') }}">@lang('global.announcements')</a></li>
			<li class="active">{{ $announcement->title }}</li>
		</ul>
	</div>
</div><!--/breadcrumbs-->
<!--=== End Breadcrumbs ===-->

<div class="container s-results margin-bottom-50 margin-top-20">
	<div class="inner-results">
		<h3><a href="{{ url('duyuru/'.$announcement->slug )}}">{{ $announcement->title }}</a></h3>
		<p>{!! $announcement->content !!}</p>
		<ul class="list-inline down-ul">
			<li>{{ $announcement->created_at->diffForHumans() }}</li>
		</ul>
	</div>
</div>

@endsection

@section('script')
@endsection
