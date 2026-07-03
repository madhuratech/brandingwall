<!--=====================================-->
<!--=          Header Menu Start       	=-->
<!--=====================================-->
<style>
    @media only screen and (max-width: 576px) {
     .desk-logo{
        display: none;
     }
     .newsfeed_container{
        padding-left: 20px;
        padding-right: 20px;
     }
     .hero-content{
        margin-left: 60px;
     }
     .hero-section{
        padding: 33px 0px;
     }
     .newsfeed-search{
        margin-top: 15px;
     }
    }
</style>
<header class="header">
    <div id="rt-sticky-placeholder"></div>
    <div id="header-menu" class="header-menu menu-layout1">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-lg-2">
                    <div class="desk-logo">
                        <a href="{{URL::to('/')}}"><img src="{{ asset('assets/user/media/logo.jpg') }}" alt="Logo"></a>
                    </div>
                </div>
                <div class="">
                    <div class="mobile-nav-item hide-on-desktop-menu">
                        <div class="mobile-toggler">
                            <button type="button" class="mobile-menu-toggle">
                                <i class="icofont-navigation-menu"></i>
                            </button>
                        </div>
                        <div class="mobile-logo">
                            <a href="{{ route('user.home') }}">
                                <img src="{{ asset('assets/user/media/logo.jpg') }}" alt="Logo">
                            </a>
                        </div>
                    </div>
                    <nav id="dropdown" class="template-main-menu">
                        <button type="button" class="mobile-menu-toggle mobile-toggle-close">
                            <i class="icofont-close"></i>
                        </button>
                        <ul class="menu-content">
                            <li class="header-nav-item">
                                <a href="{{ route('user.home') }}" class="menu-link active">Home</a>
                            </li>
                            <li class="header-nav-item">
                                <a href="{{ route('user.contact') }}" class="menu-link">About Us</a>
                            </li>
                            <li class="header-nav-item">
                                <a href="{{URL::to('emart_flash_sale')}}" class="menu-link active">EMART Flash Sale</a>
                            </li>
                            {{-- <li class="header-nav-item">
                                <a href="{{ route('user.contact') }}" class="menu-link">Contact Us</a>
                            </li> --}}
                            <li class="header-nav-item d-block d-md-none d-lg-none d-xl-none">
                                <a href="#header-search" title="Update Location" class="menu-link">Update Location</a>
                            </li>
                            <li class="header-nav-item">
                                <a href="{{ URL::to('scorecard') }}" class="menu-link">Score Card</a>
                            </li>
                            {{-- <li class="header-nav-item">
                               <a href="{{ URL::to('points_table') }}" class="menu-link">Points Table</a>
                            </li> --}}
                         <li class="header-nav-item">
                                <a href="{{ URL::to('ksl_registration') }}" class="menu-link">KSL 20/20</a>
                            </li>
                        </ul>
                    </nav>
                </div>
                <div class="col-xl-4 col-lg-3 col-sm-5 col-4 d-flex justify-content-end">
                    <div class="header-action">
                        <ul>
                            <li class="header-social">
                                <a href="#"><i class="icofont-facebook"></i></a>
                                <a href="#"><i class="icofont-instagram"></i></a>
                                <a href="#"><i class="icofont-youtube"></i></a>
                                <a href="#"><i class="icofont-skype"></i></a>
                            </li>
                            <!-- <li class="header-search-icon">
                                <a href="#header-search" title="Update Location"><i class="icofont-location-arrow"></i></a>
                            </li> -->
                            <li class="login-btn">
                                <a href="{{ route(USER_ROUTE_NAME_PREFIX.'.login-form') }}" class="item-btn"><i class="fas fa-user"></i>Login</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
