
<style>
    @media only screen and (max-width: 479px) {
        .mobile_related {
            display: none !important;
        }

        .header-logo {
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
<?php $__env->startSection('content'); ?>
    <div class="container py-5">
        Advertisement
        <?php if($banner): ?>
            <div class="banner-container">
                <img src="<?php echo e(\App\Services\ImageUploadService::resolveUrl($banner->image)); ?>" alt="<?php echo e($banner->title); ?>">
            </div>
        <?php endif; ?>
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
                <i class="fas fa-check-circle mr-2"></i> <?php echo e(session('success')); ?>

                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
                <i class="fas fa-exclamation-circle mr-2"></i> <?php echo e(session('error')); ?>

                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>
        </br>
        <div class="flash-sale-hero text-center mb-5">
            <?php if(!empty($company->cover_img)): ?>
                <div class="banner-user" style="background-image:url(<?php echo e($company->cover_img_url); ?>)" onerror="this.style.backgroundImage='url(<?php echo e(asset('assets/user/media/cover-placeholder.png')); ?>')">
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
                                <?php if($company->facebook_link): ?>
                                    <li><a href="<?php echo e($company->facebook_link); ?>" target="_blank" class="bg-fb"><i
                                                class="icofont-facebook"></i></a></li>
                                <?php endif; ?>
                                <?php if($company->twitter_link): ?>
                                    <li><a href="<?php echo e($company->twitter_link); ?>" target="_blank" class="bg-twitter"><i
                                                class="icofont-twitter"></i></a></li>
                                <?php endif; ?>
                                <?php if($company->youtube_link): ?>
                                    <li><a href="<?php echo e($company->youtube_link); ?>" target="_blank" class="bg-youtube"><i
                                                class="icofont-brand-youtube"></i></a></li>
                                <?php endif; ?>
                                <?php if($company->whatsapp_link): ?>
                                    <li><a href="<?php echo e($company->whatsapp_link); ?>" target="_blank" class="bg-whatsapp"><i
                                                class="icofont-whatsapp"></i></a></li>
                                <?php endif; ?>
                                <?php if($company->instagram_link): ?>
                                    <li><a href="<?php echo e($company->instagram_link); ?>" target="_blank" class="bg-instagram"><i
                                                class="icofont-instagram"></i></a></li>
                                <?php endif; ?>
                                <?php if($company->website): ?>
                                    <li><a href="<?php echo e($company->website); ?>" target="_blank" class="bg-web"><i
                                                class="icofont-web"></i></a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Sales Grid -->
    <div class="row g-4">
        <?php $__empty_1 = true; $__currentLoopData = $flashSales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $flashSale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                // Get the first active level (or default values if none exist)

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

                // Get locations
                // $locations = json_decode($flashSale->locations, true) ?? [];
                // $locationText = implode(', ', $locations);
            ?>

            <div class="col-md-6 col-lg-4">
                <div class="flash-sale-card card h-100 border-0 shadow-sm position-relative"
                    data-end-date="<?php echo e($flashSale->end_date->format('Y-m-d H:i:s')); ?>">
                    
                    <?php if(auth()->check() && isset($company) && $company && auth()->id() == $company->user_id): ?>
                    <div class="position-absolute  top-0 end-0 m-3 dropdown" style="z-index: 10;">
                        <button class="btn btn-light btn-sm btn-icon  dropdown-toggle rounded-circle shadow-sm position-relative " type="button"
                            id="dropdownMenuButton-<?php echo e($flashSale->id); ?>" data-toggle="dropdown"
                            aria-haspopup="true" aria-expanded="false" style="width: 32px; height: 32px; padding: 0; display: flex; align-items: center; justify-content: center; border: none; background: rgba(255, 255, 255, 0.9);">
                            <i class="fas fa-ellipsis-v text-dark "></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-left"
                            aria-labelledby="dropdownMenuButton-<?php echo e($flashSale->id); ?>" style="min-width: 120px;">
                            <a class="dropdown-item py-2" href="<?php echo e(route('user.dashboard.flash-sale.edit', $flashSale->id) . '?from=brandflashsale'); ?>">
                                <i class="fas fa-edit mr-2 text-primary"></i> Edit
                            </a>
                            <a class="dropdown-item py-2"
                                href="<?php echo e(url('dashboard/flash-sale/clone_flashsale', $flashSale->id) . '?from=brandflashsale'); ?>"
                                onclick="if(this.classList.contains('disabled')) return false; this.classList.add('disabled');">
                                <i class="fas fa-copy mr-2 text-success"></i> Clone
                            </a>
                            <div class="dropdown-divider"></div>
                            <form action="<?php echo e(route('user.dashboard.flash-sale.destroy', $flashSale->id)); ?>"
                                method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this offer?');">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <input type="hidden" name="_redirect_back" value="brandflashsale">
                                <button type="submit" class="dropdown-item text-danger py-2 w-100 text-left border-0 bg-transparent">
                                    <i class="fas fa-trash-alt mr-2"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Sale Badge -->
                    <div class="position-absolute top-0 start-0 m-3">
                        <span class="badge bg-danger rounded-pill px-3 py-2">
                            <i class="fas fa-bolt me-1"></i> FLASH SALE
                        </span>
                    </div>

                    <!-- Sale Image (placeholder) -->
                    <div class="banner-container mb-4 rounded-3 overflow-hidden" style="height: 300px;">
                        <?php if($flashSale->offer_banner): ?>
                            <img src="<?php echo e(\App\Services\ImageUploadService::resolveUrl($flashSale->offer_banner)); ?>" alt="<?php echo e($flashSale->title); ?>"
                                class="h-100 w-100 object-fit-cover"
                                onerror="this.onerror=null;this.src='<?php echo e(asset('images/default-banner.jpg')); ?>'">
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
                                <div class="text-dark small fw-bold mb-1"><?php echo e($firstLevel->name); ?></div>
                                <?php endif; ?>
                                <h5 class="text-dark fw-bold mb-1" style="font-size: 17px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis; line-height: 1.2;"><?php echo e($firstLevel->offer_text ?: $firstLevel->name); ?></h5>
                                <h5 class="text-danger fw-bold mb-0" style="font-size: 18px;">Rs.<?php echo e(number_format($actualPrice, 2)); ?></h5>
                                <?php elseif($firstLevel && $firstLevel->discount_type === 'no_price'): ?>
                                <span class="badge bg-info text-white mb-1">🎁 SPECIAL OFFER</span>
                                <?php if($firstLevel->offer_text): ?>
                                <div class="text-dark small fw-bold mb-1"><?php echo e($firstLevel->name); ?></div>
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
            <div class="col-12">
                <div class="alert alert-info text-center py-4">
                    <i class="fas fa-info-circle fa-2x mb-3"></i>
                    <h4>No active flash sales at the moment</h4>
                    <p class="mb-0">Check back later for exciting offers!</p>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
<?php if(method_exists($flashSales, 'hasPages') && $flashSales->hasPages()): ?>
    <div class="d-flex justify-content-center mt-5">
        <?php echo e($flashSales->links()); ?>

    </div>
<?php endif; ?>
    </div>

<style>
    .flash-sale-hero {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 3rem 1rem;
        border-radius: 1rem;
        margin-bottom: 2rem;
    }

    .flash-sale-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 0.75rem;
    }

    .flash-sale-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .sale-image-placeholder {
        background-color: #f8f9fa;
        background-image: linear-gradient(45deg, #e9ecef 25%, transparent 25%, transparent 75%, #e9ecef 75%, #e9ecef),
            linear-gradient(45deg, #e9ecef 25%, transparent 25%, transparent 75%, #e9ecef 75%, #e9ecef);
        background-size: 20px 20px;
        background-position: 0 0, 10px 10px;
    }

    .countdown-item {
        min-width: 40px;
    }

    .countdown-value {
        font-size: 1.1rem;
        min-width: 2.5rem;
    }

    .countdown-separator {
        display: flex;
        align-items: center;
        font-weight: bold;
        color: #6c757d;
    }

    .progress {
        border-radius: 4px;
    }

    .progress-bar {
        transition: width 0.6s ease;
    }

    .flash-sale-card .dropdown-menu {
        border: none;
        border-radius: 8px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        padding: 0.5rem 0;
        min-width: 150px;
        z-index: 1050;
    }

    .flash-sale-card .dropdown-item {
        padding: 0.5rem 1.25rem;
        font-size: 0.9rem;
        color: #4a5568;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
    }

    .flash-sale-card .dropdown-item:hover {
        background-color: #f8f9fa;
        color: #1a365d;
    }

    .flash-sale-card .dropdown-item i {
        margin-right: 8px;
        width: 16px;
        text-align: center;
    }
</style>

    <!-- Fixed View Bookings Button -->
    <button type="button" class="btn btn-primary view-bookings-fixed-btn" data-toggle="modal" data-target="#brandBookingsModal">
        <i class="fas fa-ticket-alt mr-2"></i> View Bookings
    </button>

    <!-- Bookings Detail Modal -->
    <div class="modal fade" id="brandBookingsModal" tabindex="-1" role="dialog" aria-labelledby="brandBookingsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="brandBookingsModalLabel">
                        <i class="fas fa-ticket-alt mr-2"></i> Bookings - All Flash Sales
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Loading -->
                    <div id="brandBookingsLoading" class="text-center py-5">
                        <div class="spinner-border text-primary mb-3" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                        <p class="text-muted">Loading bookings...</p>
                    </div>

                    <!-- Error -->
                    <div id="brandBookingsError" class="text-center py-5 d-none">
                        <i class="fas fa-exclamation-triangle text-danger fa-3x mb-3"></i>
                        <p class="text-danger h5">Failed to load bookings. Please try again.</p>
                        <button class="btn btn-outline-primary" onclick="location.reload()">Retry</button>
                    </div>

                    <!-- Content -->
                    <div id="brandBookingsContent" class="d-none">
                        <!-- Summary Cards -->
                        <div class="row mb-4" id="brandSummaryCards"></div>

                        <!-- Filters -->
                        <div class="card mb-3 border">
                            <div class="card-body py-3">
                                <div class="row">
                                    <div class="col-md-3 mb-2">
                                        <input type="text" id="filterDealName" class="form-control form-control-sm" placeholder="Search by Deal Name">
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <input type="text" id="filterCustomerName" class="form-control form-control-sm" placeholder="Search by Customer Name">
                                    </div>
                                    <div class="col-md-2 mb-2">
                                        <input type="text" id="filterBookingId" class="form-control form-control-sm" placeholder="Search by Booking ID">
                                    </div>
                                    <div class="col-md-2 mb-2">
                                        <select id="filterStatus" class="form-control form-control-sm">
                                            <option value="">All Status</option>
                                            <option value="Pending">Pending</option>
                                            <option value="Confirmed">Confirmed</option>
                                            <option value="Cancelled">Cancelled</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2 mb-2">
                                        <select id="filterPaymentStatus" class="form-control form-control-sm">
                                            <option value="">All Payment</option>
                                            <option value="Paid">Paid</option>
                                            <option value="Unpaid">Unpaid</option>
                                            <option value="-">-</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 mb-2">
                                        <label class="small text-muted mb-1">From Date</label>
                                        <input type="text" id="filterDateFrom" class="form-control form-control-sm datepicker" placeholder="From Date" autocomplete="off">
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <label class="small text-muted mb-1">To Date</label>
                                        <input type="text" id="filterDateTo" class="form-control form-control-sm datepicker" placeholder="To Date" autocomplete="off">
                                    </div>
                                    <div class="col-md-4 mb-2 d-flex align-items-end">
                                        <button class="btn btn-outline-secondary btn-sm" id="clearFilters"><i class="fas fa-undo"></i> Clear Filters</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover mb-0">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>Sl. No.</th>
                                        <th>Booking ID</th>
                                        <th>Deal Name</th>
                                        <th>Customer Name</th>
                                        <th>Mobile Number</th>
                                        <th>Email</th>
                                        <th>Qty Booked</th>
                                        <th>Available Qty</th>
                                        <th>Total Qty</th>
                                        <th>Booking Amount</th>
                                        <th>Payment Status</th>
                                        <th>Booking Status</th>
                                        <th>Booking Date &amp; Time</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="brandBookingsTableBody"></tbody>
                            </table>
                        </div>

                        <!-- Empty -->
                        <div id="brandNoBookings" class="text-center py-5 d-none">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted h5">No booking records found for your Flash Sales.</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

<style>
    .view-bookings-fixed-btn {
        position: fixed;
        bottom: 20px;
        left: 20px;
        z-index: 1000;
        padding: 12px 24px;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.25);
        font-weight: 600;
        border: none;
        transition: all 0.3s ease;
    }
    .view-bookings-fixed-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
    }
    #brandSummaryCards .card {
        transition: transform 0.2s ease;
    }
    #brandSummaryCards .card:hover {
        transform: translateY(-3px);
    }
    #brandSummaryCards .border-left-primary { border-left: 4px solid #007bff; }
    #brandSummaryCards .border-left-success { border-left: 4px solid #28a745; }
    #brandSummaryCards .border-left-info { border-left: 4px solid #17a2b8; }
    #brandSummaryCards .border-left-warning { border-left: 4px solid #ffc107; }
    #brandSummaryCards .border-left-danger { border-left: 4px solid #dc3545; }
    #brandSummaryCards .border-left-secondary { border-left: 4px solid #6c757d; }
    .modal-xl {
        max-width: 95%;
    }
    @media (min-width: 1200px) {
        .modal-xl {
            max-width: 90%;
        }
    }
    .table th {
        white-space: nowrap;
        font-size: 0.85rem;
    }
    .table td {
        font-size: 0.85rem;
        vertical-align: middle;
    }
