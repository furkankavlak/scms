@extends('layouts.admin.master')

@section('style')
<link rel="stylesheet" type="text/css" href="{{ asset('bucket/js/bootstrap-datetimepicker/css/datetimepicker.css') }}" />
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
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
      <section class="panel">
          <header class="panel-heading">
              {{ isset($title) ? $title:'' }}
          </header>
          <div class="panel-body">
              <a href="#upload" data-toggle="modal" type="button" class="btn pull-right btn-sm"><i class="fa fa-upload"></i> @lang('admin.upload_new_photo')</a>
              <div id="gallery" class="media-gal">
                  @foreach($gallery->photos()->get() as $photo)
                  <div class="item" >
                      <img src="{{ $photo->photo('small') }}" alt="" />
                      <p></p>
                      <a target="_blank" href="{{ $photo->photo('big') }}" class="btn btn-white btn-sm"><i class="fa fa-arrows-alt"></i></a>
                      <a onclick="deleteItem(54129);" class="btn btn-danger btn-sm pull-right"><i class="fa fa-trash-o"></i></a>
                  </div>
                  @endforeach
              </div>

          </div>
      </section>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="upload" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">@lang('admin.upload_new_photo')</h4>
            </div>

            <div class="modal-body row">

              <form class="form-horizontal" id="photo-form" method="post" action="{{ url('management/gallery/photo/add/'.$gallery->id )}}" enctype="multipart/form-data">
                  {{ csrf_field() }}
                  <div class="form-group ">
                      <label for="photo" class="control-label col-lg-3">@lang('admin.photo')</label>
                      <div class="col-lg-6">
                          <input id="photo" name="photo" type="file" required />
                          @if ($errors->has('photo'))
                              <div class="alert alert-block alert-danger fade in">
                                  <strong>{{ $errors->first('photo') }}</strong>
                              </div>
                          @endif
                      </div>
                  </div>
                  <div class="form-group ">
                      <label for="name" class="control-label col-lg-3">@lang('admin.photo_name')</label>
                      <div class="col-lg-6">
                          <input class="form-control" id="name" name="name" type="text" minlength="3" value="{{ old('name') }}" required />
                          @if ($errors->has('name'))
                              <div class="alert alert-block alert-danger fade in">
                                  <strong>{{ $errors->first('name') }}</strong>
                              </div>
                          @endif
                      </div>
                  </div>
                  <div class="form-group ">
                      <label for="slug" class="control-label col-lg-3">@lang('admin.photo_slug')</label>
                      <div class="col-lg-6">
                          <input class="form-control" id="slug" name="slug" type="text" minlength="3" value="{{ old('slug') }}" required />
                          @if ($errors->has('slug'))
                              <div class="alert alert-block alert-danger fade in">
                                  <strong>{{ $errors->first('slug') }}</strong>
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
    </div>
</div>
<!-- modal -->
@endsection

@section('script')
<script type="text/javascript" src="{{ asset('bucket/js/jquery.validate.min.js') }}"></script>
<script type="text/javascript">
  $("#photo-form").validate();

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

  function deleteItem(id){
    if (confirm('İçeriği silmek istediğinize emin misiniz?')) {
      $.post("ajax/icerik-sil.php", {id:id}, "json")
      .success(function(result){
        if(result.success)
          $("#item-"+id).fadeOut(500, function(){ $(this).remove();});
      });
    }
  }
</script>
@endsection
