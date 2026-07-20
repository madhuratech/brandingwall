@extends('user.layouts.layout', ['visible' => true])
@section('content')
<style>
    body{
        background-color:#eff4fb;
    }
    .form-group img {
        padding-top: 10px;
    height: 510px;
    /* margin-left: 60px; */
    width: 100%;
    padding-left: 55px;
}
.modal-title{
    padding-left:25px !important;
}
.modal-body-height {
    height: 600px;
    padding:30px 45px;
}
.model-footer{
    margin-top: 5px !important;
    margin-right:25px !important;
}
.model-footer button{
    padding:10px 25px !important;
}
.upi_id{
    padding-left:0px;
    display:none;
}
.upi_btn{
    /* margin-top:10px !important; */
    margin-left: 20px !important;
    display:none;
}
.upi_submit_btn{
    margin-right: 25px;
    padding:10px 25px ;
    
}
/* #copyText2{
    margin-top:-24px !important;
} */
.modal_height{
    margin-left: -240px !important;
    width: 200% !important;
}
.delivery_yes{
    height: auto !important; margin-right: 6px !important;
    margin-left:25px !important;
    margin-top:-10px !important;
}
.gpay{
    margin-top: 10px;
}
#additional_quantity{
    width: 176px;
    margin-left: 273px;
    margin-top: -60px;
    padding: 15px;
    }
.final_amount{
  margin-left:500px !important;
}
.home_delivery_mobile{
    display:none;
}
.gpay_mobile{
    display:none;
}

@media only screen and (max-width: 479px) {
    .scrollup{
        z-index: 0;
    }
    .upi_submit_btn{
    margin-right: 15px !important;
    padding:7px 20px !important;
    z-index: 9999 !important;
}
    .upi_id{
        display: block !important;
        font-size: 11px !important;
        margin-top: 10px;
    }
    .upi_btn{
        display:block !important;
        font-size: 0.6rem;
        padding: 0.02rem 0.9rem !important;
    }
    
    .gpay_desktop{
        display:none !important;
    }
    .gpay_mobile{
        display:block;
    }
    .home_delivery_mobile{
        display:block !important;
        margin-bottom:15px !important;
    }
    .home_delivery_desktop{
        display:none !important;
    }
    #additional_quantity{
    width: 260px !important;
    margin-left: 25px !important;
    margin-top: 0px !important;
    padding: 20px !important;
}
    .final_amount{
        display:none !important;
    }
    .modal_height{
        margin-left: 5px !important;
        width: 97% !important;
        z-index: 9999999999999 !important;
    }.final_amount {
    margin-left: 47px !important;
    }
    .modal-footer{
        margin-top: 0px !important;
    }
    .form-group img{
    margin-top: -40px !important;
    height: 360px !important;
    width: 100%;
    padding-left: 0px !important;
    }
    .modal-body-height {
        height: auto !important;
    padding:10px 25px !important;
}
.form-group input {
    height: 10px !important;
}
    .modal .fade .show{
padding-right: 0px !important;
    }
    .modal-footer{
        padding:10px !important;
    }
    }
</style>
<section class="breadcrumbs-banner">
    <div class="container">
        <div class="breadcrumbs-area">
            <h1>Emart Flash Sales</h1>
            <ul>
                <li>
                    <a href="{{ route('user.home') }}">Home</a>
                </li>
                <li>Emart Flash Sale</li>
            </ul>
        </div>
    </div>
    <div class="breadcrumb-animate-img" data-sal="slide-up" data-sal-duration="1000">
        <img src="{{ asset('assets/user/media/figure/breadcrumb_img.png') }}" alt="img">
    </div>
</section>
    @include('user.flash-sale.search')
@if($flashSales->total() === 0)
<div class="block-box load-more-btn">
    <a href="javascript:" class="item-btn"><i class="icofont-refresh"></i>No Sales Found.</a>