</style>

<?php $__env->startPush('script'); ?>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.sale-countdown').forEach(function(countdownElement) {
        const card = countdownElement.closest('.flash-sale-card');
        const endDateString = card.dataset.endDate;
        const endDate = new Date(endDateString);

        function updateCountdown() {
            const now = new Date();
            const diff = endDate - now;

            if (diff <= 0) {
                countdownElement.innerHTML =
                    '<div class="alert alert-danger py-1 mb-0">Sale Ended</div>';
                clearInterval(timer);
                return;
            }

            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((diff % (1000 * 60)) / 1000);

            const items = countdownElement.querySelectorAll('.countdown-item');
            if (items.length >= 4) {
                items[0].querySelector('.countdown-value').textContent = '00';
                items[1].querySelector('.countdown-value').textContent = String(hours).padStart(2, '0');
                items[2].querySelector('.countdown-value').textContent = String(minutes).padStart(2, '0');
                items[3].querySelector('.countdown-value').textContent = String(seconds).padStart(2, '0');
            }
        }

        updateCountdown();
        const timer = setInterval(updateCountdown, 1000);
    });

    document.querySelectorAll('.flash-sale-card .dropdown-toggle').forEach(function(toggle) {
        toggle.addEventListener('click', function(e) {
            e.stopPropagation();
            e.preventDefault();
            const menu = this.nextElementSibling;
            const isOpen = menu.classList.contains('show');

            document.querySelectorAll('.flash-sale-card .dropdown-menu').forEach(function(m) {
                m.classList.remove('show');
            });

            if (!isOpen) {
                menu.classList.add('show');
            }
        });
    });

    document.addEventListener('click', function() {
        document.querySelectorAll('.flash-sale-card .dropdown-menu').forEach(function(m) {
            m.classList.remove('show');
        });
    });
});

