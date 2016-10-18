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
                    <form class="form-horizontal" id="user-form" method="post">
                        {{ csrf_field() }}

                        <div class="form-group{{ $errors->has('group') ? ' has-error' : '' }}">
                            <label for="group" class="col-md-4 control-label">@lang('auth.member_group')</label>

                            <div class="col-md-6">
                                <select class="form-control" name="group">
                                  <option value="0"></option>
                                  @foreach(App\User::getGroups() as $key => $group)
                                  <option value="{{ $key }}"{{ $key==$user->group_id ? ' selected':'' }}>{{ $group }}</option>
                                  @endforeach
                                </select>

                                @if ($errors->has('group'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('group') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group{{ $errors->has('team') ? ' has-error' : '' }}">
                            <label for="team" class="col-md-4 control-label">@lang('auth.team')</label>

                            <div class="col-md-6">
                                <select class="form-control" name="team">
                                  <option value="0">@lang('auth.no_team')</option>
                                  @foreach(App\Team::all() as $team)
                                  <option value="{{ $team['id'] }}"{{ $user->team && $team['id']==$user->team->id ? ' selected':'' }}>{{ $team['name'] }}</option>
                                  @endforeach
                                </select>

                                @if ($errors->has('team'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('team') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group{{ $errors->has('name') ? ' has-error' : '' }}">
                            <label for="name" class="col-md-4 control-label">@lang('auth.name')</label>

                            <div class="col-md-6">
                                <input id="name" type="text" class="form-control" name="name" value="{{ $user->name }}" required autofocus>

                                @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group{{ $errors->has('student_number') ? ' has-error' : '' }}">
                            <label for="student_number" class="col-md-4 control-label">@lang('auth.student_number')</label>

                            <div class="col-md-6">
                                <input id="student_number" type="text" class="form-control" name="student_number" value="{{ $user->student_number }}" required>

                                @if ($errors->has('student_number'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('student_number') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group{{ $errors->has('department') ? ' has-error' : '' }}">
                            <label for="department" class="col-md-4 control-label">@lang('auth.department')</label>

                            <div class="col-md-6">
                                <select class="form-control" name="department">
                                  <option value="0"></option>
                                  @foreach(App\Department::all() as $department)
                                  <option value="{{ $department['id'] }}"{{ $department['id']==$user->department->id ? ' selected':'' }}>{{ $department['name'] }}</option>
                                  @endforeach
                                </select>

                                @if ($errors->has('department'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('department') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group{{ $errors->has('grade') ? ' has-error' : '' }}">
                            <label for="grade" class="col-md-4 control-label">@lang('auth.grade')</label>

                            <div class="col-md-6">
                                <select class="form-control" name="grade">
                                  @foreach(App\User::getGrades() as $key => $grade)
                                  <option value="{{ $key }}"{{ $key==$user->grade ? ' selected':'' }}>{{ $grade }}</option>
                                  @endforeach
                                </select>

                                @if ($errors->has('grade'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('grade') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group{{ $errors->has('gender') ? ' has-error' : '' }}">
                            <label for="gender" class="col-md-4 control-label">@lang('auth.gender')</label>

                            <div class="col-md-6">
                                <select class="form-control" name="gender">
                                  @foreach(App\User::getGenders() as $key => $gender)
                                  <option value="{{ $key }}"{{ $key==$user->gender ? ' selected':'' }}>{{ $gender }}</option>
                                  @endforeach
                                </select>

                                @if ($errors->has('gender'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('gender') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group{{ $errors->has('birthday') ? ' has-error' : '' }}">
                            <label for="birthday" class="col-md-4 control-label">@lang('auth.birthday')</label>

                            <div class="col-md-6">
                                <input id="birthday" placeholder="@lang('global.dd_mm_yyyy')" data-mask="99/99/9999" onclick="this.select();" type="text" class="form-control" name="birthday" value="{{ date('d/m/Y', strtotime($user->birthday)) }}" required>

                                @if ($errors->has('birthday'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('birthday') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group{{ $errors->has('phone') ? ' has-error' : '' }}">
                            <label for="phone" class="col-md-4 control-label">@lang('auth.phone')</label>

                            <div class="col-md-6">
                                <input id="phone" type="text" class="form-control" name="phone" value="{{ $user->phone }}" required>

                                @if ($errors->has('phone'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('phone') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
                            <label for="email" class="col-md-4 control-label">E-Mail Address</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control" name="email" value="{{ $user->email }}" required>

                                @if ($errors->has('email'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group{{ $errors->has('website') ? ' has-error' : '' }}">
                            <label for="website" class="col-md-4 control-label">Website</label>

                            <div class="col-md-6">
                                <input id="website" type="text" class="form-control" name="website" value="{{ $user->website }}">

                                @if ($errors->has('website'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('website') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group{{ $errors->has('bio') ? ' has-error' : '' }}">
                            <label for="bio" class="col-md-4 control-label">Bio</label>

                            <div class="col-md-6">
                                <textarea id="bio" class="form-control" name="bio">{{ $user->bio }}</textarea>

                                @if ($errors->has('bio'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('bio') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group{{ $errors->has('whatsapp') ? ' has-error' : '' }}">

                            <div class="col-md-offset-4">

                                <label for="whatsapp">
                                  <input id="whatsapp" type="checkbox" name="whatsapp" value="1" {{ $user->whatsapp==1 ? ' checked':'' }}>
                                  @lang('auth.whatsapp')
                                </label>

                                @if ($errors->has('whatsapp'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('whatsapp') }}</strong>
                                    </span>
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
<script type="text/javascript" src="{{ asset('bucket/js/bootstrap-inputmask/bootstrap-inputmask.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('bucket/js/jquery.validate.min.js') }}"></script>
<script type="text/javascript">
  $("#user-form").validate();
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
