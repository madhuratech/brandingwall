<?php $__empty_1 = true; $__currentLoopData = $flashSales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $flashSale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <?php
        $firstLevel = $flashSale->levels->first();
        $discount = 0;
        $offerPrice = 0;
        $actualPrice = 0;
        
        if ($firstLevel) {
            $offerPrice = $firstLevel->offer_price;
            $actualPrice = $firstLevel->actual_price;
            if ($firstLevel->discount_type == 'percentage') {
                $discount = $firstLevel->discount;
            } elseif ($firstLevel->discount_type == 'fixed' && $actualPrice > 0) {
                $discountAmount = $actualPrice - $offerPrice;
                $discount = round(($discountAmount / $actualPrice) * 100);
            }
        }

        // Calculate slots information
        $totalSlots = $flashSale->levels->sum('total_slots');
        $availableSlots = $flashSale->levels->sum('available_slots');
        $bookedSlots = $totalSlots - $availableSlots;
        $percentage = $totalSlots > 0 ? ($bookedSlots / $totalSlots) * 100 : 0;
    ?>

    <div class="col-md-6 col-lg-4">
        <div class="flash-sale-card card h-100 border-0 shadow-sm overflow-hidden"
            data-end-date="<?php echo e($flashSale->offer_end_time); ?>">
            <!-- Sale Badge -->
            <div class="position-absolute top-0 end-0 m-3">
                <span class="badge bg-danger rounded-pill px-3 py-2">
                    <i class="fas fa-bolt me-1"></i> FLASH SALE
                </span>
            </div>

            <!-- Sale Image -->
            <div class="banner-container mb-4 rounded-3 overflow-hidden" style="height: 200px;">
                <?php if($flashSale->offer_banner): ?>
                    <img src="<?php echo e(\App\Services\ImageUploadService::resolveUrl($flashSale->offer_banner)); ?>" alt="<?php echo e($flashSale->title); ?>"
                        class="h-100 w-100 object-fit-cover"
                        onerror="this.onerror=null;this.src='<?php echo e(asset('images/default-banner.jpg')); ?>'">
                <?php else: ?>
                    <div class="h-100 w-100 bg-light d-flex align-items-center justify-content-center">
                        <i class="fas fa-image fa-3x text-muted"></i>
                    </div>
                <?php endif; ?>
            </div>

            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h3 class="h5 card-title mb-0"><?php echo e($flashSale->title); ?></h3>
                    <div class="text-end">
                        <?php if($firstLevel && in_array($firstLevel->discount_type, ['percentage', 'fixed'])): ?>
                            <span class="text-danger fw-bold"><?php echo e($discount); ?>% OFF</span>
                            <h5 class="text-danger fw-bold mb-0">Rs.<?php echo e(number_format($offerPrice, 2)); ?></h5>
                            <div class="text-muted small">
                                <del>Rs.<?php echo e(number_format($actualPrice, 2)); ?></del>
                            </div>
                        <?php elseif($firstLevel && $firstLevel->discount_type === 'combo'): ?>
                            <span class="badge bg-warning text-dark mb-1">🎁 COMBO OFFER</span>
                            <?php if($firstLevel->offer_text): ?>
                            <div class="fw-bolder mb-1" style="color: #000; font-size: 14px;"><?php echo e(is_numeric($firstLevel->name) ? 'Level ' . $firstLevel->name : $firstLevel->name); ?></div>
                            <?php endif; ?>
                            <h5 class="text-dark fw-bold mb-1" style="font-size: 17px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis; line-height: 1.2;"><?php echo e($firstLevel->offer_text ?: $firstLevel->name); ?></h5>
                            <h5 class="text-danger fw-bold mb-0" style="font-size: 18px;">Rs.<?php echo e(number_format($actualPrice, 2)); ?></h5>
                        <?php elseif($firstLevel && $firstLevel->discount_type === 'no_price'): ?>
                            <span class="badge bg-info text-white mb-1">🎁 SPECIAL OFFER</span>
                            <?php if($firstLevel->offer_text): ?>
                            <div class="fw-bolder mb-1" style="color: #000; font-size: 14px;"><?php echo e(is_numeric($firstLevel->name) ? 'Level ' . $firstLevel->name : $firstLevel->name); ?></div>
                            <?php endif; ?>
                            <h5 class="text-dark fw-bold mb-1" style="font-size: 17px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis; line-height: 1.2;"><?php echo e($firstLevel->offer_text ?: $firstLevel->name); ?></h5>
                            <?php if($firstLevel->price_range): ?>
                            <h5 class="text-danger fw-bold mb-0" style="font-size: 18px;">Rs.<?php echo e($firstLevel->price_range); ?></h5>
                            <?php endif; ?>
                        <?php else: ?>
                            <h5 class="text-dark fw-bold mb-0"><?php echo e($firstLevel->name ?? ''); ?></h5>
                        <?php endif; ?>
                    </div>
                </div>

                <p class="card-text text-muted small mb-3">
                    <i class="fas fa-map-marker-alt text-primary me-1"></i> <?php echo e($flashSale->description); ?>

                </p>

                <!-- Shop Info: Location, Phone, Map -->
                <div class="mb-3">
                    <?php if(!empty($flashSale->pickup_location)): ?>
                        <div class="d-flex align-items-start mb-1">
                            <i class="fas fa-store text-success me-2 mt-1" style="min-width:14px;"></i>
                            <span class="small text-dark"><?php echo e($flashSale->pickup_location); ?></span>
                        </div>
                    <?php endif; ?>
                    <?php if(!empty($flashSale->phone_number)): ?>
                        <div class="d-flex align-items-center mb-1">
                            <i class="fas fa-phone-alt text-info me-2" style="min-width:14px;"></i>
                            <a href="tel:<?php echo e($flashSale->phone_number); ?>" class="small text-dark text-decoration-none"><?php echo e($flashSale->phone_number); ?></a>
                        </div>
                    <?php endif; ?>
                    <?php if(!empty($flashSale->location_map)): ?>
                        <div class="d-flex align-items-center mb-1">
                            <i class="fas fa-map-marked-alt text-danger me-2" style="min-width:14px;"></i>
                            <a href="<?php echo e($flashSale->location_map); ?>" target="_blank" class="small text-primary text-decoration-none">
                                View on Google Maps <i class="fas fa-external-link-alt ms-1" style="font-size:10px;"></i>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Terms & Instructions (collapsible) -->
                <?php if(!empty($flashSale->terms_conditions) || !empty($flashSale->instructions)): ?>
                    <div class="mb-3">
                        <a class="small text-muted text-decoration-none d-flex align-items-center" href="#"
                           data-toggle="collapse" data-target="#terms-<?php echo e($flashSale->id); ?>" style="gap:4px;">
                            <i class="fas fa-info-circle" style="font-size:11px;"></i>
                            <span>Terms &amp; Instructions</span>
                            <i class="fas fa-chevron-down" style="font-size:9px; margin-left:auto;"></i>
                        </a>
                        <div class="collapse mt-2" id="terms-<?php echo e($flashSale->id); ?>">
                            <?php if(!empty($flashSale->terms_conditions)): ?>
                                <div class="card card-body p-2 border-0 bg-light" style="font-size:0.78rem; border-radius:8px;">
                                    <strong class="text-dark d-block mb-1"><i class="fas fa-file-alt me-1"></i>Terms &amp; Conditions:</strong>
                                    <span class="text-muted"><?php echo e(Str::limit($flashSale->terms_conditions, 200)); ?></span>
                                </div>
                            <?php endif; ?>
                            <?php if(!empty($flashSale->instructions)): ?>
                                <div class="card card-body p-2 border-0 bg-light mt-1" style="font-size:0.78rem; border-radius:8px;">
                                    <strong class="text-dark d-block mb-1"><i class="fas fa-list-ul me-1"></i>Instructions:</strong>
                                    <span class="text-muted"><?php echo e(Str::limit($flashSale->instructions, 200)); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Progress Bar -->
                <div class="progress mb-2" style="height: 8px;">
                    <div class="progress-bar bg-danger" role="progressbar" style="width: <?php echo e($percentage); ?>%"
                        aria-valuenow="<?php echo e($percentage); ?>" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <div class="d-flex justify-content-between small text-muted mb-3">
                    <span><?php echo e($bookedSlots); ?> booked</span>
                    <span><?php echo e($availableSlots); ?> remaining</span>
                </div>

                <!-- Countdown Timer -->
                <div class="sale-countdown mb-3">
                    <div class="d-flex justify-content-center">
                        <div class="countdown-item text-center mx-1">
                            <div class="countdown-value bg-light rounded p-1 fw-bold">00</div>
                            <div class="countdown-label small text-muted">Days</div>
                        </div>
                        <div class="countdown-separator px-1">:</div>
                        <div class="countdown-item text-center mx-1">
                            <div class="countdown-value bg-light rounded p-1 fw-bold">00</div>
                            <div class="countdown-label small text-muted">Hrs</div>
                        </div>
                        <div class="countdown-separator px-1">:</div>
                        <div class="countdown-item text-center mx-1">
                            <div class="countdown-value bg-light rounded p-1 fw-bold">00</div>
                            <div class="countdown-label small text-muted">Min</div>
                        </div>
                        <div class="countdown-separator px-1">:</div>
                        <div class="countdown-item text-center mx-1">
                            <div class="countdown-value bg-light rounded p-1 fw-bold">00</div>
                            <div class="countdown-label small text-muted">Sec</div>
                        </div>
                    </div>
                </div>

                <a href="<?php echo e(route('user.flashsales.show', $flashSale)); ?>" class="btn btn-danger w-100">
                    View Deal <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <?php if(request()->ajax()): ?>
        <!-- Empty response for AJAX requests when no more results -->
    <?php else: ?>
        <div class="col-12" id="no-flash-sales-found">
            <div class="alert alert-info text-center py-4">
                <i class="fas fa-info-circle fa-2x mb-3"></i>
                <h4>No flash sales found</h4>
                <p class="mb-0"><?php if(request('search')): ?>Try adjusting your search terms <?php else: ?> Check back later for exciting offers! <?php endif; ?></p>
            </div>
        </div>
    <?php endif; ?>
<?php endif; ?><?php /**PATH C:\Users\Hp\Desktop\Brandingwall\well-known (1)\resources\views/user/flashsales/partials/sales-grid.blade.php ENDPATH**/ ?>