// Brand Bookings Modal Logic
$(document).ready(function() {
    if (typeof flatpickr !== 'undefined') {
        flatpickr('.datepicker', {
            dateFormat: 'd-m-Y',
            allowInput: true
        });
    }

    $('#brandBookingsModal').on('show.bs.modal', function () {
        var modal = $(this);
        modal.find('#brandBookingsContent, #brandBookingsError, #brandNoBookings').addClass('d-none');
        modal.find('#brandBookingsLoading').removeClass('d-none');
        modal.find('#brandSummaryCards').empty();
        modal.find('#brandBookingsTableBody').empty();
        modal.find('#filterDealName, #filterCustomerName, #filterBookingId').val('');
        modal.find('#filterStatus, #filterPaymentStatus').val('');
        modal.find('#filterDateFrom, #filterDateTo').val('');

        $.ajax({
            url: '<?php echo e(route(USER_ROUTE_NAME_PREFIX . ".dashboard.flash-sale.brand-bookings-data")); ?>',
            method: 'GET',
            dataType: 'json',
            success: function (res) {
                modal.find('#brandBookingsLoading').addClass('d-none');
                modal.find('#brandBookingsContent').removeClass('d-none');

                if (!res.bookings || res.bookings.length === 0) {
                    modal.find('#brandNoBookings').removeClass('d-none');
                    return;
                }

                var summary = res.summary;
                var cards = [
                    { label: 'Total Deals', value: summary.total_deals, color: 'primary', icon: 'fa-tags' },
                    { label: 'Total Bookings', value: summary.total_bookings, color: 'info', icon: 'fa-shopping-cart' },
                    { label: 'Total Qty Booked', value: summary.total_quantity_booked, color: 'success', icon: 'fa-cubes' },
                    { label: 'Remaining Qty', value: summary.remaining_quantity, color: 'secondary', icon: 'fa-boxes' },
                    { label: 'Total Revenue', value: 'Rs. ' + summary.total_revenue.toFixed(2), color: 'success', icon: 'fa-rupee-sign' },
                    { label: 'Pending', value: summary.pending_bookings, color: 'warning', icon: 'fa-clock' },
                    { label: 'Confirmed', value: summary.confirmed_bookings, color: 'success', icon: 'fa-check-circle' },
                    { label: 'Cancelled', value: summary.cancelled_bookings, color: 'danger', icon: 'fa-times-circle' }
                ];

                $.each(cards, function (i, card) {
                    $('#brandSummaryCards').append(
                        '<div class="col-md-3 col-lg-3 mb-3">' +
                            '<div class="card border-left-' + card.color + ' shadow-sm h-100">' +
                                '<div class="card-body text-center py-3">' +
                                    '<div class="text-' + card.color + ' mb-2">' +
                                        '<i class="fas ' + card.icon + ' fa-lg"></i>' +
                                    '</div>' +
                                    '<h6 class="card-title font-weight-bold mb-1">' + card.value + '</h6>' +
                                    '<small class="text-muted">' + card.label + '</small>' +
                                '</div>' +
                            '</div>' +
                        '</div>'
                    );
                });

                var allBookings = res.bookings;
                renderBrandBookingsTable(allBookings);

                // Store data for filtering
                modal.data('allBookings', allBookings);

                // Bind filter events
                modal.find('#filterDealName, #filterCustomerName, #filterBookingId, #filterStatus, #filterPaymentStatus, #filterDateFrom, #filterDateTo').on('change keyup', function() {
                    filterBrandBookingsTable(modal);
                });

                modal.find('#clearFilters').on('click', function() {
                    modal.find('#filterDealName, #filterCustomerName, #filterBookingId').val('');
                    modal.find('#filterStatus, #filterPaymentStatus').val('');
                    modal.find('#filterDateFrom, #filterDateTo').val('');
                    filterBrandBookingsTable(modal);
                });
            },
            error: function () {
                modal.find('#brandBookingsLoading').addClass('d-none');
                modal.find('#brandBookingsError').removeClass('d-none');
            }
        });
    });

    function renderBrandBookingsTable(bookings) {
        var tbody = $('#brandBookingsTableBody');
        tbody.empty();

        if (bookings.length === 0) {
            $('#brandNoBookings').removeClass('d-none');
            return;
        }
        $('#brandNoBookings').addClass('d-none');

        $.each(bookings, function (i, b) {
            var statusBadge = 'secondary';
            if (b.status === 'Pending') statusBadge = 'warning';
            else if (b.status === 'Confirmed') statusBadge = 'success';
            else if (b.status === 'Cancelled') statusBadge = 'danger';

            var paymentBadge = b.payment_status === 'Paid' ? 'success' : (b.payment_status === 'Unpaid' ? 'danger' : 'secondary');

            var verifyBtn = '';
            if (b.status === 'Pending' || b.status === 'pending') {
                verifyBtn = '<button type="button" class="btn btn-sm btn-warning brand-verify-otp-btn" ' +
                    'data-booking-id="' + b.id + '" ' +
                    'data-flashsale-id="' + b.flash_sale_id + '" ' +
                    'data-level-id="' + b.flash_sale_level_id + '" ' +
                    'data-mobile="' + $('<span>').text(b.phone).html() + '" ' +
                    'data-row-id="' + b.id + '">' +
                    '<i class="fas fa-key mr-1"></i> Verify OTP</button>';
            } else {
                verifyBtn = '<span class="badge badge-' + statusBadge + '"><i class="fas fa-lock mr-1"></i>' + b.status + '</span>';
            }

            tbody.append(
                '<tr>' +
                    '<td>' + (i + 1) + '</td>' +
                    '<td><code>' + $('<span>').text(b.booking_reference).html() + '</code></td>' +
                    '<td>' + $('<span>').text(b.deal_name).html() + '</td>' +
                    '<td>' + $('<span>').text(b.customer_name).html() + '</td>' +
                    '<td>' + $('<span>').text(b.phone).html() + '</td>' +
                    '<td>' + $('<span>').text(b.email).html() + '</td>' +
                    '<td class="text-center">' + b.quantity + '</td>' +
                    '<td class="text-center">' + b.available_quantity + '</td>' +
                    '<td class="text-center">' + b.total_quantity + '</td>' +
                    '<td>Rs. ' + b.booking_amount.toFixed(2) + '</td>' +
                    '<td><span class="badge badge-' + paymentBadge + '">' + $('<span>').text(b.payment_status).html() + '</span></td>' +
                    '<td><span class="badge badge-' + statusBadge + '">' + b.status + '</span></td>' +
                    '<td>' + $('<span>').text(b.booking_date).html() + '</td>' +
                    '<td>' + verifyBtn + '</td>' +
                '</tr>'
            );
        });
    }

    function filterBrandBookingsTable(modal) {
        var dealName = modal.find('#filterDealName').val().toLowerCase();
        var customerName = modal.find('#filterCustomerName').val().toLowerCase();
        var bookingId = modal.find('#filterBookingId').val().toLowerCase();
        var status = modal.find('#filterStatus').val();
        var paymentStatus = modal.find('#filterPaymentStatus').val();
        var dateFrom = modal.find('#filterDateFrom').val();
        var dateTo = modal.find('#filterDateTo').val();

        var allBookings = modal.data('allBookings') || [];

        var filtered = allBookings.filter(function(b) {
            if (dealName && b.deal_name.toLowerCase().indexOf(dealName) === -1) return false;
            if (customerName && b.customer_name.toLowerCase().indexOf(customerName) === -1) return false;
            if (bookingId && b.booking_reference.toLowerCase().indexOf(bookingId) === -1) return false;
            if (status && b.status !== status) return false;
            if (paymentStatus && b.payment_status !== paymentStatus) return false;

            if (dateFrom || dateTo) {
                var bookingDateStr = b.booking_date;
                var parts = bookingDateStr.split(' ');
                var datePart = parts[0];
                var dp = datePart.split('-');
                if (dp.length === 3) {
                    var bookingDate = new Date(dp[2], dp[1] - 1, dp[0]);
                    if (dateFrom) {
                        var fd = dateFrom.split('-');
                        var fromDate = new Date(fd[2], fd[1] - 1, fd[0]);
                        if (bookingDate < fromDate) return false;
                    }
                    if (dateTo) {
                        var td = dateTo.split('-');
                        var toDate = new Date(td[2], td[1] - 1, td[0]);
                        if (bookingDate > toDate) return false;
                    }
                }
            }

            return true;
        });

        renderBrandBookingsTable(filtered);
    }

    // OTP Verify Button handler
    $(document).on('click', '.brand-verify-otp-btn', function() {
        var $btn = $(this);
        var flashsaleId  = $btn.data('flashsale-id');
        var levelId      = $btn.data('level-id');
        var mobile       = $btn.data('mobile');
        var rowId        = $btn.data('row-id');

        // Populate the popup
        $('#brandOtpModal').find('#brandOtpFlashsaleId').val(flashsaleId);
        $('#brandOtpModal').find('#brandOtpLevelId').val(levelId);
        $('#brandOtpModal').find('#brandOtpMobile').val(mobile);
        $('#brandOtpModal').find('#brandOtpRowId').val(rowId);
        $('#brandOtpModal').find('#brandOtpInput').val('');
        $('#brandOtpModal').find('.brand-otp-error').addClass('d-none').text('');
        $('#brandOtpModal').find('.brand-otp-customer-phone').text(mobile);
        $('#brandOtpModal').modal('show');
    });

    // Handle the Verify button inside the OTP popup
    $('#brandOtpVerifyBtn').on('click', function() {
        var otp = $('#brandOtpInput').val().trim();
        if (!otp) {
            $('#brandOtpModal').find('.brand-otp-error').removeClass('d-none').text('Please enter the OTP.');
            return;
        }

        var flashsaleId = $('#brandOtpFlashsaleId').val();
        var levelId     = $('#brandOtpLevelId').val();
        var mobile      = $('#brandOtpMobile').val();

        var $btn = $(this);
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Verifying...');
        $('#brandOtpModal').find('.brand-otp-error').addClass('d-none');

        $.ajax({
            type: 'POST',
            url: '<?php echo e(route(USER_ROUTE_NAME_PREFIX . ".dashboard.flash-sale.verify_booking")); ?>',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                flashsale_id: flashsaleId,
                flash_sale_level_id: levelId,
                mobile_no: mobile,
                otp: otp,
                received_amount: 0
            },
            success: function(result) {
                $btn.prop('disabled', false).html('<i class="fas fa-check-circle mr-1"></i> Verify');
                if (result.status === 200) {
                    $('#brandOtpModal').modal('hide');
                    toastr.success(result.message || 'Booking verified successfully!', 'Success!');
                    // Reload bookings data
                    $('#brandBookingsModal').trigger('show.bs.modal');
                } else {
                    $('#brandOtpModal').find('.brand-otp-error').removeClass('d-none').text(result.message || 'Verification failed.');
                }
            },
            error: function(xhr) {
                $btn.prop('disabled', false).html('<i class="fas fa-check-circle mr-1"></i> Verify');
                var msg = 'Something went wrong. Please try again.';
                if (xhr.responseJSON && xhr.responseJSON.message) { msg = xhr.responseJSON.message; }
                $('#brandOtpModal').find('.brand-otp-error').removeClass('d-none').text(msg);
            }
        });
    });
});
</script>

