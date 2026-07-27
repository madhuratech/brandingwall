

<?php $__env->startSection('content'); ?>
    <div class="container py-4 py-lg-5">
        <div class="row">
            <div class="col-lg-8">
                <!-- Flash Sale Header - Improved -->
                <div
                    class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
                    <div class="mb-3 mb-md-0">
                        <nav aria-label="breadcrumb" class="mb-2">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?php echo e(route('user.flashsales.index')); ?>"
                                        class="text-decoration-none">Flash Sales</a></li>
                                <li class="breadcrumb-item active" aria-current="page"><?php echo e($flashsale->title); ?></li>
                            </ol>
                        </nav>
                        <h1 class="h2 mb-1"><?php echo e($flashsale->title); ?></h1>
                        <div class="d-flex align-items-center">
                            <i class="fas fa-map-marker-alt text-primary me-2"></i>
                            <?php if($flashsale->company): ?>
                                <div class="mb-4">
                                    <a href="<?php echo e(URL::to('brandflashsale/' .$flashsale->company->user_id)); ?>" 
                                    class="btn btn-outline-primary">
                                        <i class="fas fa-store me-2"></i> Visit <?php echo e($flashsale->company->company_name); ?>

                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="d-flex flex-column align-items-end">
    <?php if($flashsale->discount_type !== 'no_price'): ?>
    <span class="badge bg-danger rounded-pill px-3 py-2 mb-2" style="color:#fff">
        <i class="fas fa-bolt me-1"></i>
        <?php if($currentLevel && $currentLevel->discount_type == 'percentage'): ?>
            <?php echo e($currentLevel->discount); ?>% OFF
        <?php else: ?>
            <?php
                $discountPercentage = 0;
                if ($currentLevel && $currentLevel->actual_price > 0) {
                    $discountAmount = $currentLevel->actual_price - $currentLevel->offer_price;
                    $discountPercentage = round(($discountAmount / $currentLevel->actual_price) * 100);
                }
            ?>
            <?php echo e($discountPercentage); ?>% OFF
        <?php endif; ?>
    </span>
    <?php endif; ?>