</div>
@else

    
<div class="page-content">
    <div class="container">
        <div class="">
            <div id="article-result">
                <section class="contact-page row">
                   
                @foreach ($flashSales as $key => $value)
                
                <div class=" col-12 col-md-4 col-lg-4">
                    <div class="block-box post-view">
                        <div class="post-header">
                            <div class="media">
                                <div class="user-img">
                                    <img src="{{ \App\Services\ImageUploadService::resolveUrl($value->company->comapny_logo) }}" style="width: 44px"
                                        alt="{{ $value->company->company_name }}">
                                </div>
                               
                                <div class="media-body">
                                    <div class="user-title">
                                        <a href="{{ route('user.brand-profile', ['company_id' => $value->company->user_id]) }}">{{ $value->company->company_name }}</a>
                                    </div>
                                    <ul class="entry-meta">
                                        <li class="meta-privacy"><i class="icofont-world"></i>Public</li>
                                        <li class="meta-time"><i class="icofont-calendar"></i>
                                            {{ $value->created_date }}</li>
                                    </ul>
                                </div>
                            </div>
                         
                        </div>
                        
                        <div class="post-body">
                           <p>{{ $value->description }}</p>                            
                           
                            <p>Pickup Location: {{ $value->pickup_location }}</p>
                            
                            <p style="margin:0px">Instructions : {{ $value->instruction_for_use }}</p>
                           
                        </div>
                        @php
                        $bookedSale = \App\Http\Controllers\UserEVoucherController::checkBooked($value->id);
                    @endphp
                    @if($bookedSale == 0)
                        <button class="btn btn-primary w-100 book_now grab_btn{{ $value->id }}" data-id="{{ $value->id }}"   style="background:#615dfa">Book Offer Now</button><br><br>
                    @else 
                    <p class="btn btn-primary w-100 " style="background:#2aef0c">Already Booked</p><br><br>
                        @endif
                   </div>
                </div>
                    
                @endforeach
               
                
             </section>
                @if ($flashSales->nextPageUrl())
                <div class="block-box load-more-btn">
                    <a href="{{ $flashSales->nextPageUrl() }}" class="item-btn"><i
                            class="icofont-refresh"></i>Load more</a>
                </div>
                @endif
                @if ($flashSales->total() === 0)
                    <div class="block-box load-more-btn">
                        <a href="javascript:" class="item-btn"><i class="icofont-refresh"></i>No Evougher found.</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
   
</div>

<!-- Modal -->
<!-- The Modal -->
<input type="hidden" name="_token" id="token" value="{{ csrf_token() }}">
<script src="https://code.jquery.com/jquery-3.7.1.min.js" ></script>
<script>

    $(document).on('click','.book_now',function(){ 
        var id  = $(this).data('id');
            $.ajax({                        
            type: 'post',
            url: "{{ route(USER_ROUTE_NAME_PREFIX . '.dashboard.existingUserBooking') }}",
            data: {
                evoucher_id: id,
                "_token": $('#token').val()
            },
            success: function(result) {                            
                if (result == 1) {
                    toastr.success('Booked Successfully Please Check Email/Sms !!');
                    window.reload();
                    return false;
                }  
                else if (result == 3) {
                    toastr.error('Evoudher Not Found');
                    return false;
                } 
                else {
                    toastr.error('Sorry! You already  booked this offer');
                    return false;
                }
            },
            error: function(xhr, ajaxOptions, thrownError) {
                alert('Oops! Something went wrong. Please try again.');
                return false;
            }
        });
    })
    
    
</script>
@endif

<!--=====================================-->
<!--=          NewsLetter Start       		=-->
<!--=====================================-->
<section class="banner-newsletter">
    <ul class="section-cloud">
        <li><img src="{{ asset('assets/user/media/figure/cloud_1.png') }}" alt="shape"></li>
        <li><img src="{{ asset('assets/user/media/figure/cloud_2.png') }}" alt="shape"></li>
        <li><img src="{{ asset('assets/user/media/figure/cloud_2.png') }}" alt="shape"></li>
        <li><img src="{{ asset('assets/user/media/figure/cloud_1.png') }}" alt="shape"></li>
    </ul>
    <div class="container">
        <ul class="section-shape">
            <li><img src="{{ asset('assets/user/media/figure/shape_1.png') }}" alt="shape"></li>
            <li><img src="{{ asset('assets/user/media/figure/shape_2.png') }}" alt="shape"></li>
            <li><img src="{{ asset('assets/user/media/figure/shape_3.png') }}" alt="shape"></li>
            <li><img src="{{ asset('assets/user/media/figure/shape_4.png') }}" alt="shape"></li>
            <li><img src="{{ asset('assets/user/media/figure/shape_5.png') }}" alt="shape"></li>
        </ul>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="newsletter-box">
                    <h2 class="item-title">Subscribe <span class="font-weight-bold">BrandingWall</span> Newsletter</h2>
                    <p>Subscribe to be the first one to know about updates, new features and much more! Enter your email
                    </p>
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Enter your e-mail">
                        <div class="input-group-append">
                            <button class="button-slide" type="button">
                                <span class="btn-text">Subscribe Now</span>
                                <span class="btn-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                        width="21px" height="10px">
                                        <path fill-rule="evenodd" fill="#ffffff"
                                            d="M16.671,9.998 L12.997,9.998 L16.462,6.000 L5.000,6.000 L5.000,4.000 L16.462,4.000 L12.997,0.002 L16.671,0.002 L21.003,5.000 L16.671,9.998 ZM17.000,5.379 L17.328,5.000 L17.000,4.621 L17.000,5.379 ZM-0.000,4.000 L3.000,4.000 L3.000,6.000 L-0.000,6.000 L-0.000,4.000 Z" />
                                    </svg>
                                </span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection