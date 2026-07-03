@extends('user.layouts.layout', ['visible' => true])
@section('content')
<!--=====================================-->
<!--=          Banner Start       		=-->
<!--=====================================-->
<section class="breadcrumbs-banner">
    <div class="container">
        <div class="breadcrumbs-area">
            <h1>Shipping Policy</h1>
            <ul>
                <li>
                    <a href="{{ route('user.home') }}">Home</a>
                </li>
                <li>Shipping Policy</li>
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
                    <div class="item-subtitle">Shipping Policy</div>
                    
                    <p>1. Shipping and Delivery charges and terms are according to those mentioned in specific Offers, or by Brands/Outlets and general terms and conditions stated by EMART EVENTURES, 
                        and may be subject to change as required by business situations from time to time and duly intimated and/or updated to the client 
                        or in the website.</p>
                    
                </div>
            </div>
           
        </div>
    </div>
</section>

@endsection
