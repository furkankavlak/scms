@extends('layouts.master')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-default">
                <div class="panel-heading">@lang('global.error')</div>
                <div class="panel-body">
                    @lang('global.confirmation_error')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
