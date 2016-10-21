@extends('layouts.admin.master')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <section class="panel">
            <div class="panel-body ">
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

                <div class="mail-header row">
                    <div class="col-md-8">
                        <h4>{{ $announcement->title }}</h4>
                    </div>
                    <div class="col-md-4">
                        <div class="compose-btn pull-right">
                            <a href="{{ url('management/announcement/edit/'.$announcement->id) }}"class="btn  btn-sm btn-warning tooltips" data-original-title="@lang('global.edit')" type="button" data-toggle="tooltip" data-placement="top" title=""><i class="fa fa-edit"></i> </a>
                            <a href="{{ url('management/announcement/delete/'.$announcement->id) }}" onclick="return confirm('@lang('global.delete_confirm')');" class="btn btn-sm btn-danger tooltips" data-original-title="@lang('global.delete')" data-toggle="tooltip" data-placement="top" title=""><i class="fa fa-trash-o"></i></a>
                        </div>
                    </div>

                </div>

                <div class="mail-sender">
                    <div class="row">
                        <div class="col-md-8">
                            <img src="{{ $announcement->author->photo('small') }}" alt="">
                            <strong>{{ $announcement->author->name }}</strong>
                        </div>
                        <div class="col-md-4">
                            <p class="date"> {{ date('H:i - d/m/Y', strtotime($announcement->created_at)) }}</p>
                        </div>
                    </div>
                </div>
                <div class="view-mail">
                    <p>
                      {{ $announcement->title }}
                    </p>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection
