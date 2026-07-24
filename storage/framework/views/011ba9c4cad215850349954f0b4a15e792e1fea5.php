<?php if(count($errors) > 0): ?>
   <div class = "alert alert-danger">
      <ul>
         <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e($error); ?></li>
         <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </ul>
   </div>
<?php endif; ?>
<style>
    @media only screen and (max-width: 479px){
        .mobile_related{
            display: none !important;
        }
        .header-logo{
            display: block !important;
        }
        .user-timeline-header {
        padding: 10px 18px 0px 18px !important;
        DISPLAY: FLEX !important;
    ALIGN-ITEMS: baseline !important;
    /* line-height: 0.5px !important; */
    }
    .auth-layout .page-content {
        padding: 30px 0px !important;
    }
    }
</style>

<?php if($user): ?>
<?php
$company = $user->company;
$articles = $user->article;
?>
<?php else: ?>
<?php
$company = $model;
?>
<!-- Banner Area Start -->
<?php endif; ?>
<?php if(!empty($company->cover_img)): ?>
<div class="banner-user" style="background-image:url(<?php echo e($company->cover_img_url); ?>)">
<?php else: ?>
<div class="banner-user" style="background-image:url(<?php echo e(asset('assets/user/media/cover-placeholder.png')); ?>)">
<?php endif; ?>   
    <div class="banner-content">
        <div class="media">
            <?php if(!empty($company->company_logo)): ?>
            <div class="item-img">
                <img src="<?php echo e($company->logo_url); ?>" alt="User" style="width: 115px;" onerror="this.src='<?php echo e(asset('assets/user/media/user-placeholder.png')); ?>'">
            </div>
            <?php endif; ?>
            <div class="media-body">
                <?php if(!empty($company->company_name)): ?>
                    <h3 class="item-title"><?php echo e($company->company_name); ?></h3>
                    <div class="item-subtitle"><?php echo e($company->business_type); ?></div>               
                    <ul class="item-social">
                        <?php if($company->facebook_link): ?> <li><a href="<?php echo e($company->facebook_link); ?>" target="_blank" class="bg-fb"><i
                                    class="icofont-facebook"></i></a></li> <?php endif; ?>
                        <?php if($company->twitter_link): ?> <li><a href="<?php echo e($company->twitter_link); ?>" target="_blank" class="bg-twitter"><i
                                    class="icofont-twitter"></i></a></li> <?php endif; ?>
                        <?php if($company->youtube_link): ?> <li><a href="<?php echo e($company->youtube_link); ?>" target="_blank" class="bg-youtube"><i
                                    class="icofont-brand-youtube"></i></a></li> <?php endif; ?>
                        <?php if($company->whatsapp_link): ?> <li><a href="<?php echo e($company->whatsapp_link); ?>" target="_blank" class="bg-whatsapp"><i
                                    class="icofont-whatsapp"></i></a></li> <?php endif; ?>
                        <?php if($company->instagram_link): ?><li><a href="<?php echo e($company->instagram_link); ?>" target="_blank" class="bg-instagram"><i
                                    class="icofont-instagram"></i></a></li> <?php endif; ?>
                        <?php if($company->website): ?> <li><a href="<?php echo e($company->website); ?>" target="_blank" class="bg-web"><i class="icofont-web"></i></a>
                        </li><?php endif; ?>
                    </ul> 
               <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php if(!request()->company_id): ?>

<div class="block-box user-top-header mobile_related">
    <ul class="menu-list">
        <?php if((int)$user->account_type === 1 ): ?>
        <li class="<?php echo e((request()->is('dashboard')) ? 'active' : ''); ?>"><a href="<?php echo e(route('user.dashboard')); ?>">Dashboard</a></li>
        
        <li class="<?php echo e((request()->is('dashboard/user_evoucher*')) ? 'active' : ''); ?>">
            <a href="<?php echo e(route('user.dashboard.user_evoucher.index')); ?>">EVoucher</a>
        </li>
        <li><a href="javascript:" data-toggle="modal" data-target="#passwordModalToggle">Change Password</a></li>
        <?php elseif((int)$user->account_type === 2): ?>
        <li class="<?php echo e((request()->is('dashboard/profile*')) ? 'active' : ''); ?>"><a href="<?php echo e(route(USER_ROUTE_NAME_PREFIX . '.dashboard.profile')); ?>">Profile</a></li>
       
        <li class="<?php echo e((request()->is('dashboard/evoucher*')) ? 'active' : ''); ?>"><a href="<?php echo e(route(USER_ROUTE_NAME_PREFIX. '.dashboard.evoucher.index')); ?>">EVoucher</a></li>
        
        
        <li class="<?php echo e((request()->is('dashboard/article*')) ? 'active' : ''); ?>"><a href="<?php echo e(route(USER_ROUTE_NAME_PREFIX. '.dashboard.article.index')); ?>">News Feed</a></li>

        <li class="<?php echo e((request()->is('dashboard/brandflashsale*')) ? 'active' : ''); ?>">
    <a href="<?php echo e(route(USER_ROUTE_NAME_PREFIX . '.dashboard.flash-sale.index', auth()->id())); ?>">Flash Sale</a>
