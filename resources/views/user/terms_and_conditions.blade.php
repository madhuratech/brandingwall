@extends('user.layouts.layout', ['visible' => true])
@section('content')
<!--=====================================-->
<!--=          Banner Start       		=-->
<!--=====================================-->
<section class="breadcrumbs-banner">
    <div class="container">
        <div class="breadcrumbs-area">
            <h1>Terms and Conditions</h1>
            <ul>
                <li>
                    <a href="{{ route('user.home') }}">Home</a>
                </li>
                <li>Terms and Conditions</li>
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
                    <div class="item-subtitle">Terms & conditions </div>
                    
                    <p>1. The Listings, Offers and Ads once created in www.brandingwall.com shall not be cancelled and no claims of 
                        refund may be solicited or permitted.</p>
                    <p>
                        2. Every user is bound by the terms and conditions of this website - present or future for participating 
                        in this website whether as an information seeker, advertiser, content publisher or any reason whatsoever.
                    </p>
                    <p>
                        3. Public information available at this website may not be accurate and any user of this website has to verify its veracity 
                        before acting on that information; the website and  owner of this website shall never be responsible for any result borne out of use of any 
                        information from this website.
                    </p>
                </div>
            </div>
           
        </div>
    </div>
</section>

@endsection
