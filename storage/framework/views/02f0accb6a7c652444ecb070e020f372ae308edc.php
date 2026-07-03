<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<!-- Before closing body -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('.select2-multiple').select2({
            theme: 'bootstrap-5',
            placeholder: 'Search and select locations',
            allowClear: true,
            width: '100%',
            closeOnSelect: false // Keep dropdown open after selection
        });
    });
</script>
<?php $__env->startSection('content'); ?>
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
<div class="container-fluid">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3">
            <h4 class="mb-0"><i class="fas fa-bolt me-2"></i><?php echo e(isset($flashsale) ? 'Edit' : 'Create'); ?> Flash Sale</h4>
            <a href="<?php echo e(route('user.dashboard.flash-sale.index')); ?>" class="btn btn-light btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Back to List
            </a>
        </div>
        
        <form action="<?php echo e(isset($flashsale) ? route('user.dashboard.flash-sale.update', $flashsale) : route('user.dashboard.flash-sale.store')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php if(isset($flashsale)): ?>
                <?php echo method_field('PUT'); ?>
            <?php endif; ?>

            <div class="card-body">
                <!-- Basic Information Section -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card mb-4 border-0 shadow-sm">
                            <div class="card-header bg-light">
                                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Basic Information</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                           id="title" name="title" value="<?php echo e(old('title', $flashsale->title ?? '')); ?>" required>
                                    <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="locations" class="form-label">Target Locations <span class="text-danger">*</span></label>
                                    <select name="locations[]" id="locations" class="form-select select2-multiple" multiple required>
                                        <?php $__currentLoopData = $areas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php
                                                $currentLocations = isset($flashsale) 
                                                    ? (is_array($flashsale->locations) 
                                                        ? $flashsale->locations 
                                                        : json_decode($flashsale->locations, true)) ?? []
                                                    : [];
                                            ?>
                                            <option value="<?php echo e($value->zone_name); ?>" 
                                                <?php echo e(in_array($value->zone_name, old('locations', $currentLocations)) ? 'selected' : ''); ?>>
                                                <?php echo e($value->zone_name); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                   
                                    <?php $__errorArgs = ['locations'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="text-danger small mt-1"><?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                                 
                                <div class="mb-3">
                                    <label for="offer_banner" class="form-label">Offer Banner</label>
                                    <input type="file" class="form-control <?php $__errorArgs = ['offer_banner'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                        id="offer_banner" name="offer_banner" accept="image/*">
                                    <?php $__errorArgs = ['offer_banner'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                   
                                    <?php if(isset($flashsale) && $flashsale->offer_banner): ?>
                                        <div class="mt-3 text-center">
                                            <img src="<?php echo e(asset($flashsale->offer_banner)); ?>" alt="Current Banner" class="img-thumbnail" style="max-height: 150px;">
                                            <p class="small text-muted mt-1">Current Banner</p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card mb-4 border-0 shadow-sm">
                            <div class="card-header bg-light">
                                <h5 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Schedule Settings</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="scheduler_type" class="form-label">Schedule Type <span class="text-danger">*</span></label>
                                            <select class="form-select <?php $__errorArgs = ['scheduler_type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                                    id="scheduler_type" name="scheduler_type" required>
                                                <option value="daily" <?php echo e((old('scheduler_type', $flashsale->scheduler_type ?? '') == 'daily' ? 'selected' : '')); ?>>Daily</option>
                                                <option value="weekly" <?php echo e((old('scheduler_type', $flashsale->scheduler_type ?? '') == 'weekly' ? 'selected' : '')); ?>>Weekly</option>
                                                <option value="monthly" <?php echo e((old('scheduler_type', $flashsale->scheduler_type ?? '') == 'monthly' ? 'selected' : '')); ?>>Monthly</option>
                                            </select>
                                            <?php $__errorArgs = ['scheduler_type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Status</label>
                                        <select class="form-select" name="is_active">
                                            <option value="1" <?php echo e(old('is_active', isset($flashsale) ? $flashsale->is_active : false) ? 'selected' : ''); ?>>Active</option>
                                            <option value="0" <?php echo e(!old('is_active', isset($flashsale) ? $flashsale->is_active : false) ? 'selected' : ''); ?>>Inactive</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="start_date" class="form-label">Start Date <span class="text-danger">*</span></label>
                                            <input type="datetime-local" class="form-control <?php $__errorArgs = ['start_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                                   id="start_date" name="start_date" 
                                                   value="<?php echo e(old('start_date', isset($flashsale) ? $flashsale->start_date->format('Y-m-d\TH:i') : '')); ?>" required>
                                            <?php $__errorArgs = ['start_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="end_date" class="form-label">End Date <span class="text-danger">*</span></label>
                                            <input type="datetime-local" class="form-control <?php $__errorArgs = ['end_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                                   id="end_date" name="end_date" 
                                                   value="<?php echo e(old('end_date', isset($flashsale) ? $flashsale->end_date->format('Y-m-d\TH:i') : '')); ?>" required>
                                            <?php $__errorArgs = ['end_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>   
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="offer_start_time" class="form-label">Offer Start Time <span class="text-danger">*</span></label>
                                            <input type="time" class="form-control <?php $__errorArgs = ['offer_start_time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                                name="offer_start_time" 
                                                value="<?php echo e(old('offer_start_time', isset($flashsale) ? $flashsale->offer_start_time : '')); ?>" 
                                                step="60" required>
                                            <?php $__errorArgs = ['offer_start_time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="offer_end_time" class="form-label">Offer End Time <span class="text-danger">*</span></label>
                                            <input type="time" class="form-control <?php $__errorArgs = ['offer_end_time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                                name="offer_end_time" 
                                                value="<?php echo e(old('offer_end_time', isset($flashsale) ? $flashsale->offer_end_time : '')); ?>" 
                                                step="60" required>
                                            <?php $__errorArgs = ['offer_end_time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>   
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="additional_order_price" class="form-label">Additional Order Price</label>
                                    <input type="number" class="form-control <?php $__errorArgs = ['additional_order_price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                           id="additional_order_price" name="additional_order_price" 
                                           value="<?php echo e(old('additional_order_price', isset($flashsale) ? $flashsale->additional_order_price : '')); ?>">
                                    <?php $__errorArgs = ['additional_order_price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                                
                            <div class="mb-3">
                                <label for="title" class="form-label">Location Map *</label>
                                <input type="text" class="form-control <?php $__errorArgs = ['location_map'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                        id="title" name="location_map" value="<?php echo e(old('location_map', $flashsale->location_map ?? '')); ?>" >
                                <?php $__errorArgs = ['location_map'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="mb-3">
                                <label for="title" class="form-label">Mobile Number *</label>
                                <input type="text" class="form-control <?php $__errorArgs = ['phone_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                        id="title" name="phone_number" value="<?php echo e(old('phone_number', $flashsale->phone_number ?? '')); ?>" required>
                                <?php $__errorArgs = ['phone_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Text Content Section -->
                <div class="card mb-4 border-0 shadow-sm">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="fas fa-align-left me-2"></i>Content Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Pickup Location <span class="text-danger">*</span></label>
                                    <textarea class="form-control" 
                                            name="pickup_location" rows="3"
                                            required><?php echo e(old('pickup_location', $flashsale->pickup_location ?? '')); ?></textarea>
                                </div>
                            </div>
                            
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Description <span class="text-danger">*</span></label>
                                    <textarea class="form-control" 
                                            name="description" rows="3"
                                            required><?php echo e(old('description', $flashsale->description ?? '')); ?></textarea>
                                </div>
                            </div>
                            
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Terms & Conditions <span class="text-danger">*</span></label>
                                    <textarea class="form-control" 
                                            name="terms_conditions" rows="3"
                                            required><?php echo e(old('terms_conditions', $flashsale->terms_conditions ?? '')); ?></textarea>
                                </div>
                            </div>
                            
                            <div class="col-md-12">
                                <div class="mb-0">
                                    <label class="form-label">Instructions for Use <span class="text-danger">*</span></label>
                                    <textarea class="form-control" 
                                            name="instructions" rows="3"
                                            required><?php echo e(old('instructions', $flashsale->instructions ?? '')); ?></textarea>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                
                <!-- Levels Management Section -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-layer-group me-2"></i>Pricing Levels</h5>
                        <button type="button" class="btn btn-sm btn-primary" id="add-level-btn">
                            <i class="fas fa-plus me-1"></i> Add Level
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="levels-container">
                            <?php
                                $oldLevels = old('levels', []);
                                $existingLevels = isset($flashsale) ? $flashsale->levels->toArray() : [];
                                $levelsToDisplay = !empty($oldLevels) ? $oldLevels : $existingLevels;
                            ?>

                            <?php $__currentLoopData = $levelsToDisplay; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $level): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="level-card card mb-3 border">
                                    <div class="card-body">
                                        <div class="row g-3">
                                            <div class="col-md-2">
                                                <div class="mb-0">
                                                    <label class="form-label small">Level Name <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control form-control-sm" 
                                                        name="levels[<?php echo e($index); ?>][name]" 
                                                        value="<?php echo e($level['name'] ?? ''); ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-1">
                                                <div class="mb-0">
                                                    <label class="form-label small">Order <span class="text-danger">*</span></label>
                                                    <input type="number" class="form-control form-control-sm" 
                                                        name="levels[<?php echo e($index); ?>][level_order]" 
                                                        value="<?php echo e($level['level_order'] ?? $index + 1); ?>" min="1" required>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="mb-0">
                                                    <label class="form-label small">Actual Price <span class="text-danger">*</span></label>
                                                    <input type="number" step="0.01" class="form-control form-control-sm actual-price-input" 
                                                        name="levels[<?php echo e($index); ?>][actual_price]" 
                                                        value="<?php echo e($level['actual_price'] ?? ''); ?>" min="0" required>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="mb-0">
                                                    <label class="form-label small">Discount Type <span class="text-danger">*</span></label>
                                                    <select class="form-select form-select-sm discount-type-select" name="levels[<?php echo e($index); ?>][discount_type]" required>
                                                        <option value="percentage" <?php echo e(($level['discount_type'] ?? 'percentage') == 'percentage' ? 'selected' : ''); ?>>Percentage</option>
                                                        <option value="fixed" <?php echo e(($level['discount_type'] ?? '') == 'fixed' ? 'selected' : ''); ?>>Fixed</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-1">
                                                <div class="mb-0">
                                                    <label class="form-label small">Discount <span class="text-danger">*</span></label>
                                                    <input type="number" step="0.01" class="form-control form-control-sm discount-input" 
                                                        name="levels[<?php echo e($index); ?>][discount]" 
                                                        value="<?php echo e($level['discount'] ?? ''); ?>" min="0" required>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="mb-0">
                                                    <label class="form-label small">Offer Price <span class="text-danger">*</span></label>
                                                    <input type="number" step="0.01" class="form-control form-control-sm offer-price-input" 
                                                        name="levels[<?php echo e($index); ?>][offer_price]" 
                                                        value="<?php echo e($level['offer_price'] ?? ''); ?>" min="0" readonly required>
                                                </div>
                                            </div>
                                            <div class="col-md-1">
                                                <div class="mb-0">
                                                    <label class="form-label small">Total Slots <span class="text-danger">*</span></label>
                                                    <input type="number" class="form-control form-control-sm" 
                                                        name="levels[<?php echo e($index); ?>][total_slots]" 
                                                        value="<?php echo e($level['total_slots'] ?? ''); ?>" min="1" required>
                                                </div>
                                            </div>
                                            <div class="col-md-1">
                                                <div class="mb-0">
                                                    <label class="form-label small">Status</label>
                                                    <select class="form-select form-select-sm" name="levels[<?php echo e($index); ?>][is_active]">
                                                        <option value="1" <?php echo e(($level['is_active'] ?? true) ? 'selected' : ''); ?>>Active</option>
                                                        <option value="0" <?php echo e(!($level['is_active'] ?? true) ? 'selected' : ''); ?>>Inactive</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-1 d-flex align-items-end">
                                                <button type="button" class="btn btn-sm btn-outline-danger remove-level-btn w-100">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card-footer bg-light text-end py-3">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fas fa-save me-2"></i>Save Flash Sale
                </button>
                <a href="<?php echo e(route('user.dashboard.flash-sale.index')); ?>" class="btn btn-outline-secondary px-4">
                    <i class="fas fa-times me-2"></i>Cancel
                </a>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .card-header {
        border-radius: 0.375rem 0.375rem 0 0 !important;
    }
    .level-card {
        transition: all 0.3s ease;
    }
    .level-card:hover {
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }
    .form-label small {
        font-size: 0.75rem;
        font-weight: 500;
    }
    .select2-container--bootstrap-5 .select2-selection {
        min-height: 38px;
    }
    .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__rendered {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
    }
</style>
<?php $__env->stopPush(); ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add new level
    document.getElementById('add-level-btn').addEventListener('click', function() {
        const container = document.getElementById('levels-container');
        const levelCount = container.querySelectorAll('.level-card').length;
        const newIndex = levelCount;

        const levelCard = document.createElement('div');
        levelCard.className = 'level-card card mb-3 border';
        levelCard.innerHTML = `
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-2">
                        <div class="mb-0">
                            <label class="form-label small">Level Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" 
                                   name="levels[${newIndex}][name]" required>
                        </div>
                    </div>
                    <div class="col-md-1">
                        <div class="mb-0">
                            <label class="form-label small">Order <span class="text-danger">*</span></label>
                            <input type="number" class="form-control form-control-sm" 
                                   name="levels[${newIndex}][level_order]" min="1" value="${newIndex + 1}" required>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-0">
                            <label class="form-label small">Actual Price <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control form-control-sm actual-price-input" 
                                   name="levels[${newIndex}][actual_price]" min="0" required>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-0">
                            <label class="form-label small">Discount Type <span class="text-danger">*</span></label>
                            <select class="form-select form-select-sm discount-type-select" name="levels[${newIndex}][discount_type]" required>
                                <option value="percentage" selected>Percentage</option>
                                <option value="fixed">Fixed</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-1">
                        <div class="mb-0">
                            <label class="form-label small">Discount <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control form-control-sm discount-input" 
                                   name="levels[${newIndex}][discount]" min="0" required>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-0">
                            <label class="form-label small">Offer Price <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control form-control-sm offer-price-input" 
                                   name="levels[${newIndex}][offer_price]" min="0" readonly required>
                        </div>
                    </div>
                    <div class="col-md-1">
                        <div class="mb-0">
                            <label class="form-label small">Total Slots <span class="text-danger">*</span></label>
                            <input type="number" class="form-control form-control-sm" 
                                   name="levels[${newIndex}][total_slots]" min="1" required>
                        </div>
                    </div>
                    <div class="col-md-1">
                        <div class="mb-0">
                            <label class="form-label small">Status</label>
                            <select class="form-select form-select-sm" name="levels[${newIndex}][is_active]">
                                <option value="1" selected>Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <button type="button" class="btn btn-sm btn-outline-danger remove-level-btn w-100">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;

        container.appendChild(levelCard);
        setupLevelPriceCalculation(levelCard);
    });

    // Setup price calculation for existing levels
    document.querySelectorAll('.level-card').forEach(levelCard => {
        setupLevelPriceCalculation(levelCard);
    });

    // Remove level
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-level-btn') || e.target.closest('.remove-level-btn')) {
            const levelCard = e.target.closest('.level-card');
            if (levelCard) {
                levelCard.remove();
                // Re-index remaining levels
                const container = document.getElementById('levels-container');
                container.querySelectorAll('.level-card').forEach((card, index) => {
                    card.querySelectorAll('[name^="levels["]').forEach(input => {
                        const name = input.getAttribute('name');
                        input.setAttribute('name', name.replace(/levels\[\d+\]/, `levels[${index}]`));
                    });
                });
            }
        }
    });
});

function setupLevelPriceCalculation(levelCard) {
    const actualPriceInput = levelCard.querySelector('.actual-price-input') || levelCard.querySelector('input[name*="[actual_price]"]');
    const discountTypeSelect = levelCard.querySelector('.discount-type-select') || levelCard.querySelector('select[name*="[discount_type]"]');
    const discountInput = levelCard.querySelector('.discount-input') || levelCard.querySelector('input[name*="[discount]"]');
    const offerPriceInput = levelCard.querySelector('.offer-price-input') || levelCard.querySelector('input[name*="[offer_price]"]');

    function calculateOfferPrice() {
        const actualPrice = parseFloat(actualPriceInput.value) || 0;
        const discount = parseFloat(discountInput.value) || 0;
        const type = discountTypeSelect.value;

        let offerPrice = actualPrice;

        if (type === 'percentage') {
            offerPrice = actualPrice - (actualPrice * discount / 100);
            if (discount > 100) {
                discountInput.value = 100;
                offerPrice = 0;
            }
        } else if (type === 'fixed') {
            offerPrice = actualPrice - discount;
            if (discount > actualPrice) {
                discountInput.value = actualPrice;
                offerPrice = 0;
            }
        }

        offerPrice = Math.max(0, offerPrice);
        offerPriceInput.value = offerPrice.toFixed(2);
    }

    [actualPriceInput, discountTypeSelect, discountInput].forEach(element => {
        element.addEventListener('change', calculateOfferPrice);
        element.addEventListener('input', calculateOfferPrice);
    });

    // Calculate on page load if values exist
    if (actualPriceInput.value && discountInput.value) {
        calculateOfferPrice();
    }
}
</script>
<script>
$(document).ready(function() {
    $('#locations').select2({
        maximumSelectionLength: 20,
        placeholder: "Select up to 20 areas",
        language: {
            maximumSelected: function (args) {
                return "You can only select " + args.maximum + " areas";
            }
        }
    });
});
</script>
<?php echo $__env->make('user.layouts.layout', ['visible' => true], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Hp\Desktop\Brandingwall\well-known (1)\resources\views/user/dashboard/flash-sale/form.blade.php ENDPATH**/ ?>