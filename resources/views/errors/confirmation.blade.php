@extends('layouts.master')

@section('style')
<link rel="stylesheet" href="{{ asset('assets/css/pages/page_404_error.css') }}">
@endsection

@section('content')
<div class="container content">
	<div class="row">
		<div class="col-md-8 col-md-offset-2">
			<div class="error-v1">
				<span class="error-v1-title"></span>
				<span>@lang('global.confirmation_error_title')</span>
				<p>@lang('global.confirmation_error_text')</p>
				<a class="btn-u btn-bordered" href="{{ url('./') }}">@lang('global.back_home')</a>
			</div>
		</div>
	</div>
</div>
@endsection
