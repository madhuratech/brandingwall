@extends('user.layouts.layout', ['visible' => true])
@section('content')
    <div class="page-content">
        <div class="container">
            @include('user.dashboard.includes.nav-header', ['user' => auth()->guard('web')->user()])
            <div class="row">
                @foreach ($packages as $item)                                    
                <div class="col-lg-4">
                    <div class="widget widget-banner product-box">
                        <h3 class="item-title">{{$item->package_name}}</h3>
                        <div class="item-subtitle">{{$item->validity_days}} Days & {{$item->post_count}} Post</div>
                        <a href="{{ route(USER_ROUTE_NAME_PREFIX.'.dashboard.package.subscribe',$item->package_id) }}" class="item-btn">
                            <span class="btn-text">Subscribe Now</span>
                            <span class="btn-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="21px" height="10px">
                                    <path fill-rule="evenodd" d="M16.671,9.998 L12.997,9.998 L16.462,6.000 L5.000,6.000 L5.000,4.000 L16.462,4.000 L12.997,0.002 L16.671,0.002 L21.003,5.000 L16.671,9.998 ZM17.000,5.379 L17.328,5.000 L17.000,4.621 L17.000,5.379 ZM-0.000,4.000 L3.000,4.000 L3.000,6.000 L-0.000,6.000 L-0.000,4.000 Z"></path>
                                </svg>
                            </span>
                        </a>
                        <div class="product-content">
                            <p class="product-price">{{moneyFormat($item->amount)}}</p>                            
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
   
@endsection
