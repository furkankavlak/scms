@extends('layouts.admin.master')

@section('content')
<div class="row">
    <div class="col-lg-4">
      <section class="panel">
        <div class="panel-body">
          <h1 style="color:#1fb5ad;margin:0;font-weight:bold;font-size:20pt;text-align:center;">{{ $user->name }}</h1>
        </div>
      </section>
      <section class="panel">
        <div class="panel-body profile-information">
           <div class="profile-pic text-center">
             <img src="{{ $user->photo('medium') }}" alt=""/>
           </div><br>
        </div>
      </section>
      @if($user->confirmed==0)
      <a href="{{ url('management/member/confirm/'.$user->id) }}" class="btn btn-success btn-block">@lang('global.confirm')</a>
      <a href="{{ url('management/member/reject/'.$user->id) }}" class="btn btn-danger btn-block">@lang('global.reject')</a>
      @endif
    </div>
    <div class="col-md-8">
      @if (Session::has('message'))
        <div class="flash alert-{{ Session::get('color') }}">
            <p class="panel-body">
                {{ Session::get('message') }}
            </p>
        </div>
      @endif
      <section class="panel">
        <div class="panel-body">
            <dl class="dl-horizontal">

              <dt>@lang('global.grade')</dt>
              <dd>@lang('auth.'.$user->grade())</dd>

              <dt>@lang('global.department')</dt>
              <dd>{{ $user->department->name }}</dd>

              <dt>@lang('global.student_number')</dt>
              <dd>{{ $user->student_number }}</dd>

              <hr>

              <dt>@lang('global.group')</dt>
              <dd>{{ $user->group() }}</dd>

              <dt>@lang('global.team')</dt>
              <dd>{{ $user->team ? $user->team->name : '-' }}</dd>

              <hr>

              <dt>@lang('global.gender')</dt>
              <dd>@lang('auth.'.$user->gender())</dd>

              <dt>@lang('global.birthday')</dt>
              <dd>{{ date("d", strtotime($user->birthday)) }} @lang('auth.month_'.date("n", strtotime($user->birthday))) {{ date("Y", strtotime($user->birthday)) }}</dd>

              <dt>@lang('global.phone')</dt>
              <dd>{{ $user->phone }}</dd>

              <dt>@lang('global.email')</dt>
              <dd>{{ $user->email }}</dd>

              <dt>@lang('global.website')</dt>
              <dd><a href="{{ $user->website }}">{{ $user->website }}</a></dd>

              <dt>@lang('global.bio')</dt>
              <dd>{{ $user->bio }}</dd>

              <dt>@lang('global.whatsapp')</dt>
              <dd><input type="checkbox" disabled{{ $user->whatsapp==1 ? ' checked':'' }}></dd>
            </dl>

          </div>
        </section>
    </div>
</div>
@endsection
