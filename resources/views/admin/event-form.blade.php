@extends('layouts.admin.master')

@section('style')
<link rel="stylesheet" type="text/css" href="{{ asset('bucket/js/bootstrap-datetimepicker/css/datetimepicker.css') }}" />
<link href="{{ asset('bucket/js/froala_editor_2/css/froala_editor.min.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('bucket/js/froala_editor_2/css/froala_style.min.css') }}" rel="stylesheet" type="text/css" />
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
                    <form class="form-horizontal" id="event-form" method="post" enctype="multipart/form-data">
                        {{ csrf_field() }}
                        <div class="form-group ">
                            <label for="name" class="control-label col-lg-3">@lang('global.event_name')</label>
                            <div class="col-lg-6">
                                <input class="form-control " id="name" name="name" type="text" minlength="3" value="{{ isset($event) ? $event->name : old('name') }}" required />
                                @if ($errors->has('name'))
                                    <div class="alert alert-block alert-danger fade in">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="form-group ">
                            <label for="slug" class="control-label col-lg-3">@lang('global.event_slug')</label>
                            <div class="col-lg-6">
                                <input class="form-control " id="slug" name="slug" type="text" minlength="3" value="{{ isset($event) ? $event->slug : old('slug') }}" required />
                                @if ($errors->has('slug'))
                                    <div class="alert alert-block alert-danger fade in">
                                        <strong>{{ $errors->first('slug') }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="form-group ">
                            <label for="start" class="control-label col-lg-3">@lang('global.start')</label>
                            <div class="col-lg-6">
                                <input type="text" id="start" name="start" class="form_datetime form-control" type="text" value="{{ isset($event) ? date('d/m/Y H:i', strtotime($event->start_at)) : old('start') }}" required>
                                @if ($errors->has('start'))
                                    <div class="alert alert-block alert-danger fade in">
                                        <strong>{{ $errors->first('start') }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="form-group ">
                            <label for="end" class="control-label col-lg-3">@lang('global.end')</label>
                            <div class="col-lg-6">
                                <input type="text" id="end" name="end" class="form_datetime form-control" type="text" value="{{ isset($event) ? date('d/m/Y H:i', strtotime($event->end_at)) : old('end') }}" required>
                                @if ($errors->has('end'))
                                    <div class="alert alert-block alert-danger fade in">
                                        <strong>{{ $errors->first('end') }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="form-group ">
                            <label for="place" class="control-label col-lg-3">@lang('global.event_place')</label>
                            <div class="col-lg-6">
                                <input class="form-control " id="place" name="place" type="text" minlength="3" value="{{ isset($event) ? $event->place : old('place') }}" required />
                                @if ($errors->has('place'))
                                    <div class="alert alert-block alert-danger fade in">
                                        <strong>{{ $errors->first('place') }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="form-group ">
                            <label for="address" class="control-label col-lg-3">@lang('global.address')</label>
                            <div class="col-lg-6">
                                <input class="form-control " id="address" name="address" type="text" value="{{ isset($event) ? $event->address : old('address') }}" />
                                @if ($errors->has('address'))
                                    <div class="alert alert-block alert-danger fade in">
                                        <strong>{{ $errors->first('address') }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="form-group ">
                            <label for="description" class="control-label col-lg-3">@lang('global.description')</label>
                            <div class="col-lg-6">
                                <textarea class="form-control " id="description" name="description" type="text">{{ isset($event) ? $event->description : old('description') }}</textarea>
                                @if ($errors->has('description'))
                                    <div class="alert alert-block alert-danger fade in">
                                        <strong>{{ $errors->first('description') }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="form-group ">
                            <label for="link" class="control-label col-lg-3">@lang('global.link')</label>
                            <div class="col-lg-6">
                                <input class="form-control " id="link" name="link" type="text" value="{{ isset($event) ? $event->link : old('link') }}" />
                                @if ($errors->has('link'))
                                    <div class="alert alert-block alert-danger fade in">
                                        <strong>{{ $errors->first('link') }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="form-group ">
                            <label for="price" class="control-label col-lg-3">@lang('global.price')</label>
                            <div class="col-lg-6">
                              <div class="input-group m-bot15">
                                  <input class="form-control " id="price" name="price" type="text" value="{{ isset($event) ? $event->price : old('price') }}" placeholder="@lang('global.free')" />
                                      <span class="input-group-addon">₺</span>
                              </div>
                                @if ($errors->has('price'))
                                    <div class="alert alert-block alert-danger fade in">
                                        <strong>{{ $errors->first('price') }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="form-group ">
                            <label for="quota" class="control-label col-lg-3">@lang('global.quota')</label>
                            <div class="col-lg-6">
                                <input class="form-control " id="quota" name="quota" type="number" value="{{ isset($event) ? $event->quota : old('quota') }}" placeholder="@lang('global.unlimited')" />
                                <label for="hide_quota">
                                  <input id="hide_quota" type="checkbox" name="hide_quota" value="1" {{ (isset($event) ? $event->hide_quota : old('hide_quota'))==1 ? ' checked':'' }}>
                                  @lang('global.hide_quota')
                                </label>
                                @if ($errors->has('quota'))
                                    <div class="alert alert-block alert-danger fade in">
                                        <strong>{{ $errors->first('quota') }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="form-group ">
                            <label for="organizer" class="control-label col-lg-3">@lang('global.organizer')</label>
                            <div class="col-lg-6">
                              <select class="form-control" id="organizer" name="organizer">
                                <option value="" disabled selected>@lang('global.choose')</option>
                                @foreach(App\Organizer::all() as $organizer)
                                <option value="{{ $organizer->id }}"{{ isset($event) ? ($organizer->id==$event->organizer_id ? ' selected':'') : ($organizer->id==old('organizer') ? ' selected':'') }}>{{ $organizer->name }}</option>
                                @endforeach
                                <option value="other"{{ old('organizer')=='other' ? ' selected':'' }}>@lang('global.other')</option>
                              </select>
                              <input class="form-control" style="{{ isset($event) || old('organizer')!='other' ? 'display: none;':'' }}" id="other_organizer" name="other_organizer" type="text" value="{{ old('other_organizer') }}" placeholder="@lang('global.other')" />

                              @if ($errors->has('organizer'))
                                  <div class="alert alert-block alert-danger fade in">
                                      <strong>{{ $errors->first('organizer') }}</strong>
                                  </div>
                              @endif
                              @if ($errors->has('other_organizer'))
                                  <div class="alert alert-block alert-danger fade in">
                                      <strong>{{ $errors->first('other_organizer') }}</strong>
                                  </div>
                              @endif
                            </div>
                        </div>
                        <div class="form-group ">
                            <label for="" class="control-label col-lg-3">@lang('global.application_form')</label>
                            <div class="col-lg-6">

                                <label for="application_form">
                                  <input id="application_form" type="checkbox" name="application_form" value="1" {{ (isset($event) ? $event->application_form : old('application_form'))==1 ? ' checked':'' }}>
                                  @lang('global.has_application_form')
                                </label>

                                @if ($errors->has('application_form'))
                                    <div class="alert alert-block alert-danger fade in">
                                        <strong>{{ $errors->first('application_form') }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="form-group ">
                            <label for="photo" class="control-label col-lg-3">@lang('global.photo')</label>
                            <div class="col-lg-6">
                                <input id="photo" name="photo" type="file" />
                                @if ($errors->has('photo'))
                                    <div class="alert alert-block alert-danger fade in">
                                        <strong>{{ $errors->first('photo') }}</strong>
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
<script type="text/javascript" src="{{ asset('bucket/js/froala_editor_2/js/froala_editor.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('bucket/js/jquery.validate.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('bucket/js/bootstrap-datetimepicker/js/bootstrap-datetimepicker.js') }}"></script>
<script type="text/javascript" src="{{ asset('bucket/js/slug.js') }}"></script>
<script type="text/javascript">
  $("#event-form").validate();

  $('#organizer').click(function(){
    if($(this).val()=='other'){
      $('#other_organizer').show();
    } else {
      $('#other_organizer').hide();
    }
  });

  $(".form_datetime").datetimepicker({format: 'dd/mm/yyyy hh:ii', autoclose: true});

  $("#name").keyup(function(){
    $("#slug").val(slug($(this).val()));
  });

  $('textarea[name="description"]').froalaEditor({
    language: 'tr'
  })
</script>
@endsection