<!-- OTP Verification Popup Modal -->
<div class="modal fade" id="brandOtpModal" tabindex="-1" role="dialog" aria-labelledby="brandOtpModalLabel" aria-hidden="true" style="z-index: 1060;">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 420px;">
        <div class="modal-content" style="border-radius: 16px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); border: none;">
            <!-- Header -->
            <div class="modal-header" style="background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%); border-radius: 16px 16px 0 0; border: none; padding: 1.25rem 1.5rem;">
                <div class="d-flex align-items-center">
                    <div style="width: 40px; height: 40px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 12px;">
                        <i class="fas fa-shield-alt text-white"></i>
                    </div>
                    <div>
                        <h5 class="modal-title mb-0 text-white" id="brandOtpModalLabel" style="font-weight: 600;">Verify OTP</h5>
                        <small class="text-white" style="opacity: 0.8;">Enter the customer's OTP to confirm booking</small>
                    </div>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 1; font-size: 1.5rem;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Body -->
            <div class="modal-body" style="padding: 1.75rem 1.5rem;">
                <!-- Hidden fields -->
                <input type="hidden" id="brandOtpFlashsaleId">
                <input type="hidden" id="brandOtpLevelId">
                <input type="hidden" id="brandOtpMobile">
                <input type="hidden" id="brandOtpRowId">

                <div class="text-center mb-4">
                    <div style="width: 70px; height: 70px; background: #eff6ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px;">
                        <i class="fas fa-key" style="font-size: 1.75rem; color: #2563eb;"></i>
                    </div>
                    <p class="text-muted mb-0" style="font-size: 0.9rem;">OTP was sent to customer's WhatsApp:</p>
                    <strong class="brand-otp-customer-phone" style="color: #1e40af;"></strong>
                </div>

                <!-- OTP Input -->
                <div class="mb-3">
                    <label for="brandOtpInput" class="form-label" style="font-weight: 600; color: #374151;">Enter OTP</label>
                    <input type="text"
                        id="brandOtpInput"
                        class="form-control text-center"
                        placeholder="Enter OTP here"
                        maxlength="10"
                        autocomplete="off"
                        style="font-size: 1.4rem; letter-spacing: 6px; font-weight: 700; border: 2px solid #d1d5db; border-radius: 10px; padding: 12px; transition: border-color 0.2s;"
                        onfocus="this.style.borderColor='#2563eb'"
                        onblur="this.style.borderColor='#d1d5db'">
                </div>

                <!-- Error message -->
                <div class="alert alert-danger brand-otp-error d-none" style="border-radius: 8px; font-size: 0.875rem; padding: 10px 14px;">
                    <i class="fas fa-exclamation-circle mr-1"></i>
                    <span></span>
                </div>
            </div>

            <!-- Footer -->
            <div class="modal-footer" style="border: none; padding: 0 1.5rem 1.5rem; gap: 10px;">
                <button type="button" class="btn btn-outline-secondary" data-dismiss="modal" style="border-radius: 8px; font-weight: 500; flex: 1; padding: 10px;">
                    <i class="fas fa-times mr-1"></i> Cancel
                </button>
                <button type="button" id="brandOtpVerifyBtn" class="btn btn-primary" style="border-radius: 8px; font-weight: 600; flex: 2; padding: 10px; background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%); border: none;">
                    <i class="fas fa-check-circle mr-1"></i> Verify
                </button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('user.layouts.layout', ['visible' => true], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Hp\Desktop\Brandingwall\well-known (1)\resources\views/user/brand/brandflashsale.blade.php ENDPATH**/ ?>