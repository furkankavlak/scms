@extends('layouts.master')

@section('style')
<link rel="stylesheet" href="{{ asset('assets/css/pages/page_404_error6.css') }}">
@endsection

@section('content')
<div class="error-bg">
	<div class="container">
		<div class="row">
			<div class="col-md-8 col-md-offset-2">
				<div class="error-v7">
					<h1>@lang('global.404_error_title')</h1>
					<span class="sorry">@lang('global.404_error_text')</span>
					<strong class="h1">404</strong>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
