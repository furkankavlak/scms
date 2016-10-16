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
                    <form class="form-horizontal" id="gallery-form" method="post">
                        {{ csrf_field() }}
                        <div class="form-group ">
                            <label for="name" class="control-label col-lg-3">@lang('admin.gallery_name')</label>
                            <div class="col-lg-6">
                                <input class="form-control " id="name" name="name" type="text" minlength="3" value="{{ isset($gallery) ? $gallery->name : old('name') }}" required />
                                @if ($errors->has('name'))
                                    <div class="alert alert-block alert-danger fade in">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="form-group ">
                            <label for="slug" class="control-label col-lg-3">@lang('admin.gallery_slug')</label>
                            <div class="col-lg-6">
                                <input class="form-control " id="slug" name="slug" type="text" minlength="3" value="{{ isset($gallery) ? $gallery->slug : old('slug') }}" required />
                                @if ($errors->has('slug'))
                                    <div class="alert alert-block alert-danger fade in">
                                        <strong>{{ $errors->first('slug') }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="form-group ">
                            <label for="event" class="control-label col-lg-3">@lang('admin.gallery_event')</label>
                            <div class="col-lg-6">
                                <select class="form-control" id="event" name="event">
                                  <option value="">This gallery does not belong to any event.</option>
                                  @foreach(App\Event::all() as $event)
                                  <option value="{{ $event->id }}"{{ isset($gallery) ? ($event->id==$gallery->event_id ? ' selected':'') : ($event->id==old('event') ? ' selected':'') }}>{{ $event->name }}</option>
                                  @endforeach
                                </select>
                                @if ($errors->has('event'))
                                    <div class="alert alert-block alert-danger fade in">
                                        <strong>{{ $errors->first('event') }}</strong>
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
<script type="text/javascript">
  $("#gallery-form").validate();
  function slugify(text){
    return text.toString().toLowerCase()
      .replace(/\s+/g, '-')           // Replace spaces with -
      .replace(/[^\w\-]+/g, '')       // Remove all non-word chars
      .replace(/\-\-+/g, '-')         // Replace multiple - with single -
      .replace(/^-+/, '')             // Trim - from start of text
      .replace(/-+$/, '');            // Trim - from end of text
  }
  $("#name").keyup(function(){
    $("#slug").val(slugify($(this).val()));
  });
</script>
@endsection
