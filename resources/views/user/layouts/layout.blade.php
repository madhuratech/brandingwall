<!DOCTYPE html>
<html class="no-js" lang="">

<head>
    <!-- Meta Data -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>BrandingWall | Social Community</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/user/media/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('assets/user/dependencies/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/user/dependencies/icofont/icofont.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/user/dependencies/slick-carousel/css/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/user/dependencies/slick-carousel/css/slick-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/user/dependencies/magnific-popup/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/user/dependencies/sal.js/sal.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/user/dependencies/select2/css/select2.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/user/dependencies/toastr/toastr.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/common/flatpickr/flatpickr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/user/dependencies/dropify/css/dropify.min.css') }}"
        type="text/css" />
    <link rel="stylesheet" href="{{ asset('assets/user/dependencies/bootstrap-tagsinput/bootstrap-tagsinput.css') }}"
        type="text/css" />
    <link rel="stylesheet"
        href="{{ asset('assets/user/dependencies/mcustomscrollbar/jquery.mCustomScrollbar.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/vendor/fontawesome-free/css/all.min.css') }}">
    <!-- Site Stylesheet -->
    <link rel="stylesheet" href="{{ asset('assets/user/assets/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/user/assets/css/custom.css') }}">

    <!-- Google Web Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,300;0,400;0,600;0,700;0,800;0,900;1,400&display=swap"
        rel="stylesheet">
        
<style>
.hero-input {
    padding: 10px;
    font-size: 14px;
    border: 1px solid rgba(255, 255, 255, 0.8);
    border-radius: 5px;
    background-color: #fff; /* White background */
    color: #000; /* Black text color */
    width: 250px;
}

.hero-input::placeholder {
    color: #000 !important; /* Black placeholder text */
}


.hero-input::placeholder {
    color: #000 !important;
}
    </style>
</head>

<body class="sticky-header {{ auth()->guard('web')->check() ? 'bg-link-water': '' }}">
    <!--[if lte IE 9]>
    <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="https://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
  <![endif]-->
    <a href="#wrapper" data-type="section-switch" class="scrollup">
        <i class="icofont-bubble-up"></i>
    </a>
    <!-- Preloader Start Here -->
    <div id="preloader"></div>
    <!-- Preloader End Here -->

    <div id="wrapper" class="wrapper overflow-hidden {{ auth()->guard('web')->check()? 'auth-layout': '' }}">

        @includeWhen($visible &&
                !auth()->guard('web')->check(),
            'user.layouts.header')

        @includeWhen(auth()->guard('web')->check() && $visible,
            'user.layouts.auth-header')

        @yield('content')

        @includeWhen($visible, 'user.layouts.footer')

        @include('user.layouts.header-search')

        <div class="modal fade" id="zoneModalToggle" aria-hidden="true" aria-labelledby="zoneModalToggleLabel"
            tabindex="-1">
            <div class="modal-dialog modal-md modal-dialog-centered">
                <div class="modal-content">
                    {{ Form::open(['route' => 'user.zone-change', 'method' => 'POST', 'id' => 'user-zone-form']) }}
                    <div class="modal-header">
                        <h5 class="modal-title" id="zoneModalToggleLabel">Choose your location</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        @if ($currentLocation)
                            <p class="text-left"><span class="font-weight-bold">Current :
                                </span>{{ $currentLocation->zone_name }} - {{ $currentLocation->city->city_name }}</p>
                        @endif
                        <div class="form-row">
                            <select class="form-control basicAutoSelect" name="zone_id" placeholder="Type to search..."
                                autocomplete="Off"></select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="form-group">
                            <button class="submit-btn" type="submit">Update Location</button>
                        </div>
                    </div>
                    {{ Form::close() }}
                </div>
            </div>
        </div>

    </div>

    <!-- Jquery Js -->
    <script src="{{ asset('assets/user/dependencies/jquery/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/user/dependencies/popper.js/js/popper.min.js') }}"></script>
    <script src="{{ asset('assets/user/dependencies/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/user/dependencies/imagesloaded/js/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/user/dependencies/isotope-layout/js/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/user/dependencies/slick-carousel/js/slick.min.js') }}"></script>
    <script src="{{ asset('assets/user/dependencies/sal.js/sal.js') }}"></script>
    <script src="{{ asset('assets/user/dependencies/magnific-popup/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('assets/user/dependencies/bootstrap-validator/js/validator.min.js') }}"></script>
    <script src="{{ asset('assets/user/dependencies/select2/js/select2.min.js') }}"></script>
    <script src="{{ asset('assets/user/dependencies/toastr/toastr.min.js') }}"></script>
    <script src="{{ asset('assets/common/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('assets/user/dependencies/dropify/js/dropify.min.js') }}"></script>
    <script src="{{ asset('assets/user/dependencies/bootstrap-tagsinput/bootstrap-tagsinput.min.js') }}"></script>
   
    <script src="https://cdn.jsdelivr.net/gh/xcash/bootstrap-autocomplete@master/dist/latest/bootstrap-autocomplete.min.js">
    </script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBtmXSwv4YmAKtcZyyad9W7D4AC08z0Rb4"></script>

    <!-- Site Scripts -->
    <script src="{{ asset('assets/user/assets/js/app.js') }}"></script>

    

    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $('.dropify').dropify();

            @if (session('success'))
                toastr["success"]({!! json_encode(session('success')) !!}, "You are done!")
            @endif
            @if (session('error'))
                toastr["error"]({!! json_encode(session('error')) !!}, "Something went wrong!")
            @endif
            @if (session('info'))
                toastr["info"]({!! json_encode(session('info')) !!}, "Something went wrong!")
            @endif

            @if (!session('zone_id') && !(auth()->guard('web')->check() && in_array((int)auth()->guard('web')->user()->account_type, [2, 3])) && !request()->is('dashboard*') && !request()->is('admin*'))
                $('#zoneModalToggle').modal('show');
            @endif

            $('.basicAutoSelect').autoComplete({
                minLength: 3,
                autoSelect: true,
                resolverSettings: {
                    url: "{{ route('user.zone-search') }}"
                }
            });

            $('.keywordAutoSelect').autoComplete({
                minLength: 2,
                autoSelect: true,
                resolverSettings: {
                    url: "{{ route('user.news-feed.keyword') }}"
                }
            });

            // $('#search-keyword').click(function() {
            //     searchArticle();
            // });
            // $('#article_type_search').change(function() {
            //     searchArticle();
            // })            

            // function searchArticle() {
            //     $.ajax({
            //         url: '{{ route('user.news-feed') }}',
            //         type: 'GET',
            //         data: {
            //             keyword: $('#keyword_search').val(),
            //             article_type: $('#article_type_search').val()
            //         },
            //         success: function(data) {
            //             $('#article-result').html(data.html);
            //         }
            //     });
            // }
        });
    </script>
    @stack('script')
</body>

</html>
