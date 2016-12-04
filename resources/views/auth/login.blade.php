@extends('layouts.master')

@section('style')
<link rel="stylesheet" href="assets/css/pages/page_log_reg_v1.css">
@endsection

@section('content')
		<!-- <div class="breadcrumbs">
			<div class="container">
				<h1 class="pull-left">Login</h1>
				<ul class="pull-right breadcrumb">
					<li><a href="index.html">Home</a></li>
					<li><a href="">Pages</a></li>
					<li class="active">Login</li>
				</ul>
			</div>
		</div> -->


		<div class="container content">
			<div class="row">
				<div class="col-md-4 col-md-offset-4 col-sm-6 col-sm-offset-3">
					<form class="reg-page" role="form" method="POST" action="{{ url('/login') }}">
            {{ csrf_field() }}
						<div class="reg-header">
							<h2>@lang('auth.login')</h2>
						</div>

            @if ($errors->has('email'))
                <span class="help-block">
                    <strong>{{ $errors->first('email') }}</strong>
                </span>
            @endif
						<div class="input-group margin-bottom-20">
							<span class="input-group-addon"><i class="fa fa-envelope"></i></span>
              <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" placeholder="E-mail" required autofocus>
						</div>

            @if ($errors->has('password'))
                <span class="help-block">
                    <strong>{{ $errors->first('password') }}</strong>
                </span>
            @endif
						<div class="input-group margin-bottom-20">
							<span class="input-group-addon"><i class="fa fa-lock"></i></span>
              <input id="password" type="password" class="form-control" name="password" placeholder="Password" required>
						</div>

						<div class="row">
							<div class="col-md-6 checkbox">
								<label><input type="checkbox" name="remember"> Remember Me</label>
							</div>
							<div class="col-md-6">
								<button class="btn-u pull-right" type="submit">@lang('auth.login')</button>
							</div>
						</div>

						<hr>

						<h4>@lang('auth.forgot_password')</h4>
						<p>no worries, <a class="color-green" href="{{ url('/password/reset') }}">click here</a> to reset your password.</p>
					</form>
				</div>
			</div>
		</div>
<!--




<div class="container">
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-default">
                <div class="panel-heading">Login</div>
                <div class="panel-body">
                    <form class="form-horizontal" role="form" method="POST" action="{{ url('/login') }}">
                        {{ csrf_field() }}

                        <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
                            <label for="email" class="col-md-4 control-label">E-Mail Address</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required autofocus>

                                @if ($errors->has('email'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
                            <label for="password" class="col-md-4 control-label">Password</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control" name="password" required>

                                @if ($errors->has('password'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-md-6 col-md-offset-4">
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" name="remember"> Remember Me
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-md-8 col-md-offset-4">
                                <button type="submit" class="btn btn-primary">
                                    @lang('auth.login')
                                </button>

                                <a class="btn btn-link" href="{{ url('/password/reset') }}">
                                    @lang('auth.forgot_password')
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>-->
@endsection
