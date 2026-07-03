@extends('user.layouts.layout', ['visible' => true])
@section('content')
<!--=====================================-->
<!--=          Banner Start       		=-->
<!--=====================================-->
<section class="breadcrumbs-banner">
    <div class="container">
        <div class="breadcrumbs-area">
            <h1>Cancellation and Refund policy</h1>
            <ul>
                <li>
                    <a href="{{ route('user.home') }}">Home</a>
                </li>
                <li>Cancellation and Refund policy</li>
            </ul>
        </div>
    </div>
    <div class="breadcrumb-animate-img" data-sal="slide-up" data-sal-duration="1000">
        <img src="{{ asset('assets/user/media/figure/breadcrumb_img.png') }}" alt="img">
    </div>
</section>

<!--=====================================-->
<!--=         About Us Start       		=-->
<!--=====================================-->
<section class="about-us">
    <div class="container">
        <div class="row no-gutters">
            <div class="col-lg-12">
                <div class="about-us-content">
                    <div class="item-subtitle">Cancellation and Refund policy </div>
                    
                    <p>1. •	With regard to Memberships/Subscriptions, there is NO CANCELLATION AND REFUND EITHER FULLY OR PARTIALLY upon enrolment for whatsoever reasons.</p>
                    <p>
                        2. With regard to payments for Flash Sale Offers and eVouchers, individual Offer/ eVoucher or Brand/Outlet Terms and Website’s Overall Terms apply. 
                        In case of No Refund cases, there is NO CANCELLATION AND REFUND EITHER FULLY OR PARTIALLY upon Offers/ eVouchers Booking or other payments. 
                        Unless otherwise mentioned specifically by the individual Brand/Store/Outlet or in any Offers/eVouchers/Orders, 
                        any booking/order/payment once made cannot be cancelled and payment will not be refunded either Fully or Partially.
                    </p>
                    
                </div>
            </div>
           
        </div>
    </div>
</section>

@endsection
