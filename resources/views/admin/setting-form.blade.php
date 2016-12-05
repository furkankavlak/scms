@extends('layouts.admin.master')

@section('style')
<!-- <link href="{{ asset('bucket/js/froala_editor_2/css/froala_editor.min.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('bucket/js/froala_editor_2/css/froala_style.min.css') }}" rel="stylesheet" type="text/css" /> -->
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
                    <form class="form-horizontal" id="setting-form" method="post">
                        {{ csrf_field() }}
                        <div class="form-group ">
                            <label for="name" class="control-label col-lg-3">@lang('global.setting')</label>
                            <div class="col-lg-6">@lang('settings.'.$key)</div>
                        </div>
                        <div class="form-group ">
                            <label for="slug" class="control-label col-lg-3">@lang('global.value')</label>
                            <div class="col-lg-6">
                                <textarea class="form-control" id="setting" name="setting" rows="5">{{ isset($setting) ? $setting : old('setting') }}</textarea>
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
<!-- <script type="text/javascript" src="{{ asset('bucket/js/froala_editor_2/js/froala_editor.min.js') }}"></script> -->
<script type="text/javascript" src="{{ asset('bucket/js/jquery.validate.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('bucket/js/slug.js') }}"></script>
<script type="text/javascript">
  $("#setting-form").validate();
  // $('textarea').froalaEditor({
  //   toolbarButtons: ['undo', 'redo' , '|', 'bold', 'italic', 'underline', 'strikethrough', 'subscript', 'superscript', 'outdent', 'indent', 'clearFormatting', 'insertTable', 'html'],
  //   toolbarButtonsXS: ['undo', 'redo' , '-', 'bold', 'italic', 'underline'],
  //   language: 'tr'
  // })
</script>
@endsection
