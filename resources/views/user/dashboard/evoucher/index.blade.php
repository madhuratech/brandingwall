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
                <div class="col-lg-12">
                    <div class="block-box user-timeline-header">
                        {{-- <div class="header-dropdown">
                            <div class="dropdown">
                                <button class="dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">
                                    Filter By
                                </button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item"
                                        href="{{ route('user.dashboard.evoucher', ['status' => ITEM_STATUS_ACTIVE]) }}">Active</a>
                                    <a class="dropdown-item"
                                        href="{{ route('user.dashboard.evoucher', ['status' => ITEM_STATUS_INACTIVE]) }}">Inactive</a>
                                   
                                </div>
                            </div> 
                        </div> --}}
                       
                        <ul class="menu-list d-md-block">
                            <li><a href="{{ route('user.dashboard.evoucher.create') }}">Create New</a></li>
                        </ul>
                    </div>
                    <br>
                    <div class="row">
                        @foreach ($flashSales as $key => $value)
                      
                        <div class=" col-12 col-md-6">
                            <div class="block-box post-view" style="margin:10px;">
                                <div class="post-header">
                                    <div class="media">
                                        <div class="user-img">
                                            @if(!empty($value->company->comapny_logo))
                                            <img src="{{ \App\Services\ImageUploadService::resolveUrl($value->company->comapny_logo) }}" style="width: 44px"
                                                alt="{{ $value->company->company_name }}">
                                             @endif   
                                        </div>
                                        <div class="media-body">
                                            <div class="user-title">
                                                <a href="{{ route('user.brand-profile', ['company_id' => $value->company->id]) }}">{{ $value->company->company_name }}</a>
                                                {{-- @if ((int) $value->status === ITEM_STATUS_ACTIVE)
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
                                                @endif --}}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="dropdown">
                                        <button class="dropdown-toggle" type="button" data-toggle="dropdown"
                                            aria-expanded="false">
                                            ...
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            {{-- <a class="dropdown-item"
                                                href="{{ route('user.dashboard.evoucher.live_mode', ['flash_sale_id' => $value->flash_sale_id,'is_live' => (int) $value->is_live === 1 ? 0 : 1,
                                            'status' => (int) $value->is_live === 1 ? 0 : 1]) }}">{{ (int) $value->is_live === 1 ? 'Remove from Live' : 'Move to Live' }}</a> --}}
                                            <a class="dropdown-item" target="_blank"
                                                href="{{URL::to('/evoucher_registration?evoucher_id='.$value->id)}}">Show URL</a>
                                            <a class="dropdown-item"
                                                href="{{ route('user.dashboard.evoucher.edit', $value->id) }}">Edit</a>
                                           {{--  <a class="dropdown-item" href="javascript:"
                                                onclick="event.preventDefault(); document.getElementById('delete-form-{{ $value->flash_sale_id }}').submit();">Delete</a> --}}
                                            <form id="delete-form-{{ $value->id }}"
                                                action="{{ route('user.dashboard.evoucher.destroy', $value->id) }}"
                                                method="POST" style="display: none;">
                                                @method('DELETE')
                                                @csrf
                                            </form>
                                            {{-- <a class="dropdown-item"
                                                href="{{ URL::to('dashboard/evoucher/clone_flashsale', $value->id) }}">Clone</a> --}}
                                            <a class="dropdown-item"
                                                href="{{ URL::to('dashboard/evoucher/view_bookings', $value->id) }}">Bookings</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="post-body">
                                <a href="{{URL::to('/view_voucher/'.$value->id)}}"><h6>{{ $value->title }}</h6></a>
                                <p style="color:red;font-weight:600;font-size:15px" id="count_{{ $value->id }}"></p>
                                @if(!empty($value->image))
                                    <img src="{{ \App\Services\ImageUploadService::resolveUrl($value->image) }}">
                                @endif   
                                <p>Start Date : {{ $value->start_date }}</p>
                                <p>End Date : {{ $value->end_date }}</p>
                                <p><b>Instruction for use :</b> {{ $value->instruction_for_use }}</p>
                                <p><b>Description : </b>{{ $value->description }}</p>
                                    
                               <br>
                                
                            </div>
                                
                            </div>
                        </div>
                        @endforeach
                        <br>
                    </div>
                    @if ($flashSales->nextPageUrl())
                        <div class="block-box load-more-btn">
                            <a href="{{ $flashSales->nextPageUrl() }}" class="item-btn"><i
                                    class="icofont-refresh"></i>Load more</a>
                        </div>
                    @endif
                    <br>
                    @if ($flashSales->total() === 0)
                        <div class="block-box load-more-btn">
                            <a href="javascript:" class="item-btn"><i class="icofont-refresh"></i>No Voucher found.</a>
                        </div>
                    @endif
                </div>
                
            </div>
        </div>
    </div>
@endsection
