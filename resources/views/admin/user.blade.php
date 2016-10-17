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
      <a href="{{ url('management/member/confirm/'.$user->id) }}" class="btn btn-success btn-block">Confirm</a>
      <a href="{{ url('management/member/reject/'.$user->id) }}" class="btn btn-danger btn-block">Reject</a>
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

              <dt>Department</dt>
              <dd>{{ $user->department->name }}</dd>

              <dt>Student Number</dt>
              <dd>{{ $user->student_number }}</dd>

              <hr>

              <dt>Group</dt>
              <dd>{{ $user->group() }}</dd>

              <dt>Team</dt>
              <dd>{{ $user->team ? $user->team->name : '-' }}</dd>

              <hr>

              <dt>Gender</dt>
              <dd>{{ $user->gender() }}</dd>

              <dt>Birthday</dt>
              <dd>{{ date("d F Y", strtotime($user->birthday)) }}</dd>

              <dt>Phone</dt>
              <dd>{{ $user->phone }}</dd>

              <dt>E-mail</dt>
              <dd>{{ $user->email }}</dd>

              <dt>Website</dt>
              <dd><a href="{{ $user->website }}">{{ $user->website }}</a></dd>

              <dt>Bio</dt>
              <dd>{{ $user->bio }}</dd>

              <dt>Whatsapp</dt>
              <dd><input type="checkbox" disabled{{ $user->whatsapp==1 ? ' checked':'' }}></dd>
            </dl>

          </div>
        </section>
    </div>
</div>
@endsection
