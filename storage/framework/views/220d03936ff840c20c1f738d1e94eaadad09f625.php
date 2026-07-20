<!DOCTYPE html>
<html class="no-js" lang="">

<head>
    <!-- Meta Data -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>BrandingWall | Social Community</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo e(asset('assets/user/media/favicon.png')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/user/dependencies/bootstrap/css/bootstrap.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/user/dependencies/icofont/icofont.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/user/dependencies/slick-carousel/css/slick.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/user/dependencies/slick-carousel/css/slick-theme.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/user/dependencies/magnific-popup/css/magnific-popup.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/user/dependencies/sal.js/sal.css')); ?>" type="text/css">
    <link rel="stylesheet" href="<?php echo e(asset('assets/user/dependencies/select2/css/select2.min.css')); ?>" type="text/css">
    <link rel="stylesheet" href="<?php echo e(asset('assets/user/dependencies/toastr/toastr.min.css')); ?>" type="text/css">
    <link rel="stylesheet" href="<?php echo e(asset('assets/common/flatpickr/flatpickr.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/user/dependencies/dropify/css/dropify.min.css')); ?>"
        type="text/css" />
    <link rel="stylesheet" href="<?php echo e(asset('assets/user/dependencies/bootstrap-tagsinput/bootstrap-tagsinput.css')); ?>"
        type="text/css" />
    <link rel="stylesheet"
        href="<?php echo e(asset('assets/user/dependencies/mcustomscrollbar/jquery.mCustomScrollbar.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/admin/vendor/fontawesome-free/css/all.min.css')); ?>">
    <!-- Site Stylesheet -->
    <link rel="stylesheet" href="<?php echo e(asset('assets/user/assets/css/app.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/user/assets/css/custom.css')); ?>">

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

<body class="sticky-header <?php echo e(auth()->guard('web')->check() ? 'bg-link-water': ''); ?>">
    <!--[if lte IE 9]>
    <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="https://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
  <![endif]-->
    <a href="#wrapper" data-type="section-switch" class="scrollup">
        <i class="icofont-bubble-up"></i>
    </a>
    <!-- Preloader Start Here -->
    <div id="preloader"></div>
    <!-- Preloader End Here -->

    <div id="wrapper" class="wrapper overflow-hidden <?php echo e(auth()->guard('web')->check()? 'auth-layout': ''); ?>">

        <?php echo $__env->renderWhen($visible &&
                !auth()->guard('web')->check(),
            'user.layouts.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path'])); ?>

        <?php echo $__env->renderWhen(auth()->guard('web')->check() && $visible,
            'user.layouts.auth-header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path'])); ?>

        <?php echo $__env->yieldContent('content'); ?>

        <?php echo $__env->renderWhen($visible, 'user.layouts.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path'])); ?>

        <?php echo $__env->make('user.layouts.header-search', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <div class="modal fade" id="zoneModalToggle" aria-hidden="true" aria-labelledby="zoneModalToggleLabel"
            tabindex="-1">
            <div class="modal-dialog modal-md modal-dialog-centered">
                <div class="modal-content">
                    <?php echo e(Form::open(['route' => 'user.zone-change', 'method' => 'POST', 'id' => 'user-zone-form'])); ?>

                    <div class="modal-header">
                        <h5 class="modal-title" id="zoneModalToggleLabel">Choose your location</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <?php if($currentLocation): ?>
                            <p class="text-left"><span class="font-weight-bold">Current :
                                </span><?php echo e($currentLocation->zone_name); ?> - <?php echo e($currentLocation->city->city_name); ?></p>
                        <?php endif; ?>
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
                    <?php echo e(Form::close()); ?>

                </div>
            </div>
        </div>

    </div>

    <!-- Jquery Js -->
    <script src="<?php echo e(asset('assets/user/dependencies/jquery/js/jquery.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/user/dependencies/popper.js/js/popper.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/user/dependencies/bootstrap/js/bootstrap.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/user/dependencies/imagesloaded/js/imagesloaded.pkgd.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/user/dependencies/isotope-layout/js/isotope.pkgd.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/user/dependencies/slick-carousel/js/slick.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/user/dependencies/sal.js/sal.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/user/dependencies/magnific-popup/js/jquery.magnific-popup.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/user/dependencies/bootstrap-validator/js/validator.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/user/dependencies/select2/js/select2.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/user/dependencies/toastr/toastr.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/common/flatpickr/flatpickr.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/user/dependencies/dropify/js/dropify.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/user/dependencies/bootstrap-tagsinput/bootstrap-tagsinput.min.js')); ?>"></script>
   
    <script src="https://cdn.jsdelivr.net/gh/xcash/bootstrap-autocomplete@master/dist/latest/bootstrap-autocomplete.min.js">
    </script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBtmXSwv4YmAKtcZyyad9W7D4AC08z0Rb4"></script>

    <!-- Site Scripts -->
    <script src="<?php echo e(asset('assets/user/assets/js/app.js')); ?>"></script>

    

    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $('.dropify').dropify();

            <?php if(session('success')): ?>
                toastr["success"](<?php echo json_encode(session('success')); ?>, "You are done!")
            <?php endif; ?>
            <?php if(session('error')): ?>
                toastr["error"](<?php echo json_encode(session('error')); ?>, "Something went wrong!")
            <?php endif; ?>
            <?php if(session('info')): ?>
                toastr["info"](<?php echo json_encode(session('info')); ?>, "Something went wrong!")
            <?php endif; ?>

            <?php if(!session('zone_id') && !(auth()->guard('web')->check() && in_array((int)auth()->guard('web')->user()->account_type, [2, 3])) && !request()->is('dashboard*') && !request()->is('admin*')): ?>
                $('#zoneModalToggle').modal('show');
            <?php endif; ?>

            $('.basicAutoSelect').autoComplete({
                minLength: 3,
                autoSelect: true,
                resolverSettings: {
                    url: "<?php echo e(route('user.zone-search')); ?>"
                }
            });

            $('.keywordAutoSelect').autoComplete({
                minLength: 2,
                autoSelect: true,
                resolverSettings: {
                    url: "<?php echo e(route('user.news-feed.keyword')); ?>"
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
            //         url: '<?php echo e(route('user.news-feed')); ?>',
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
    <?php echo $__env->yieldPushContent('script'); ?>
</body>

</html>
<?php /**PATH C:\Users\Hp\Desktop\Brandingwall\well-known (1)\resources\views/user/layouts/layout.blade.php ENDPATH**/ ?>