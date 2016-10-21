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
                    <form class="form-horizontal" id="announcement-form" method="post">
                        {{ csrf_field() }}
                        <div class="form-group ">
                            <label for="title" class="control-label col-lg-3">@lang('global.announcement_title')</label>
                            <div class="col-lg-6">
                                <input class="form-control " id="title" name="title" type="text" minlength="3" value="{{ isset($announcement) ? $announcement->title : old('title') }}" required />
                                @if ($errors->has('title'))
                                    <div class="alert alert-block alert-danger fade in">
                                        <strong>{{ $errors->first('title') }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="form-group ">
                            <label for="slug" class="control-label col-lg-3">@lang('global.announcement_slug')</label>
                            <div class="col-lg-6">
                                <input class="form-control " id="slug" name="slug" type="text" minlength="3" value="{{ isset($announcement) ? $announcement->slug : old('slug') }}" required />
                                @if ($errors->has('slug'))
                                    <div class="alert alert-block alert-danger fade in">
                                        <strong>{{ $errors->first('slug') }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="form-group ">
                            <label for="content" class="control-label col-lg-3">@lang('global.announcement_content')</label>
                            <div class="col-lg-6">
                                <textarea class="form-control " id="content" name="content" minlength="3" required />{{ isset($announcement) ? $announcement->content : old('content') }}</textarea>
                                @if ($errors->has('content'))
                                    <div class="alert alert-block alert-danger fade in">
                                        <strong>{{ $errors->first('title') }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-lg-offset-3 col-lg-6">
                                <button class="btn btn-primary" type="submit">@lang('global.submit')</button>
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
<script type="text/javascript" src="{{ asset('bucket/js/slug.js') }}"></script>
<script type="text/javascript">
  $("#announcement-form").validate();
  $("#title").keyup(function(){
    $("#slug").val(slug($(this).val()));
  });
</script>
@endsection
