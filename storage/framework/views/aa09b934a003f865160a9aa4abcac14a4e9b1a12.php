
<?php $__env->startSection('content'); ?>
    <!--=====================================-->
    <!--=          Header Menu Start       	=-->
    <!--=====================================-->
    <div class="login-page-wrap">
        <div class="content-wrap">
            <div class="login-content">
                <div class="item-logo">
                    <a href="<?php echo e(route('user.home')); ?>"><img src="<?php echo e(asset('assets/user/media/logo.jpg')); ?>" alt="logo"></a>
                </div>
                <div class="login-form-wrap">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" href="javascript:"><i class="icofont-users-alt-4"></i> Sign In </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route(USER_ROUTE_NAME_PREFIX . '.register')); ?>" role="tab"
                                aria-selected="false"><i class="icofont-download"></i> Registration</a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane login-tab fade show active" id="login-tab" role="tabpanel">
                            <h3 class="item-title">Sign Into <span>Your Account</span></h3>
                            <?php if(session('status')): ?>
                                <div class="alert alert-success" role="alert">
                                    <?php echo e(session('status')); ?>

                                </div>
                            <?php endif; ?>
                            <?php echo e(Form::open(['route' => USER_ROUTE_NAME_PREFIX . '.login', 'method' => 'post', 'id' => 'login-form'])); ?>

                            <div class="form-group">
                                <?php echo e(Form::email('email', null, ['class' => 'form-control', 'placeholder' => 'Your E-mail'])); ?>

                            </div>
                            <div class="form-group">
                                <?php echo e(Form::password('password', ['class' => 'form-control', 'placeholder' => 'Password'])); ?>

                            </div>
                            <div class="form-group reset-password">
                                <a href="<?php echo e(route(USER_ROUTE_NAME_PREFIX.'.password.request')); ?>">Forget Password?</a>
                            </div>
                            <div class="form-group mb-4">
                                <div class="form-check">
                                    <input type="checkbox" name="remember" class="form-check-input" id="validationFormCheck2">
                                    <label class="form-check-label" for="validationFormCheck2">Keep me as signed
                                        in</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <input type="submit" name="login-btn" class="submit-btn" value="Login">
                            </div>
                            <?php echo e(Form::close()); ?>

                        </div>
                    </div>
                </div>
            </div>
            <div class="map-line">
                <img src="<?php echo e(asset('assets/user/media/banner/map_line.png')); ?>" alt="map">
                <ul class="map-marker">
                    <li><img src="<?php echo e(asset('assets/user/media/banner/marker_1.png')); ?>" alt="marker"></li>
                    <li><img src="<?php echo e(asset('assets/user/media/banner/marker_2.png')); ?>" alt="marker"></li>
                    <li><img src="<?php echo e(asset('assets/user/media/banner/marker_3.png')); ?>" alt="marker"></li>
                    <li><img src="<?php echo e(asset('assets/user/media/banner/marker_4.png')); ?>" alt="marker"></li>
                </ul>
            </div>
        </div>
    </div>
    <?php $__env->startPush('script'); ?>
        <?php echo JsValidator::formRequest('App\Http\Requests\User\LoginRequest', '#login-form'); ?>

    <?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('user.layouts.layout', ['visible' => false], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Hp\Desktop\Brandingwall\well-known (1)\resources\views/user/auth/login.blade.php ENDPATH**/ ?>