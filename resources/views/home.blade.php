@extends('layouts.master')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-default">
                <div class="panel-heading">Dashboard</div>

                <div class="panel-body">
                    You are logged in!
                    @if(Auth::check())
                    {{ Auth::user()->team ? Auth::user()->team->name : 'Takım yok' }}
                    @endif

                    @if(Auth::check() && Auth::user()->group_id == 10)
                    <br /><br />
                    <a href="{{ url('management') }}" class="btn btn-primary">Management</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
