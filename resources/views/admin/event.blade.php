@extends('layouts.admin.master')

@section('style')
<!--dynamic table-->
    <link href="{{ asset('bucket/js/datatables/jquery.dataTables.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('bucket/js/datatables/dataTables.material.min.css') }}" rel="stylesheet" />
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12">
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
          <header class="panel-heading tab-bg-dark-navy-blue">
            <ul class="nav nav-tabs nav-justified ">
              <li class="active">
                <a data-toggle="tab" href="#detail">@lang('global.detail')</a>
              </li>
              <li>
                <a data-toggle="tab" href="#applications">@lang('global.applications') ({{ $event->applications->count() }})</a>
              </li>
            </ul>
          </header>
          <div class="panel-body">
            <div class="tab-content tasi-tab">
              <div id="detail" class="tab-pane active">

              </div>
              <div id="applications" class="tab-pane ">
                @if($event->application_form)
                <table class="display table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>@lang('global.name')</th>
                      <th>@lang('global.email')</th>
                      <th>@lang('global.phone')</th>
                      <th>@lang('global.user')</th>
                      <th></th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($event->applications()->get() as $application)
                    <tr class="gradeU">
                      <td>{{ $application->name }}</td>
                      <td>{{ $application->email }}</td>
                      <td>{{ $application->phone }}</td>
                      <td>{{ $application->user_id ? $application->user->name : '-' }}</td>
                      <td class="icon-column">
                        <a href="{{ url('management/event/application/delete/'.$application->id) }}" onclick="return confirm('@lang('global.delete_confirm')');"><span rel="tooltip" title="@lang('global.delete')" data-placement="bottom"><i class="fa fa-trash" aria-hidden="true"></i></span></a>
                      </td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
                @else
                <div class="flash alert-info">
                    <p class="panel-body text-center">
                      @lang('global.no_application_required_for_event')
                    </p>
                </div>
                @endif
              </div>
            </div>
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
