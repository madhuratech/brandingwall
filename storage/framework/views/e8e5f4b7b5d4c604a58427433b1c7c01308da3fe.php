<!-- Top Header -->
 <style>
    @media only screen and (max-width: 479px) {
        .nav-top-menu{
display: none !important;
        }
        /* .header-menu{
            display: flex !important;
            justify-content: space-between !important;
        } */
        .header-logo{
        margin-left:-140px !important;}
        .navbar{
            padding: 8px 5px !important;
        }
        .item-img{
            margin-right: 1px !important;
        padding-top: 5px !important;
        }
    }
 </style>
<header class="fixed-header">
    <div id="rt-sticky-placeholder"></div>
    <div class="header-menu">
        <div class="navbar">
            <div class="nav-item  d-sm-block">
                <div class="header-logo">
                    <a href="<?php echo e(route('user.home')); ?>"><img src="<?php echo e(asset('assets/user/media/logo.jpg')); ?>" alt="BrandingWall"></a>
                </div>
            </div>
            
            <div class="nav-item nav-top-menu d-sm-block">
                <nav id="dropdown" class="template-main-menu">
                    <ul class="menu-content">
                        <li class="header-nav-item">
                            <a href="<?php echo e(route('user.home')); ?>" class="menu-link active">Home</a>
                        </li>
                        <li class="header-nav-item">
                            <a href="<?php echo e(URL::to('emart_flash_sale')); ?>" class="menu-link active">EMART Flash Sale</a>
                        </li>
                        <li class="header-nav-item">
                            <a href="<?php echo e(route('user.community')); ?>" class="menu-link">Community</a>
                        </li>
                        <!--<li class="header-nav-item">-->
                        <!--    <a href="<?php echo e(route('user.contact')); ?>" class="menu-link">All Groups</a>-->
                        <!--</li>-->
                        <li class="header-nav-item">
                            <a href="<?php echo e(route('user.contact')); ?>" class="menu-link">Blogs</a>
                        </li>
                        <li class="header-nav-item">
                            <a href="<?php echo e(route('user.contact')); ?>" class="menu-link">About Us</a>
                        </li>
                        <li class="header-nav-item">
                            <a href="<?php echo e(route('user.contact')); ?>" class="menu-link">Contact Us</a>
                        </li>
                    </ul>
                </nav>
            </div>
            <div class="nav-item header-control">
                <div class="inline-item d-none d-md-block">
                    <?php echo e(Form::open(['route' => 'user.zone-change', 'method' => 'POST', 'id' => 'user-zone-form'])); ?>

                    <div class="input-group">
                        <select class="form-control basicAutoSelect" name="zone_id" placeholder="<?php echo e(($currentLocation) ? $currentLocation->zone_name." - ".$currentLocation->city->city_name : 'Type to search...'); ?>"
                                autocomplete="Off"></select>
                        <div class="input-group-append">
                            <button class="submit-btn" type="submit"><i class="icofont-location-arrow"></i></button>
                        </div>
                    </div>
                    <?php echo e(Form::close()); ?>

                </div>
                
                <div class="inline-item">
                    <div class="dropdown dropdown-admin">
                        <button class="dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">
                            <span class="media">
                                <span class="item-img">
                                    <img src="<?php echo e(auth()->guard('web')->user()->profile_img_url ?: asset('assets/user/media/user-placeholder.png')); ?>" alt="Chat" style="width:45px" onerror="this.src='<?php echo e(asset('assets/user/media/user-placeholder.png')); ?>'">
                                    <span class="acc-verified"><i class="icofont-check"></i></span>
                                </span>
                                <span class="media-body">
                                    <span class="item-title"><?php echo e(auth()->guard('web')->user()->name); ?></span>
                                </span>
                            </span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right">
                            <ul class="admin-options">
                                <?php if((int)auth()->guard('web')->user()->account_type == 3): ?>
                                <li class="<?php echo e((request()->is('dashboard/profile*')) ? 'active' : ''); ?>"><a href="<?php echo e(route(USER_ROUTE_NAME_PREFIX . '.dashboard.profile')); ?>">Profile</a></li>
                                <li class="<?php echo e((request()->is('dashboard/supplier*')) ? 'active' : ''); ?>"><a href="<?php echo e(route(USER_ROUTE_NAME_PREFIX. '.dashboard.supplier.index')); ?>">FlashSale</a></li>
                                <?php else: ?>
                                <li><a href="<?php echo e(route(USER_ROUTE_NAME_PREFIX.'.dashboard')); ?>">Dashboard</a></li>
                                <li><a href="<?php echo e(route(USER_ROUTE_NAME_PREFIX.'.dashboard.profile')); ?>">My Profile</a></li>
                                <li><a href="<?php echo e(route('user.dashboard.company')); ?>">Brand</a></li>
                                <li><a href="<?php echo e(route('user.dashboard.article.index')); ?>">News Feed</a></li>
                                    <?php if((int)auth()->guard('web')->user()->account_type === 1): ?>
                                    <li class="<?php echo e((request()->is('dashboard/user_evoucher*')) ? 'active' : ''); ?>">
                                        <a href="<?php echo e(route('user.dashboard.user_evoucher.index')); ?>">EVoucher</a>
                                    </li>
                                    <?php elseif((int)auth()->guard('web')->user()->account_type === 2): ?>
                                    <li><a href="<?php echo e(url('dashboard/brandflashsale?' . auth()->guard('web')->user()->id)); ?>">Flash Sales</a></li>
                                    <li class="<?php echo e((request()->is('dashboard/evoucher*')) ? 'active' : ''); ?>"><a href="<?php echo e(route(USER_ROUTE_NAME_PREFIX. '.dashboard.evoucher.index')); ?>">EVoucher</a></li>
                                    
                                    <?php endif; ?>
                               
                                <li><a href="<?php echo e(route('user.dashboard.package')); ?>">Packages</a></li>
                                <li><a href="<?php echo e(route('user.dashboard.transaction.index')); ?>">Transactions</a></li>
                                
                                <?php endif; ?>
                                <li><a href="<?php echo e(route(USER_ROUTE_NAME_PREFIX.'.logout')); ?>">Log Out</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header><?php /**PATH C:\Users\Hp\Desktop\Brandingwall\well-known (1)\resources\views/user/layouts/auth-header.blade.php ENDPATH**/ ?>