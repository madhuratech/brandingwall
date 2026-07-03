@extends('user.layouts.layout', ['visible' => false])
@section('content')
    <div class="login-page-wrap">
        <div class="content-wrap">
            <div class="login-content">
                <div class="item-logo">
                    <a href="{{ route('user.home') }}"><img src="{{ asset('assets/user/media/logo.jpg') }}" alt="logo"></a>
                </div>
                <div class="login-form-wrap">

                    <div class="tab-content">
                        <div class="tab-pane registration-tab fade show active" id="registration-tab" role="tabpanel">
                            <h3 class="item-title">Account suspended</h3>
                            Please contact to admin support for activating your account.
                            <a href="{{ route('user.contact') }}">Contact Support</a>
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
@endsection
