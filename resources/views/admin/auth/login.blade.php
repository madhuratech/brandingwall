@extends('admin.auth.layout')
@section('content')
@section('title', 'Admin login')
<div class="row">
  <div class="col-lg-6 d-none d-lg-block bg-login-image"></div>
  <div class="col-lg-6">
    <div class="p-5">
      <div class="text-center">
        <h1 class="h4 text-gray-900 mb-4">Welcome Back!</h1>
      </div>     
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif
        {{ Form::open(['url' => route(ADMIN_ROUTE_NAME_PREFIX.".login"), 'class' => "user", 'method' => 'post', 'data-parsley-validate' => true, "data-parsley-trigger" => "change"]) }}
			<div class="form-group">
				{{ Form::text('email', '', ['class' => "form-control form-control-user", 'placeholder' => "Enter Email Address..."]) }}
			</div>
			<div class="form-group">
				{{ Form::password('password', ['class' => "form-control form-control-user", 'placeholder' => "Password"]) }}
			</div>
			<div class="form-group">
				<div class="custom-control custom-checkbox small">
					<input type="checkbox" name="remember" class="custom-control-input" id="customCheck">
					<label class="custom-control-label" for="customCheck">Remember Me</label>
				</div>
			</div>
			<button type="submit" class="btn btn-primary btn-user btn-block">Login</button>
    	{{ Form::close() }}
      <hr>
      <div class="text-center">
        <a class="small" href="{{ route(ADMIN_ROUTE_NAME_PREFIX.'.password.request') }}">Forgot Password?</a>
      </div>                  
    </div>
  </div>
</div>
@endsection