</li>

         <li class="<?php echo e((request()->is('dashboard/package*')) ? 'active' : ''); ?>"><a href="<?php echo e(route(USER_ROUTE_NAME_PREFIX. '.dashboard.package')); ?>">Packages</a></li>
        <li class="<?php echo e((request()->is('dashboard/transaction*')) ? 'active' : ''); ?>"><a href="<?php echo e(route(USER_ROUTE_NAME_PREFIX. '.dashboard.transaction.index')); ?>">Transactions</a></li>
        <li><a href="javascript:" data-toggle="modal" data-target="#passwordModalToggle">Change Password</a></li>
        <li>
            <a href="<?php echo e(URL::to('scorecard')); ?>" style="display:inline-flex;align-items:center;gap:6px;">
                <i class="icofont-star" style="color:#f7c948;"></i>
                Brand Score:
                <span class="badge badge-primary" style="font-size:13px;padding:4px 10px;border-radius:12px;background:linear-gradient(135deg,#4361ee,#3a0ca3);">
                    <?php
                        $brandScoreValue = isset($brandScore) ? $brandScore : \Illuminate\Support\Facades\DB::table('flash_sale_bookings')
                            ->where('company_user_id', auth()->id())
                            ->whereIn('status', ['pending', 'confirmed'])
                            ->sum('points');
                    ?>
                    <?php echo e(number_format($brandScoreValue)); ?>

                </span>
            </a>
        </li>
        <?php elseif((int)$user->account_type === 3): ?>
        <li class="<?php echo e((request()->is('dashboard/profile*')) ? 'active' : ''); ?>"><a href="<?php echo e(route(USER_ROUTE_NAME_PREFIX . '.dashboard.profile')); ?>">Profile</a></li>
        <li class="<?php echo e((request()->is('dashboard/supplier*')) ? 'active' : ''); ?>"><a href="<?php echo e(route(USER_ROUTE_NAME_PREFIX. '.dashboard.supplier.index')); ?>">Flash Sale</a></li>
       
        <?php endif; ?>
       
    </ul>
</div>
<div class="modal fade" id="passwordModalToggle" aria-hidden="true" aria-labelledby="passwordModalToggleLabel"
    tabindex="-1">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <?php echo e(Form::open(['route' => USER_ROUTE_NAME_PREFIX . '.dashboard.profile.change-password', 'method' => 'POST', 'id' => 'profile-password-form'])); ?>

            <div class="modal-header">
                <h5 class="modal-title" id="passwordModalToggleLabel">Change Password</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-row">                   
                    <div class="form-group col-md-6">
                        <?php echo e(Form::label('password', 'Password')); ?>

                        <?php echo e(Form::password('password', ['class' => 'form-control', 'placeholder' => 'Password'])); ?>

                    </div>
                    <div class="form-group col-md-6">
                        <?php echo e(Form::label('password_confirmation', 'Confirm Password')); ?>

                        <?php echo e(Form::password('password_confirmation', ['class' => 'form-control', 'placeholder' => 'Confirm Password'])); ?>

                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <div class="form-group">
                    <button class="submit-btn" type="submit">Change Password</button>
                </div>
            </div>
            <?php echo e(Form::close()); ?>

        </div>
    </div>
</div>
<?php $__env->startPush('script'); ?>
    <script>
        $(document).ready(function() {
            $('#profile-password-form').submit(function(e) {
                e.preventDefault();
                if ($('#profile-password-form').valid()) {
                    $.ajax({
                        type: 'POST',
                        url: $(this).attr('action'),
                        data: $(this).serializeArray(),
                        success: function(result) {
                            if (result.status === 200) {
                                toastr.success(result.message, 'Welcome!');
                                $('#passwordModalToggle').modal('hide');
                            } else {
                                toastr.error(result.message, 'Sorry!');
                                return false;
                            }
                        },
                        error: function(xhr, ajaxOptions, thrownError) {
                            alert('Oops! Something went wrong. Please try again.');
                            return false;
                        }
                    });
                }

            })
        });
    </script>
   
<?php $__env->stopPush(); ?>
<?php endif; ?><?php /**PATH C:\Users\Hp\Desktop\Brandingwall\well-known (1)\resources\views/user/dashboard/includes/nav-header.blade.php ENDPATH**/ ?>