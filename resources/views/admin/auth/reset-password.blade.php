@extends('admin.auth.layout')
@section('content')
<!-- Nested Row within Card Body -->
@section('title', 'Reset Password')
<div class="row">
    <div class="col-lg-6 d-none d-lg-block bg-password-image"></div>
    <div class="col-lg-6">
    <div class="p-5">
        <div class="text-center">
            <h1 class="h4 text-gray-900 mb-2">Reset Your Password</h1>        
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
        @if (session('status'))
            <div class="alert alert-success" role="alert">
                {{ session('status') }}
            </div>
        @endif
        {{ Form::open(['url' => route(ADMIN_ROUTE_NAME_PREFIX.'.password.update'), 'class' => "user"]) }}
        <input type="hidden" name="token" value="{{ $token }}">
        <div class="form-group">
            {{ Form::text('email', $email ?? old('email'), ['class' => "form-control form-control-user", 'autofocus' => 'true', 'autocomplete' => "email", 'placeholder' => "Enter Email Address..."]) }}            
        </div>  
        <div class="form-group">
            {{ Form::password('password', ['class' => "form-control form-control-user", 'placeholder' => "Password"]) }}            
        </div>  
        <div class="form-group">
            {{ Form::password('password_confirmation', ['class' => "form-control form-control-user", 'placeholder' => "Password Confirmation"]) }}            
        </div>        
        <button type="submit" class="btn btn-primary btn-user btn-block">
            {{ __('Reset Password') }}
        </button>
        {{ Form::close() }}
        <hr>        
        <div class="text-center">
        <a class="small" href="{{ route(ADMIN_ROUTE_NAME_PREFIX.'.login') }}">Already have an account? Login!</a>
        </div>
    </div>
    </div>
</div>
@endsection
