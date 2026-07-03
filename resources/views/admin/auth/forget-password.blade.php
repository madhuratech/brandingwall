@extends('admin.auth.layout')
@section('content')
@section('title', 'Admin - Forget Password')
<div class="row">
    <div class="col-lg-6 d-none d-lg-block bg-password-image"></div>
    <div class="col-lg-6">
    <div class="p-5">
        <div class="text-center">
        <h1 class="h4 text-gray-900 mb-2">Forgot Your Password?</h1>
        <p class="mb-4">We get it, stuff happens. Just enter your email address below and we'll send you a link to reset your password!</p>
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
        {{ Form::open(['url' => route(ADMIN_ROUTE_NAME_PREFIX.'.password.email'), 'class' => "user"]) }}
        <div class="form-group">
            {{ Form::text('email', '', ['class' => "form-control form-control-user", 'placeholder' => "Enter Email Address..."]) }}
            @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>        
        <button type="submit" class="btn btn-primary btn-user btn-block">
            Reset Password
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