</div>
                </div>

                <!-- Sale Banner - Improved -->
                <div class="banner-container mb-4 rounded-3 overflow-hidden" style="height: 300px;">
                    <?php if($flashsale->offer_banner): ?>
                        <img src="<?php echo e(\App\Services\ImageUploadService::resolveUrl($flashsale->offer_banner)); ?>" alt="<?php echo e($flashsale->title); ?>"
                            class="h-100 w-100 object-fit-cover"
                            onerror="this.onerror=null;this.src='<?php echo e(asset('images/default-banner.jpg')); ?>'">
                    <?php endif; ?>
                </div>

                <?php if($currentLevel && in_array($currentLevel->discount_type, ['percentage', 'fixed'])): ?>
                <!-- Price Display - Improved -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="text-danger fw-bold mb-0">Rs.<?php echo e(number_format($currentLevel->offer_price, 2)); ?></h3>
                                <del class="text-muted">Rs.<?php echo e(number_format($currentLevel->actual_price, 2)); ?></del>
                                <div class="mt-1">
                                    <small class="text-success">
                                        <i class="fas fa-wallet me-1"></i>
                                        Save Rs.<?php echo e(number_format($currentLevel->actual_price - $currentLevel->offer_price, 2)); ?>

                                    </small>
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="d-flex align-items-center justify-content-end mb-1">
                                    <div class="me-2">
                                        <i class="fas fa-fire text-warning"></i>
                                    </div>
                                    <div>
                                        <small class="d-block text-muted">HOT DEAL</small>
                                        <small class="d-block fw-bold">Limited Time Offer</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php elseif($currentLevel && $currentLevel->discount_type === 'combo'): ?>
                <!-- Combo Offer Display -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <span class="badge bg-warning text-dark mb-2">🎁 COMBO OFFER</span>
                        <h2 class="text-dark fw-bold mb-2 fs-3"><?php echo e($currentLevel->offer_text ?: $currentLevel->name); ?></h2>
                        <h3 class="text-danger fw-bold mb-0 fs-2">Rs.<?php echo e(number_format($currentLevel->actual_price, 2)); ?></h3>
                    </div>
                </div>
                <?php elseif($currentLevel && $currentLevel->discount_type === 'no_price'): ?>
                <!-- No Price / Special Offer Display -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <span class="badge bg-info text-white mb-2">🎁 SPECIAL OFFER</span>
                        <h2 class="text-dark fw-bold mb-2 fs-3"><?php echo e($currentLevel->offer_text ?: $currentLevel->name); ?></h2>
                        <?php if($currentLevel->price_range): ?>
                            <h3 class="text-muted fw-bold mb-0 fs-4"><?php echo e($currentLevel->price_range); ?></h3>
                        <?php endif; ?>
                    </div>
                </div>
                <?php else: ?>
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h3 class="text-dark fw-bold mb-0"><?php echo e($currentLevel->name ?? ''); ?></h3>
                    </div>
                </div>
                <?php endif; ?>
                <p><?php echo e($flashsale->description); ?></p> 
                <!-- Progress Bar - Improved -->
                <?php
                    $totalSlots = $flashsale->levels->sum('total_slots');
                    $bookedSlots = $totalSlots - $flashsale->levels->sum('available_slots');
                    $percentage = $totalSlots > 0 ? ($bookedSlots / $totalSlots) * 100 : 0;
                ?>
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-bold">Deal Progress</span>
                            <span class="text-danger fw-bold"><?php echo e(intval($percentage)); ?>% booked</span>
                        </div>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar bg-danger progress-bar-striped progress-bar-animated"
                                role="progressbar" style="width: <?php echo e($percentage); ?>%" aria-valuenow="<?php echo e($percentage); ?>"
                                aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="d-flex justify-content-between mt-2 small text-muted">
                            <span><i class="fas fa-ticket-alt me-1"></i> <?php echo e($bookedSlots); ?> booked</span>
                            <span><i class="fas fa-clock me-1"></i> <?php echo e($totalSlots - $bookedSlots); ?> remaining</span>
                        </div>
                    </div>
                </div>

                <!-- Countdown Timer - Improved -->
                <div class="card border-danger border-2 mb-4 countdown-section">
                    <div class="card-body text-center bg-light bg-opacity-10">
                        <h5 class="mb-3 text-danger"><i class="fas fa-stopwatch me-2"></i>Deal Ends In:</h5>
                        <div class="d-flex justify-content-center">
                            <div class="countdown-item text-center mx-2">
                                <div class="countdown-value bg-danger text-white rounded p-2 fw-bold fs-4">00</div>
                                <div class="countdown-label small text-muted mt-1">Days</div>
                            </div>
                            <div class="countdown-separator px-1 d-flex align-items-center text-danger fw-bold">:</div>
                            <div class="countdown-item text-center mx-2">
                                <div class="countdown-value bg-danger text-white rounded p-2 fw-bold fs-4">00</div>
                                <div class="countdown-label small text-muted mt-1">Hrs</div>
                            </div>
                            <div class="countdown-separator px-1 d-flex align-items-center text-danger fw-bold">:</div>
                            <div class="countdown-item text-center mx-2">
                                <div class="countdown-value bg-danger text-white rounded p-2 fw-bold fs-4">00</div>
                                <div class="countdown-label small text-muted mt-1">Min</div>
                            </div>
                            <div class="countdown-separator px-1 d-flex align-items-center text-danger fw-bold">:</div>
                            <div class="countdown-item text-center mx-2">
                                <div class="countdown-value bg-danger text-white rounded p-2 fw-bold fs-4">00</div>
                                <div class="countdown-label small text-muted mt-1">Sec</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Levels Section - Improved -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-layer-group me-2"></i>Available Levels</h5>
                        <small class="text-muted"><?php echo e($flashsale->levels->count()); ?> levels available</small>
                    </div>
                    <div class="card-body">
                        <?php $__currentLoopData = $flashsale->levels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $level): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div
                                class="level-card mb-3 border rounded-3 p-3 <?php echo e($level->available_slots > 0 && $thisLevelAvailable($flashsale, $level) ? 'border-primary' : 'border-light'); ?>">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div>
                                        <h6 class="mb-0 fw-bold d-flex align-items-center">
                                            <span class="badge  me-2"><?php echo e($level->level_order); ?></span>
                                            <?php echo e($level->name); ?>

                                        </h6>
                                        <small class="text-muted">
                                            <i class="fas fa-ticket-alt me-1"></i>
                                            <?php echo e($level->available_slots); ?> of <?php echo e($level->total_slots); ?> slots available
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        <?php if($level->discount_type !== 'no_price'): ?>
                                        <span
                                            class="badge text-danger rounded-pill px-3 py-2 fs-6">Rs.<?php echo e(number_format($level->offer_price, 2)); ?></span>
                                        <?php else: ?>
                                        <span class="badge text-dark rounded-pill px-3 py-2 fs-6">
                                            <?php echo e($level->price_range ? $level->price_range . ' | ' : ''); ?><?php echo e($level->offer_text ?: $level->name); ?>

                                        </span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <?php if($level->available_slots > 0): ?>
                                    <div class="progress mb-3" style="height: 6px;">
                                        <?php
                                            $levelPercentage =
                                                (($level->total_slots - $level->available_slots) /
                                                    $level->total_slots) *
                                                100;
                                        ?>
                                        <div class="progress-bar bg-success" role="progressbar"
                                            style="width: <?php echo e($levelPercentage); ?>%" aria-valuenow="<?php echo e($levelPercentage); ?>"
                                            aria-valuemin="0" aria-valuemax="100">
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <div class="d-flex justify-content-between align-items-center">
                                    <?php if($level->available_slots > 0 && $thisLevelAvailable($flashsale, $level)): ?>
                                        <button class="btn btn-primary guest-booking-btn flex-grow-1 me-2"
                                            data-level="<?php echo e($level->id); ?>" 
                                            data-max="<?php echo e($level->available_slots); ?>"
                                            data-discount-type="<?php echo e($level->discount_type); ?>"
                                            data-price="<?php echo e($level->offer_price); ?>">
                                            <i class="fas fa-calendar-check me-2"></i>Book Now
                                        </button>
                                    <?php elseif($level->available_slots == 0): ?>
                                        <span class="badge bg-danger text-white py-2 w-100">
                                            <i class="fas fa-times-circle me-1"></i> Sold Out
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark py-2 w-100">
                                            <i class="fas fa-lock me-1"></i> Complete previous level first
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>

            <!-- Sidebar Column -->
            <div class="col-lg-4">
                <!-- Quick Stats Card -->
                <div class="card border-0 shadow-sm mb-4 sticky-top" style="top: 20px;">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Quick Stats</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                                <span class="text-muted"><i class="fas fa-layer-group me-2"></i>Total Levels</span>
                                <span class="fw-bold"><?php echo e($flashsale->levels->count()); ?></span>
                            </li>
                            <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                                <span class="text-muted"><i class="fas fa-ticket-alt me-2"></i>Total Slots</span>
                                <span class="fw-bold"><?php echo e($totalSlots); ?></span>
                            </li>
                            <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                                <span class="text-muted"><i class="fas fa-check-circle me-2"></i>Booked Slots</span>
                                <span class="fw-bold text-danger"><?php echo e($bookedSlots); ?></span>
                            </li>
                            <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                                <span class="text-muted"><i class="fas fa-clock me-2"></i>Remaining Slots</span>
                                <span class="fw-bold text-success"><?php echo e($totalSlots - $bookedSlots); ?></span>
                            </li>
                            <?php if($currentLevel && in_array($currentLevel->discount_type, ['percentage', 'fixed'])): ?>
                           <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                            <span class="text-muted"><i class="fas fa-percentage me-2"></i>Discount</span>
                            <span class="fw-bold text-danger">
                                <?php if($currentLevel->discount_type == 'percentage'): ?>
                                    <?php echo e($currentLevel->discount); ?>% OFF
                                <?php else: ?>
                                    <?php
                                        // Calculate discount amount for fixed type
                                        $discountAmount = $currentLevel->actual_price - $currentLevel->offer_price;
                                        // Calculate equivalent percentage for display
                                        $discountPercentage = $currentLevel->actual_price > 0 ? round(($discountAmount / $currentLevel->actual_price) * 100) : 0;
                                    ?>
                                    <?php echo e($discountPercentage); ?>% OFF
                                <?php endif; ?>
                            </span>
                        </li>
                        <?php endif; ?>
                        </ul>

                    </div>
                </div>

                <!-- Safety Tips Card -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="fas fa-shield-alt me-2"></i>Safety Tips</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            <li class="mb-2 d-flex">
                                <span class="badge bg-primary rounded-circle me-2"
                                    style="width: 24px; height: 24px; line-height: 24px;color:#fff;padding-top: 1px;">1</span>
                                <span>&nbsp; Never pay outside the platform</span>
                            </li>
                            <li class="mb-2 d-flex">
                                <span class="badge bg-primary rounded-circle me-2"
                                    style="width: 24px; height: 24px; line-height: 24px;color:#fff;padding-top: 1px;">2</span>
                                <span>&nbsp; Check seller ratings before booking</span>
                            </li>
                            <li class="mb-2 d-flex">
                                <span class="badge bg-primary rounded-circle me-2"
                                    style="width: 24px; height: 24px; line-height: 24px;color:#fff;padding-top: 1px;">3</span>
                                <span>&nbsp; Read terms and conditions carefully</span>
                            </li>
                            <li class="d-flex">
                                <span class="badge bg-primary rounded-circle me-2"
                                    style="width: 24px; height: 24px; line-height: 24px;color:#fff;padding-top: 1px;">4</span>
                                <span>&nbsp; Report suspicious activity immediately</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Guest Booking Modal - Improved -->
