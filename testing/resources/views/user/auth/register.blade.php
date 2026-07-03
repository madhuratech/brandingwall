@extends('user.layouts.layout', ['visible' => false])
@section('content')
    <!--=====================================-->
    <!--=          Header Menu Start       	=-->
    <!--=====================================-->
    <div class="login-page-wrap">
        <div class="content-wrap">
            <div class="login-content">
                <div class="item-logo">
                    <a href="{{ route('user.home') }}"><img src="{{ asset('assets/user/media/logo.jpg') }}" alt="logo"></a>
                </div>
                <div class="login-form-wrap">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route(USER_ROUTE_NAME_PREFIX . '.login-form') }}"><i
                                    class="icofont-users-alt-4"></i> Sign In </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="javascript:"><i class="icofont-download"></i> Registration</a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane registration-tab fade show active" id="registration-tab" role="tabpanel">
                            <h3 class="item-title">Sign Up Your Account</h3>
                            @if (session('status'))
                                <div class="alert alert-success" role="alert">
                                    {{ session('status') }}
                                </div>
                            @endif
                            {{ Form::open(['route' => USER_ROUTE_NAME_PREFIX . '.user_register', 'method' => 'POST', 'id' => 'register-form']) }}
                            <div class="form-group">
                                {{ Form::text('name', null, ['class' => 'form-control', 'placeholder' => 'Username']) }}
                            </div>
                            <div class="form-group">
                                {{ Form::email('email', null, ['class' => 'form-control', 'placeholder' => 'Your E-mail']) }}
                            </div>
                            <div class="form-group">
                                {{ Form::number('phone_number', null, ['class' => 'form-control', 'placeholder' => 'Your Phone number']) }}
                            </div>
                            <div class="form-group">
                                {{ Form::password('password', ['class' => 'form-control', 'placeholder' => 'Password']) }}
                            </div>
                            <div class="form-group">
                                {{ Form::password('password_confirmation', ['class' => 'form-control form-control-user', 'placeholder' => 'Confirm your passowrd']) }}
                            </div>
                            {{-- <div class="form-group">
                                {{ Form::date('dob', null, ['class' => 'form-control', 'placeholder' => 'Your Birth Day']) }}
                            </div>
                            <div class="form-group">
                                {{ Form::select('gender', gender(), null, ['class' => 'select2', 'data-placeholder' => 'Select Gender']) }}
                            </div> --}}
                            <div class="form-group">
                                <div class="form-check mb-3">
                                    {{ Form::checkbox('account_type', 2, false, ['class' => 'form-check-input', 'id' => 'validationFormCheck1']) }}
                                    <label class="form-check-label" for="validationFormCheck1">Enable Brand Promotion?</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="form-check mb-3">
                                    {{ Form::checkbox('is_agree', 1, false, ['class' => 'form-check-input', 'id' => 'validationFormCheck1']) }}
                                    <label class="form-check-label" for="validationFormCheck1">I accept the <a
                                            href="#">Terms and Conditions</a></label>
                                </div>
                            </div>
                            <div class="form-group reset-password">
                                <a href="{{ route(USER_ROUTE_NAME_PREFIX . '.login') }}">Already have an account?</a>
                            </div>
                            <div class="form-group">
                                <input type="submit" name="registration" class="submit-btn" value="Complete Registration">
                            </div>
                            {{ Form::close() }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="map-line">
                <img src="{{ asset('assets/user/media/banner/map_line.png') }}" alt="map">
                <ul class="map-marker">
                    <li><img src="{{ asset('assets/user/media/banner/marker_1.png') }}" alt="marker"></li>
                    <li><img src="{{ asset('assets/user/media/banner/marker_2.png') }}" alt="marker"></li>
                    <li><img src="{{ asset('assets/user/media/banner/marker_3.png') }}" alt="marker"></li>
                    <li><img src="{{ asset('assets/user/media/banner/marker_4.png') }}" alt="marker"></li>
                </ul>
            </div>
        </div>
    </div>
    @push('script')
        {!! JsValidator::formRequest('App\Http\Requests\User\RegisterRequest', '#register-form') !!}
    @endpush
@endsection
