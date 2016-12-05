@extends('layouts.admin.master')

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
                    <form class="form-horizontal" id="slide-form" method="post" enctype="multipart/form-data">
                        {{ csrf_field() }}
                        <div class="form-group ">
                            <label for="title" class="control-label col-lg-3">@lang('global.slide_title')</label>
                            <div class="col-lg-6">
                                <input class="form-control " id="title" name="title" type="text" minlength="3" value="{{ isset($slide) ? $slide->title : old('title') }}" />
                                @if ($errors->has('title'))
                                    <div class="alert alert-block alert-danger fade in">
                                        <strong>{{ $errors->first('title') }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="form-group ">
                            <label for="text" class="control-label col-lg-3">@lang('global.slide_text')</label>
                            <div class="col-lg-6">
                                <textarea class="form-control " id="text" name="text" type="text">{{ isset($slide) ? $slide->text : old('text') }}</textarea>
                                @if ($errors->has('text'))
                                    <div class="alert alert-block alert-danger fade in">
                                        <strong>{{ $errors->first('text') }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="form-group ">
                            <label for="button_text" class="control-label col-lg-3">@lang('global.slide_button_text')</label>
                            <div class="col-lg-6">
                                <input class="form-control " id="button_text" name="button_text" type="text" minlength="3" value="{{ isset($slide) ? $slide->button_text : old('button_text') }}" />
                                @if ($errors->has('button_text'))
                                    <div class="alert alert-block alert-danger fade in">
                                        <strong>{{ $errors->first('button_text') }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="form-group ">
                            <label for="button_url" class="control-label col-lg-3">@lang('global.slide_button_url')</label>
                            <div class="col-lg-6">
                                <input class="form-control " id="button_url" name="button_url" type="text" minlength="3" value="{{ isset($slide) ? $slide->button_url : old('button_url') }}" />
                                @if ($errors->has('button_url'))
                                    <div class="alert alert-block alert-danger fade in">
                                        <strong>{{ $errors->first('button_url') }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="form-group ">
                            <label for="image" class="control-label col-lg-3">@lang('global.slide_image')</label>
                            <div class="col-lg-6">
                                <input id="image" name="image" type="file" />
                                @if ($errors->has('image'))
                                    <div class="alert alert-block alert-danger fade in">
                                        <strong>{{ $errors->first('image') }}</strong>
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
  $("#slide-form").validate();
</script>
@endsection
