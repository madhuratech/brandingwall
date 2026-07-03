@extends('user.layouts.layout', ['visible' => true])
@section('content')
    <!-- Page Content -->
    <div class="page-content">

        <!--=====================================-->
        <!--=        Newsfeed  Area Start       =-->
        <!--=====================================-->
        <div class="container">
            @include('user.dashboard.includes.nav-header', ['user' => auth()->guard('web')->user()])
            <div class="row">
                <div class="col-lg-8">
                    <div class="block-box user-timeline-header">
                        <div class="header-dropdown">
                            <div class="dropdown">
                                <button class="dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">
                                    Filter By
                                </button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item"
                                        href="{{ route('user.dashboard.flash-sale.index', ['status' => ITEM_STATUS_ACTIVE]) }}">Active</a>
                                    <a class="dropdown-item"
                                        href="{{ route('user.dashboard.flash-sale.index', ['status' => ITEM_STATUS_INACTIVE]) }}">Inactive</a>
                                    {{-- <a class="dropdown-item"
                                        href="{{ route('user.dashboard.article.index', ['is_live' => 1]) }}">Live Posts</a>
                                    <a class="dropdown-item"
                                        href="{{ route('user.dashboard.article.index', ['is_live' => 0]) }}">Inanimate
                                        Posts</a> --}}
                                </div>
                            </div>
                        </div>
                        {{-- <div class="header-dropdown">
                            <div class="dropdown">
                                <button class="dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">
                                    Everything
                                </button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item"
                                        href="{{ route('user.dashboard.flash-sale.index') }}">Everything</a>
                                    @foreach (articleTypes() as $key => $value)
                                        <a class="dropdown-item"
                                            href="{{ route('user.dashboard.flash-sale.index', ['article_type' => $key]) }}">{{ $value }}</a>
                                    @endforeach
                                </div>
                            </div>
                        </div> --}}
                        <ul class="menu-list d-md-block">
                            <li><a href="{{ route('user.dashboard.flash-sale.create') }}">Create New</a></li>
                        </ul>
                    </div>
                    <div class="row">
                        @foreach ($flashSales as $key => $value)
                        <div class=" col-12 col-md-6">
                            <div class="block-box post-view">
                                <div class="post-header">
                                    <div class="media">
                                        <div class="user-img">
                                            @if(!empty($value->company->comapny_logo))
                                            <img src="{{ url('storage/' . $value->company->comapny_logo) }}" style="width: 44px"
                                                alt="{{ $value->company->company_name }}">
                                             @endif   
                                        </div>
                                        <div class="media-body">
                                            <div class="user-title">
                                                <a href="{{ route('user.brand-profile', ['company_id' => $value->company->id]) }}">{{ $value->company->company_name }}</a>
                                                @if ((int) $value->status === ITEM_STATUS_ACTIVE)
                                                    <i class="icofont-check"></i> Active
                                                @endif
                                                @if ((int) $value->status === ITEM_STATUS_INACTIVE)
                                                    <i class="icofont-close red"></i> Inactive
                                                @endif
                                                @if ((int) $value->is_live === 1)
                                                    <i class="icofont-star"></i> In Live
                                                @endif
                                                @if ((int) $value->is_live === 0)
                                                    <i class="icofont-star red"></i> Not In Live
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="dropdown">
                                        <button class="dropdown-toggle" type="button" data-toggle="dropdown"
                                            aria-expanded="false">
                                            ...
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <a class="dropdown-item"
                                                href="{{ route('user.dashboard.flash-sale.live_mode', ['flash_sale_id' => $value->flash_sale_id,'is_live' => (int) $value->is_live === 1 ? 0 : 1,
           'status' => (int) $value->is_live === 1 ? 0 : 1]) }}">{{ (int) $value->is_live === 1 ? 'Remove from Live' : 'Move to Live' }}</a>
                                            <a class="dropdown-item"
                                                href="{{URL::to('/view_sale/'.$value->id)}}">Show</a>
                                            <a class="dropdown-item"
                                                href="{{ route('user.dashboard.flash-sale.edit', $value->flash_sale_id) }}">Edit</a>
                                            <a class="dropdown-item" href="javascript:"
                                                onclick="event.preventDefault(); document.getElementById('delete-form-{{ $value->flash_sale_id }}').submit();">Delete</a>
                                            <form id="delete-form-{{ $value->flash_sale_id }}"
                                                action="{{ route('user.dashboard.flash-sale.destroy', $value->flash_sale_id) }}"
                                                method="POST" style="display: none;">
                                                @method('DELETE')
                                                @csrf
                                            </form>
                                            <a class="dropdown-item"
                                                href="{{ URL::to('dashboard/flash-sale/clone_flashsale', $value->id) }}">Clone</a>
                                            <a class="dropdown-item"
                                                href="{{ URL::to('dashboard/flash-sale/view_bookings', $value->id) }}">Bookings</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="post-body">
                                <a href="{{URL::to('/view_sale/'.$value->id)}}"><h6>{{ $value->title }}</h6></a>
                                <p style="color:red;font-weight:600;font-size:15px" id="count_{{ $value->id }}"></p>
                                @php
                                    $bookedSale = \App\Http\Controllers\FlashSaleController::get_booked($value->id);
                                @endphp
    
                                <p style="background:#e1e1e1;color:red;text-align:center;font-weight:bold">{{ $value->usage_limit - $bookedSale }} Slots Only Available</p>
                                <p>{{ $value->content }}</p>
                                
                               
                                @if ($value->media->count() === 1)
                                    <div class="post-img">
                                        @foreach ($value->media as $key => $media)
                                            <img src="{{ url('storage/' . $media->media_path) }}"
                                                alt="{{ $value->article_title }}" style="width:100%;object-fit:contain">
                                        @endforeach
                                    </div>
                                @elseif($value->media->count() > 1)
                                    <ul class="post-img-list">
                                        @foreach ($value->media as $key => $media)
                                            <li>
                                                <a href="{{ url('storage/' . $media->media_path) }}" target="_blank">
                                                    @if ((int) $media->media_type === 1)
                                                        <img src="{{ url('storage/' . $media->media_path) }}"
                                                            alt="{{ $value->article_title }}" style="width:100%;object-fit:contain">
                                                    @endif
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                                
                                @if ($value->navigation_link)
                                    <br>
                                    <a href="{{ $value->navigation_link }}" target="_blank">Click here to check it..</a>
                                @endif
                                
                                
                                
                                <p style="margin:0px">Actual Price : {{ $value->amount }}</p>
                                
                                @if($value->sale_amount != null)
                                    <h5>Grab For : {{$value->sale_amount}} </h5>
                                @else
                                    <h5>Flat {{$value->discount}}% OFF </h5>
                                @endif
                                
                                @php 
                                    $bal = $value->usage_limit - $bookedSale ;
                                @endphp
                                
                               <br>
                                
                            </div>
                                
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @if ($flashSales->nextPageUrl())
                        <div class="block-box load-more-btn">
                            <a href="{{ $flashSales->nextPageUrl() }}" class="item-btn"><i
                                    class="icofont-refresh"></i>Load more</a>
                        </div>
                    @endif
                    @if ($flashSales->total() === 0)
                        <div class="block-box load-more-btn">
                            <a href="javascript:" class="item-btn"><i class="icofont-refresh"></i>No flash sales found.</a>
                        </div>
                    @endif
                </div>
                <div class="col-lg-4 widget-block widget-break-lg">
                    @include('user.dashboard.profile.widget', ['user' => auth()->guard('web')->user()])
                    {{-- <div class="widget widget-gallery">
                        <div class="widget-heading">
                            <h3 class="widget-title">Photo Gallery</h3>
                            <div class="dropdown">
                                <button class="dropdown-toggle" type="button" data-toggle="dropdown"
                                    aria-expanded="false">
                                    ...
                                </button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="#">Close</a>
                                    <a class="dropdown-item" href="#">Edit</a>
                                    <a class="dropdown-item" href="#">Delete</a>
                                </div>
                            </div>
                        </div>
                        <ul class="photo-list">
                            <li><a href="#"><img src="{{ asset('assets/user/media/figure/widget_gallery1.jpg') }}"
                                        alt="Gallery"></a></li>
                            <li><a href="#"><img src="{{ asset('assets/user/media/figure/widget_gallery2.jpg') }}"
                                        alt="Gallery"></a></li>
                            <li><a href="#"><img src="{{ asset('assets/user/media/figure/widget_gallery3.jpg') }}"
                                        alt="Gallery"></a></li>
                            <li><a href="#"><img src="{{ asset('assets/user/media/figure/widget_gallery4.jpg') }}"
                                        alt="Gallery"></a></li>
                            <li><a href="#"><img src="{{ asset('assets/user/media/figure/widget_gallery5.jpg') }}"
                                        alt="Gallery"></a></li>
                            <li><a href="#"><img src="{{ asset('assets/user/media/figure/widget_gallery6.jpg') }}"
                                        alt="Gallery"></a></li>
                            <li><a href="#"><img src="{{ asset('assets/user/media/figure/widget_gallery2.jpg') }}"
                                        alt="Gallery"></a></li>
                            <li><a href="#"><img src="{{ asset('assets/user/media/figure/widget_gallery4.jpg') }}"
                                        alt="Gallery"></a></li>
                            <li><a href="#" data-photo="20+"><img
                                        src="{{ asset('assets/user/media/figure/widget_gallery1.jpg') }}"
                                        alt="Gallery"></a></li>
                        </ul>
                    </div> --}}
                    <div class="widget widget-banner">
                        <h3 class="item-title">Most Popular</h3>
                        <div class="item-subtitle">Circle Application</div>
                        <a href="#" class="item-btn">
                            <span class="btn-text">Register Now</span>
                            <span class="btn-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                    width="21px" height="10px">
                                    <path fill-rule="evenodd"
                                        d="M16.671,9.998 L12.997,9.998 L16.462,6.000 L5.000,6.000 L5.000,4.000 L16.462,4.000 L12.997,0.002 L16.671,0.002 L21.003,5.000 L16.671,9.998 ZM17.000,5.379 L17.328,5.000 L17.000,4.621 L17.000,5.379 ZM-0.000,4.000 L3.000,4.000 L3.000,6.000 L-0.000,6.000 L-0.000,4.000 Z" />
                                </svg>
                            </span>
                        </a>
                        <div class="item-img">
                            <img src="{{ asset('assets/user/media/figure/widget_banner_1.png') }}" alt="banner">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
