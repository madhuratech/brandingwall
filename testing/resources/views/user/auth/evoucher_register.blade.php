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
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="tab-content">
                        <div class="tab-pane registration-tab fade show active" id="registration-tab" role="tabpanel">
                            <h3 class="item-title">Sign Up Your Account & Get Reward</h3>
                            @if (session('status'))
                                <div class="alert alert-success" role="alert">
                                    {{ session('status') }}
                                </div>
                            @endif
                            {{ Form::open(['route' => USER_ROUTE_NAME_PREFIX . '.evoucher_register', 'method' => 'POST', 'id' => 'register-form']) }}
                            <input type="hidden" name="evoucher_id" value="{{$evoucher_id}}">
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
