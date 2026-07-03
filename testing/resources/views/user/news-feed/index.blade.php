@extends('user.layouts.layout', ['visible' => true])
@section('content')

@if(!auth()->guard('web')->check())
<!--=====================================-->
<!--=          Banner Start       		=-->
<!--=====================================-->
<section class="hero-section">
    <div class=" ">
        <div class="hero-content">
            <form action="#" method="GET" class="hero-search-form">
                <div class="hero-form-group">
                    <label for="brand-search" class="hero-label">Search by Brand</label>
                    <input type="text" id="brand-search" name="brand" class="hero-input" placeholder="Enter brand name" class="text-dark">
                </div>
                <div class="hero-form-group">
                    <label for="location-search" class="hero-label">Search by Location</label>
                    <input type="text" id="location-search" name="location" class="hero-input" placeholder="Enter location">
                </div>
                <button type="submit" class="hero-btn">
                    <i class="fas fa-search"></i>
                </button>
            </form>
        </div>
    </div>
</section>
@endif
<!--=====================================-->
<!--=         About Us Start       		=-->
<!--=====================================-->
<!-- Page Content -->
<div class="page-content {{ (!auth()->guard('web')->check()) ? 'p-0' : '' }}">
    <!--=====================================-->
    <!--=        Newsfeed  Area Start       =-->
    <!--=====================================-->
    <div class="container-fluid newsfeed_container">
        
        @include('user.news-feed.search')
        <div class="row" id="article-result">
                @include('user.news-feed.result')
        </div>
            <!-- Banner Area Start -->
            <div class="newsfeed-banner">
            <div class="media">
                <div class="item-icon">
                    <i class="icofont-megaphone-alt"></i>
                </div>
                <div class="media-body">
                    <h3 class="item-title">Members Newsfeed</h3>
                    <p>Check what your friends have been up to!</p>
                </div>
            </div>
            <ul class="animation-img">
                <li data-sal="slide-down" data-sal-duration="800" data-sal-delay="400"><img
                        src="{{ asset('assets/user/media/banner/shape_7.png') }}" alt="shape"></li>
                <li data-sal="slide-up" data-sal-duration="500"><img src="{{ asset('assets/user/media/banner/people_2.png') }}" alt="shape">
                </li>
            </ul>
        </div>
    </div>

    @push('script')
        <script>
            $(document).ready(function() {
                if(!$('body').hasClass('bg-link-water')) {
                    $('body').addClass('bg-link-water')
                }
            })
        </script>
        <script>
    // Add focus effect for inputs
    document.querySelectorAll('.hero-input').forEach(input => {
        input.addEventListener('focus', () => {
            input.style.backgroundColor = 'rgba(255, 255, 255, 0.4)';
            input.style.borderColor = '#fff';
        });

        input.addEventListener('blur', () => {
            input.style.backgroundColor = 'rgba(255, 255, 255, 0.2)';
            input.style.borderColor = 'rgba(255, 255, 255, 0.8)';
        });
    });
</script>
    @endpush
@endsection
