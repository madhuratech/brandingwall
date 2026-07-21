
<?php $__env->startSection('content'); ?>
    <div class="page-content">
        <div class="container">
            <?php echo $__env->make('user.dashboard.includes.nav-header', ['user' => auth()->guard('web')->user()], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <div class="row">
                <div class="col-lg-6">
                    <div class="block-box user-about">
                        <div class="widget-heading">
                            <h3 class="widget-title">Address Info</h3>
                            <div class="dropdown">
                                <button class="dropdown-toggle" type="button" data-toggle="dropdown"
                                    aria-expanded="false">...</button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item"
                                        href="<?php echo e(route(USER_ROUTE_NAME_PREFIX . '.dashboard.profile.edit', ['user_id' => $model->user_id, 'step' => 2])); ?>">Edit</a>
                                </div>
                            </div>
                        </div>
                        <ul class="user-info">
                            <li>
                                <label>Country:</label>
                                <p><?php echo e($model->country->country_name ?? 'Nill'); ?></p>
                            </li>
                            <li>
                                <label>State:</label>
                                <p><?php echo e($model->state->state_name ?? 'Nill'); ?></p>
                            </li>
                            <li>
                                <label>City:</label>
                                <p><?php echo e($model->city->city_name ?? 'Nill'); ?></p>
                            </li>
                            <li>
                                <label>Address:</label>
                                <p><?php echo e("$model->address_line_1$model->address_line_2" ?? 'Nill'); ?></p>
                            </li>
                            <li>
                                <label>Pincode:</label>
                                <p><?php echo e($model->pincode ?? 'Nill'); ?></p>
                            </li>
                        </ul>
                    </div>
                    <?php if($model->account_type ==2): ?>
                    <div class="block-box user-about">
                        <div class="widget-heading">
                            <h3 class="widget-title">Leads Details </h3>                           
                        </div>
                       
                        <ul class="user-info">
                           
                            <li class="social-share">
                                <label><b>Total FlashSales : <?php echo e($flashsaleCount); ?></b></label>
                            </li>
                            <li class="social-share">
                                <label><b>Active Offers : <?php echo e($activeOffers); ?></b></label>
                            </li>
                            <li class="social-share">
                                <label><b>Total Booking Count : <?php echo e($bookingCount); ?></b></label>
                            </li>
                            <li class="social-share">
                                <label><b>Customer Count : <?php echo e($customerCount); ?></b></label>
                            </li>
                            <li class="social-share">
                                <label><b>Total FlashSales Views :  <?php echo e($flashViews); ?></b></label>                               
                            </li>
                            <li class="social-share">
                                <label><b>Total Profile Views :  <?php echo e($profileViews); ?></b></label>                               
                            </li>
                            <li class="social-share">
                                <label><b>Total Banner Views :  <?php echo e($bannerViews); ?></b></label>                               
                            </li>
                            
                        </ul>
                    </div>
                    <?php endif; ?>
                </div>
                <?php if($model->account_type ==2): ?>
                <div class="col-lg-6 widget-block widget-break-lg">
                    <div class="widget widget-user-about">
                        <div class="widget-heading">
                            <h3 class="widget-title">Payment History</h3>
                           
                        </div>
                        <div class="user-info">
                            <table class="table">
                                <thead class="thead-dark">
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Paid Date</th>
                                        <th scope="col">Paid  Amount</th>
                                        <th scope="col">Payment Mode</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(isset($payment_history)): ?>
                                    <?php $__currentLoopData = $payment_history; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key =>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>                                        
                                        <td><?php echo e($key + 1); ?></td>
                                        <td><?php echo e($data->paid_date); ?></td>
                                        <td><?php echo e($data->paid_amount); ?></td>
                                        <td><?php echo e($data->payment_mode); ?></td>

                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php else: ?>
                                    <tr colspan="4"> NO Data Found </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <div class="col-lg-6 widget-block widget-break-lg">
                    <div class="widget widget-user-about">
                        <div class="widget-heading">
                            <h3 class="widget-title">Payment History</h3>
                           
                        </div>
                        <div class="user-info">
                            <table class="table">
                                <thead class="thead-dark">
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Order ID</th>
                                        <th scope="col">Paid  Amount</th>
                                        <th scope="col">Payment Mode</th>
                                        <th scope="col">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(isset($payment_history)): ?>
                                    <?php $__currentLoopData = $payment_history; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key =>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>                                        
                                        <td><?php echo e($key + 1); ?></td>
                                        <td><?php echo e($data->order_id); ?></td>
                                        <td><?php echo e($data->total_amount); ?></td>
                                        <td><?php echo e($data->payment_mode); ?></td>
                                        <td><?php echo e($data->status); ?></td>

                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php else: ?>
                                    <tr colspan="4"> NO Data Found </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                <div class="col-lg-6 widget-block widget-break-lg">
                    <div class="widget widget-user-about">
                        <div class="widget-heading">
                            <h3 class="widget-title">About Me</h3>
                            <div class="dropdown">
                                <button class="dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">
                                    ...
                                </button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="<?php echo e(route(USER_ROUTE_NAME_PREFIX . '.dashboard.profile.edit', ['user_id' => $model->user_id, 'step' => 1])); ?>">Edit</a>
                                </div>
                            </div>
                        </div>
                        <div class="user-info">
                            
                            <ul class="info-list">
                                <li><span>Joined:</span><?php echo e(date(DISPLAY_DATE_FORMAT, strtotime($model->created_at))); ?></li>
                                
                                <li><span>E-mail:</span><?php echo e($model->email); ?></li>
                                <li><span>Phone:</span><?php echo e($model->phone_number); ?></li>
                                
                            </ul>
                        </div>
                    </div>
                </div>

                
            </div>
        </div>
    </div>
   
<?php $__env->stopSection(); ?>

<?php echo $__env->make('user.layouts.layout', ['visible' => true], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Hp\Desktop\Brandingwall\well-known (1)\resources\views/user/dashboard/profile/view.blade.php ENDPATH**/ ?>