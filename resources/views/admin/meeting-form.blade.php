@extends('layouts.admin.master')

@section('style')
<link rel="stylesheet" type="text/css" href="{{ asset('bucket/js/bootstrap-datetimepicker/css/datetimepicker.css') }}" />
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12">
        <section class="panel">
            <header class="panel-heading">
                {{ isset($title) ? $title:'' }}
            </header>
            <div class="panel-body">
                <div class="form">
  									@if (Session::has('message'))
  									<div class="flash alert-success">
  											<p class="panel-body">
  													{{ Session::get('message') }}
  											</p>
  									</div>
  									@elseif (Session::has('error'))
  									<div class="flash alert-danger">
  											<p class="panel-body">
  													{{ Session::get('error') }}
  											</p>
  									</div>
  									@endif
                    <form class="form-horizontal" id="meeting-form" method="post">
                        {{ csrf_field() }}
                        <div class="form-group ">
                            <label for="topic" class="control-label col-lg-3">@lang('global.meeting_topic')</label>
                            <div class="col-lg-6">
                                <input class="form-control " id="topic" name="topic" type="text" minlength="3" value="{{ isset($meeting) ? $meeting->topic : old('topic') }}" required />
                                @if ($errors->has('topic'))
                                    <div class="alert alert-block alert-danger fade in">
                                        <strong>{{ $errors->first('topic') }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="form-group ">
                            <label for="start" class="control-label col-lg-3">@lang('global.date')</label>
                            <div class="col-lg-6">
                                <input type="text" id="start" name="start" class="form_datetime form-control" type="text" value="{{ isset($meeting) ? date('d/m/Y H:i', strtotime($meeting->start_at)) : old('start') }}" required>
                                @if ($errors->has('start'))
                                    <div class="alert alert-block alert-danger fade in">
                                        <strong>{{ $errors->first('start') }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="form-group ">
                            <label for="purpose" class="control-label col-lg-3">@lang('global.meeting_purpose')</label>
                            <div class="col-lg-6">
                                <textarea class="form-control " id="purpose" name="purpose" minlength="3" rows="5" required>{{ isset($meeting) ? $meeting->purpose : old('purpose') }}</textarea>
                                @if ($errors->has('purpose'))
                                    <div class="alert alert-block alert-danger fade in">
                                        <strong>{{ $errors->first('purpose') }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-lg-offset-3 col-lg-6">
                                <button class="btn btn-primary" type="submit">@lang('global.save')</button>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </section>
    </div>
</div>
@endsection

@section('script')
<script type="text/javascript" src="{{ asset('bucket/js/jquery.validate.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('bucket/js/bootstrap-datetimepicker/js/bootstrap-datetimepicker.js') }}"></script>
<script type="text/javascript">
  $("#meeting-form").validate();

  $(".form_datetime").datetimepicker({format: 'dd/mm/yyyy hh:ii', autoclose: true});
</script>
@endsection
