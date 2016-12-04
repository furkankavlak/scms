@extends('layouts.admin.master')

@section('style')
<!--dynamic table-->
    <link href="{{ asset('bucket/js/datatables/jquery.dataTables.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('bucket/js/datatables/dataTables.material.min.css') }}" rel="stylesheet" />
    <style media="screen">
      .dataTables input.form-control{
        float: left;
      }
    </style>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12">
        <section class="panel">
            <header class="panel-heading">
                {{ isset($title) ? $title:'' }}
                <span class="tools pull-right">
                    <a class="fa fa-chevron-down" href="javascript:;"></a>
                    <a class="fa fa-cog" href="javascript:;"></a>
                    <a class="fa fa-times" href="javascript:;"></a>
                 </span>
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
                    <th>@lang('global.student_number')</th>
                    <th>@lang('global.name')</th>
                    <th>@lang('global.department')</th>
                    <th>@lang('global.grade')</th>
                    <th></th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($users as $user)
                  <tr class="gradeU">
                    <td>{{ $user->student_number }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->department->name }}</td>
                    <td>@lang('auth.'.$user->grade())</td>
                    <td class="icon-column">
                      <a href="{{ url('management/member/show/'.$user->id) }}"><span rel="tooltip" title="@lang('global.show')" data-placement="bottom"><i class="fa fa-search" aria-hidden="true"></i></span></a>
                      <a href="{{ url('management/member/edit/'.$user->id) }}"><span rel="tooltip" title="@lang('global.edit')" data-placement="bottom"><i class="fa fa-pencil" aria-hidden="true"></i></span></a>
                      <a href="{{ url('management/member/delete/'.$user->id) }}" onclick="return confirm('@lang('global.delete_confirm')');"><span rel="tooltip" title="@lang('global.delete')" data-placement="bottom"><i class="fa fa-trash" aria-hidden="true"></i></span></a>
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
<script type="text/javascript" language="javascript" src="{{ asset('bucket/js/datatables/js/jquery.dataTables.min.js') }}"></script>
<script type="text/javascript" language="javascript" src="{{ asset('bucket/js/datatables/js/dataTables.bootstrap.min.js') }}"></script>
<!--script for this page-->
<script type="text/javascript">
  $('table').dataTable({"aaSorting": []});
  $('[rel="tooltip"]').tooltip();
</script>

@endsection
