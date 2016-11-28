@extends('layouts.admin.master')

@section('style')
<link rel="stylesheet" type="text/css" href="{{ asset('bucket/js/bootstrap-datetimepicker/css/datetimepicker.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('bucket/js/jquery-multi-select/css/multi-select.css') }}" />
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
                            <label for="status" class="control-label col-lg-3">@lang('global.status')</label>
                            <div class="col-lg-6">
                                <select class="form-control" name="status">
                                  @foreach(App\Meeting::getStatusIds() as $key => $status)
                                  <option value="{{ $key }}"{{ $key==$meeting->status_id ? ' selected':'' }}>{{ $status }}</option>
                                  @endforeach
                                </select>
                                @if ($errors->has('status'))
                                    <div class="alert alert-block alert-danger fade in">
                                        <strong>{{ $errors->first('status') }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="form-group ">
                            <label for="summary" class="control-label col-lg-3">@lang('global.summary')</label>
                            <div class="col-lg-6">
                                <textarea class="form-control " id="summary" name="summary" minlength="3" rows="5" required>{{ $meeting->summary }}</textarea>
                                @if ($errors->has('summary'))
                                    <div class="alert alert-block alert-danger fade in">
                                        <strong>{{ $errors->first('summary') }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="form-group ">
                            <label for="participant" class="control-label col-lg-3">@lang('global.participants')</label>
                            <div class="col-lg-6">
                              <select multiple="multiple" class="multi-select" id="participant" name="participant[]">
                                    @foreach($users as $user)
                                    <option value="{{ $user->id }}"{{ $meeting->isParticipant($user->id) ? ' selected':'' }}>{{ $user->name }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('participant'))
                                    <div class="alert alert-block alert-danger fade in">
                                        <strong>{{ $errors->first('participant') }}</strong>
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
<script type="text/javascript" src="{{ asset('bucket/js/jquery-multi-select/js/jquery.multi-select.js') }}"></script>
<script type="text/javascript">
  $("#meeting-form").validate();

  $(".form_datetime").datetimepicker({format: 'dd/mm/yyyy hh:ii', autoclose: true});
  $('#participant').multiSelect();
</script>
@endsection
