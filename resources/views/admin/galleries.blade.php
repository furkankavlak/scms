@extends('layouts.admin.master')

@section('style')
<!--dynamic table-->
    <link href="{{ asset('bucket/js/advanced-datatable/css/demo_page.css') }}" rel="stylesheet" />
    <link href="{{ asset('bucket/js/advanced-datatable/css/demo_table.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('bucket/js/data-tables/DT_bootstrap.css') }}" />
    <link href="{{ asset('bucket/css/icons.css') }}" rel="stylesheet" />
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12">
        <section class="panel">
            <header class="panel-heading">
                {{ isset($title) ? $title:'' }}
            </header>
            <div class="panel-body">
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
              <table class="display table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>@lang('global.name')</th>
                    <th>@lang('global.event')</th>
                    <th></th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($galleries as $gallery)
                  <tr class="gradeU">
                    <td>{{ $gallery->name }}</td>
                    <td>{{ $gallery->event ? $gallery->event->name : '-' }}</td>
                    <td class="icon-column">
                      <a href="{{ url('management/gallery/show/'.$gallery->id) }}"><span rel="tooltip" title="@lang('admin.show')" data-placement="bottom"><i class="icol-magnifier"></i></span></a>&nbsp;&nbsp;
                      <a href="{{ url('management/gallery/edit/'.$gallery->id) }}"><span rel="tooltip" title="@lang('admin.edit')" data-placement="bottom"><i class="icol-pencil"></i></span></a>&nbsp;&nbsp;
                      <a href="{{ url('management/gallery/delete/'.$gallery->id) }}" onclick="return confirm('@lang('admin.delete_confirm')');"><span rel="tooltip" title="@lang('admin.delete')" data-placement="bottom"><i class="icol-cross"></i></span></a>
                    </td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
        </section>
    </div>
</div>
@endsection

@section('script')
<!--dynamic table-->
<script type="text/javascript" language="javascript" src="{{ asset('bucket/js/advanced-datatable/js/jquery.dataTables.js') }}"></script>
<script type="text/javascript" src="{{ asset('bucket/js/data-tables/DT_bootstrap.js') }}"></script>
<!--script for this page-->
<script type="text/javascript">
  $('table').dataTable();
</script>

@endsection
