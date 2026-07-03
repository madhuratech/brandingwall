@extends('admin.auth.layout')
@section('content')
@section('title', 'Admin login')
<div class="row">
  <div class="col-lg-6 d-none d-lg-block bg-login-image"></div>
  <div class="col-lg-6">
    <div class="p-5">
      <div class="text-center">
        <h1 class="h4 text-gray-900 mb-4">Create a ReGet Account!</h1>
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
        {{ Form::open(['url' => route(ADMIN_ROUTE_NAME_PREFIX.".register"), 'class' => "user", 'method' => 'post', 'data-parsley-validate' => true, "data-parsley-trigger" => "change"]) }}
        <div class="form-group">
            {{ Form::text('name', '', ['class' => "form-control form-control-user", 'placeholder' => "Full Name"]) }}
        </div>
        <div class="form-group">
        {{ Form::text('email', '', ['class' => "form-control form-control-user", 'placeholder' => "Email Address"]) }}
        </div>
        <div class="form-group">
            {{ Form::text('phone_number', '', ['class' => "form-control form-control-user", 'placeholder' => "Phone Number"]) }}
        </div>
        <div class="form-group">
            {{ Form::password('password', ['class' => "form-control form-control-user", 'placeholder' => "Password"]) }}
        </div>
        <div class="form-group">
            {{ Form::password('password_confirmation', ['class' => "form-control form-control-user", 'placeholder' => "Confirm your passowrd"]) }}
        </div>
        <div class="form-group">
          <div class="custom-control custom-checkbox small">
            <input type="checkbox" name="accept_agreement" value="1" class="custom-control-input" id="customCheck">
            <label class="custom-control-label" for="customCheck">Accept Aggrementss?  <a class="small" href="#"> Privacy Policy </a> & <a class="small" href="#"> Conditions</a></label>
          </div>
        </div>
        <button type="submit" class="btn btn-primary btn-user btn-block">Register</button>
    {{ Form::close() }}
      <hr>
      <div class="text-center">
        Already Have an account? <a class="small" href="{{ route(ADMIN_ROUTE_NAME_PREFIX.'.login') }}"> Sign In</a>
      </div>                  
    </div>
  </div>
</div>
@endsection
