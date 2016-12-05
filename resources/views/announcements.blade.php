@extends('layouts.master')

@section('style')
@endsection

@section('content')
<!--=== Breadcrumbs ===-->
<div class="breadcrumbs breadcrumbs-light">
	<div class="container">
		<h1 class="pull-left">@lang('global.announcements')</h1>
		<ul class="pull-right breadcrumb">
			<li><a href="{{ url('/') }}">@lang('global.home')</a></li>
			<li class="active">@lang('global.announcements')</li>
		</ul>
	</div>
</div><!--/breadcrumbs-->
<!--=== End Breadcrumbs ===-->

<div class="container s-results margin-bottom-50 margin-top-20">
	@forelse($announcements as $announcement)
	<div class="inner-results">
		<h3><a href="{{ url('duyuru/'.$announcement->slug )}}">{{ $announcement->title }}</a></h3>
		<p>{!! str_limit($announcement->content, 100) !!}</p>
		<ul class="list-inline down-ul">
			<li>{{ $announcement->created_at->diffForHumans() }}</li>
		</ul>
	</div>
	<hr>
	@empty
	Duyuru yok.
	@endforelse
</div>

@endsection

@section('script')
@endsection