<div class="modal fade" id="guestBookingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="guestBookingForm" action="<?php echo e(route('user.flashsales.book', $flashsale)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="level_id" value="">
                <input type="hidden" name="quantity" value="1">
                <input type="hidden" name="additional_quantity" value="0">
                <input type="hidden" name="total_price" value="0">
                
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-calendar-check me-2"></i>Complete Your Booking
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body">
                    <div class="alert alert-info mb-4">
                        <i class="fas fa-info-circle me-2"></i> All fields are required for booking confirmation.
                    </div>
                    
                    <!-- Full Name Field -->
                    <div class="mb-3">
                        <label for="fullName" class="form-label fw-bold">Full Name *</label>
                        <input type="text" id="fullName" name="name" class="form-control" placeholder="Enter your full name" required>
                    </div>
                    
                    <!-- Email Field -->
                    <div class="mb-3">
                        <label for="email" class="form-label fw-bold">Email *</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required>
                    </div>
                    
                    <!-- Phone Field -->
                    <div class="mb-3">
                        <label for="phone" class="form-label fw-bold">Phone *</label>
                        <input type="tel" id="phone" name="phone" class="form-control" placeholder="Enter your phone number" required>
                    </div>
                    
                    <!-- Quantity Field -->
                    <div class="mb-3">
                        <label for="quantity" class="form-label fw-bold">Quantity *</label>
                        <input type="number" id="quantity" class="form-control quantity-input" min="1" value="1" required readonly>
                    </div>
                    
                    <!-- Additional Order Checkbox -->
                    <div class="mb-3 form-check" id="additionalOrderCheckContainer">
                        <input type="checkbox" class="form-check-input" id="additionalOrderCheck">
                        <label class="form-check-label fw-bold" for="additionalOrderCheck">Add Additional Order</label>
                    </div>
                    
                    <!-- Additional Quantity Field (Hidden by default) -->
                    <div id="additionalQuantityField" class="mb-3" style="display: none;">
                        <label for="additional_quantity" class="form-label fw-bold">Additional Quantity *</label>
                        <input type="number" id="additional_quantity" class="form-control" min="1" value="1">
                        <small class="text-muted">Additional price: Rs.<?php echo e(number_format($flashsale->additional_order_price, 2)); ?> per item</small>
                    </div>
                    
                    <!-- Price Summary -->
                    <div class="card border-0 bg-light mt-3" id="bookingPriceSummaryCard">
                        <div class="card-body">
                            <h6 class="card-title fw-bold">Order Summary</h6>
                            <div class="d-flex justify-content-between">
                                <span>Base Price:</span>
                                <span id="basePriceText">Rs.<?php echo e(number_format($currentLevel ? $currentLevel->offer_price : 0, 2)); ?></span>
                            </div>
                            <div id="additionalPriceRow" style="display: none;">
                                <div class="d-flex justify-content-between">
                                    <span>Additional Items:</span>
                                    <span id="additionalPriceText">Rs.0.00</span>
                                </div>
                            </div>
                            <hr class="my-2">
                            <div class="d-flex justify-content-between fw-bold">
                                <span>Total Price:</span>
                                <span id="totalPriceText">Rs.<?php echo e(number_format($currentLevel ? $currentLevel->offer_price : 0, 2)); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn bg-secondary text-white" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check me-1"></i> Confirm Booking
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->yieldPushContent('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
    // Get the offer_end_time from PHP (format: 'H:i:s')
    const offerEndTime = <?php echo json_encode($flashsale->offer_end_time, 15, 512) ?>;
    
    // Create today's date with the offer end time
    const today = new Date();
    const [hours, minutes, seconds] = offerEndTime.split(':');
    
    const endDate = new Date(
        today.getFullYear(),
        today.getMonth(),
        today.getDate(),
        parseInt(hours),
        parseInt(minutes),
        parseInt(seconds)
    );

    // Verify the date is valid
    if (isNaN(endDate.getTime())) {
        console.error("Invalid date format!");
        document.querySelector('.countdown-section').innerHTML =
            '<div class="alert alert-warning">Countdown unavailable</div>';
        return;
    }

    function updateCountdown() {
        const now = new Date();
        const diff = endDate - now;

        if (diff <= 0) {
            document.querySelector('.countdown-section').innerHTML =
                '<div class="alert alert-danger">Today\'s flash sale has ended</div>';
            clearInterval(timer);
            return;
        }

        const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((diff % (1000 * 60)) / 1000);

        const values = document.querySelectorAll('.countdown-value');
        if (values.length === 4) {
            // Days will always be 00 since it's same-day
            values[0].textContent = '00'; 
            values[1].textContent = String(hours).padStart(2, '0');
            values[2].textContent = String(minutes).padStart(2, '0');
            values[3].textContent = String(seconds).padStart(2, '0');
        }
    }

    updateCountdown();
    const timer = setInterval(updateCountdown, 1000);

    let activeLevelPrice = 0;
    let activeLevelDiscountType = '';
    const additionalPrice = <?php echo e($flashsale->additional_order_price ?? 0); ?>;

    // Guest Booking Modal
        document.querySelectorAll('.guest-booking-btn').forEach(button => {
        button.addEventListener('click', function() {
            const modal = new bootstrap.Modal(document.getElementById('guestBookingModal'));
            const form = document.getElementById('guestBookingForm');
            const levelId = this.dataset.level;
            const maxQuantity = parseInt(this.dataset.max);
            activeLevelDiscountType = this.dataset.discountType;
            activeLevelPrice = parseFloat(this.dataset.price) || 0;
            
            // Set the level ID
            form.querySelector('input[name="level_id"]').value = levelId;
            
            // Reset form fields
            form.querySelector('#quantity').value = 1;
            form.querySelector('#additionalOrderCheck').checked = false;
            form.querySelector('#additional_quantity').value = 1;
            document.getElementById('additionalQuantityField').style.display = 'none';
            document.getElementById('additionalPriceRow').style.display = 'none';
            
            // Set max quantity
            form.querySelector('#quantity').max = maxQuantity;
            form.querySelector('#additional_quantity').max = maxQuantity;
            
            // Show/hide based on discount type
            const summaryCard = document.getElementById('bookingPriceSummaryCard');
            const checkContainer = document.getElementById('additionalOrderCheckContainer');
            if (activeLevelDiscountType === 'no_price') {
                if (summaryCard) summaryCard.style.display = 'none';
                if (checkContainer) checkContainer.style.display = 'none';
            } else {
                if (summaryCard) summaryCard.style.display = 'block';
                if (checkContainer) checkContainer.style.display = 'block';
            }

            // Calculate initial price
            calculateTotalPrice();
            
            modal.show();
        });
    });

    // Additional order checkbox handler
    document.getElementById('additionalOrderCheck').addEventListener('change', function() {
        const additionalField = document.getElementById('additionalQuantityField');
        const additionalPriceRow = document.getElementById('additionalPriceRow');
        
        if (this.checked) {
            additionalField.style.display = 'block';
            additionalPriceRow.style.display = 'flex';
        } else {
            additionalField.style.display = 'none';
            additionalPriceRow.style.display = 'none';
            document.getElementById('additional_quantity').value = 0;
        }
        
        calculateTotalPrice();
    });

    // Quantity change handlers
    document.getElementById('quantity').addEventListener('change', function() {
        calculateTotalPrice();
    });

    document.getElementById('additional_quantity').addEventListener('change', function() {
        calculateTotalPrice();
    });

    // Calculate total price function
    function calculateTotalPrice() {
        const quantity = parseInt(document.getElementById('quantity').value) || 0;
        const additionalQuantity = document.getElementById('additionalOrderCheck').checked 
            ? parseInt(document.getElementById('additional_quantity').value) || 0 
            : 0;
        
        const offerPrice = activeLevelDiscountType === 'no_price' ? 0 : activeLevelPrice;
        const currentAdditionalPrice = activeLevelDiscountType === 'no_price' ? 0 : additionalPrice;
        
        const basePrice = quantity * offerPrice;
        const additionalTotal = additionalQuantity * currentAdditionalPrice;
        const totalPrice = basePrice + additionalTotal;
        
        // Update displayed prices
        const basePriceEl = document.getElementById('basePriceText');
        const additionalPriceEl = document.getElementById('additionalPriceText');
        const totalPriceEl = document.getElementById('totalPriceText');
        if (basePriceEl) basePriceEl.textContent = `Rs.${basePrice.toFixed(2)}`;
        if (additionalPriceEl) additionalPriceEl.textContent = `Rs.${additionalTotal.toFixed(2)}`;
        if (totalPriceEl) totalPriceEl.textContent = `Rs.${totalPrice.toFixed(2)}`;
        
        // Update hidden form fields
        document.querySelector('input[name="quantity"]').value = quantity;
        document.querySelector('input[name="additional_quantity"]').value = additionalQuantity;
        document.querySelector('input[name="total_price"]').value = totalPrice;
    }
});
</script>

<?php echo $__env->make('user.layouts.layout', ['visible' => true], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Hp\Desktop\Brandingwall\well-known (1)\resources\views/user/flashsales/show.blade.php ENDPATH**/ ?>