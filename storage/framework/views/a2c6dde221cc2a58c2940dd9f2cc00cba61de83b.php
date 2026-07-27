<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h2><?php echo e(isset($flashsale) ? 'Edit' : 'Create'); ?> Flash Sale</h2>
            <a href="<?php echo e(route('admin.flashsales.index')); ?>" class="btn btn-secondary">Back to List</a>
        </div>
        
        <form action="<?php echo e(isset($flashsale) ? route('admin.flashsales.update', $flashsale) : route('admin.flashsales.store')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php if(isset($flashsale)): ?>
                <?php echo method_field('PUT'); ?>
            <?php endif; ?>

            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="title" class="form-label">Title *</label>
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
                            <label for="locations" class="form-label">Target Locations *</label>
                            <select name="locations[]" id="locations" class="form-select select2-multiple rounded-3" multiple required>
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
                        
                        <div class="row">
                            <div class="col-md-12">
    <div class="mb-3">
        <label for="company_id" class="form-label">Company *</label>
        <select class="form-select <?php $__errorArgs = ['company_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="company_id" name="company_id" required>
            <option value="">Select Company</option>
            <?php $__currentLoopData = $companyList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $companyId => $companyName): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($companyId); ?>" 
                    <?php echo e((old('company_id', isset($flashsale) ? $flashsale->user_id : '') == $companyId) ? 'selected' : ''); ?>>
                    <?php echo e($companyName); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['company_id'];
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
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="scheduler_type" class="form-label">Schedule Type *</label>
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
                                    <label for="start_date" class="form-label">Start Date *</label>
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
                                    <label for="end_date" class="form-label">End Date *</label>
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

                            <div class="col-md-6">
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
                                           value="<?php echo e(old('additional_order_price', isset($flashsale) ? $flashsale->additional_order_price : '')); ?>" >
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
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="offer_start_time" class="form-label">Offer Start Time *</label>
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
                            <label for="offer_end_time" class="form-label">Offer End Time *</label>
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

                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Pickup Location *</label>
                            <textarea class="form-control" name="pickup_location" style="height: 159px;" required><?php echo e(old('pickup_location', $flashsale->pickup_location ?? '')); ?></textarea>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Description *</label>
                            <textarea class="form-control" name="description" style="height: 159px;" required><?php echo e(old('description', $flashsale->description ?? '')); ?></textarea>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Terms & Conditions *</label>
                            <textarea class="form-control" name="terms_conditions" style="height: 159px;" required><?php echo e(old('terms_conditions', $flashsale->terms_conditions ?? '')); ?></textarea>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Instructions for use *</label>
                            <textarea class="form-control" name="instructions" style="height: 159px;" required><?php echo e(old('instructions', $flashsale->instructions ?? '')); ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="location_map" class="form-label">Location Map *</label>
                            <input type="text" class="form-control <?php $__errorArgs = ['location_map'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="location_map" name="location_map" value="<?php echo e(old('location_map', $flashsale->location_map ?? '')); ?>" required>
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
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="phone_number" class="form-label">Mobile Number *</label>
                            <input type="text" class="form-control <?php $__errorArgs = ['phone_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="phone_number" name="phone_number" value="<?php echo e(old('phone_number', $flashsale->phone_number ?? '')); ?>" required>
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

                <div class="row">
                    <div class="col-md-6">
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
                                <div class="mt-2">
                                    <img src="<?php echo e(asset($flashsale->offer_banner)); ?>" alt="Offer Banner" style="max-height: 150px;">
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <hr>
                
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4>Levels & Pricing</h4>
                        <button type="button" class="btn btn-sm btn-primary" id="add-level-btn">
                            <i class="fas fa-plus"></i> Add Level
                        </button>
                    </div>
                    
                    <div id="levels-container">
                        <?php
                            $oldLevels = old('levels', []);
                            $existingLevels = isset($flashsale) ? $flashsale->levels->toArray() : [];
                            $levelsToDisplay = !empty($oldLevels) ? $oldLevels : $existingLevels;
                        ?>

                        <?php $__currentLoopData = $levelsToDisplay; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $level): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="level-card card mb-3">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-2">
                                            <div class="mb-3">
                                                <label class="form-label">Level Name *</label>
                                                <input type="text" class="form-control" 
                                                       name="levels[<?php echo e($index); ?>][name]" 
                                                       value="<?php echo e($level['name'] ?? ''); ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="mb-3">
                                                <label class="form-label">Order *</label>
                                                <input type="number" class="form-control" 
                                                       name="levels[<?php echo e($index); ?>][level_order]" 
                                                       value="<?php echo e($level['level_order'] ?? $index + 1); ?>" min="1" required>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="mb-3">
                                                <label class="form-label">Actual Price *</label>
                                                <input type="number" step="0.01" class="form-control actual-price-input" 
                                                       name="levels[<?php echo e($index); ?>][actual_price]" 
                                                       value="<?php echo e($level['actual_price'] ?? ''); ?>" min="0" required>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="mb-3">
                                                <label class="form-label">Discount Type *</label>
                                                <select class="form-select discount-type-select" name="levels[<?php echo e($index); ?>][discount_type]" required>
                                                    <option value="percentage" <?php echo e(($level['discount_type'] ?? 'percentage') == 'percentage' ? 'selected' : ''); ?>>Percentage</option>
                                                    <option value="fixed" <?php echo e(($level['discount_type'] ?? '') == 'fixed' ? 'selected' : ''); ?>>Fixed Amount</option>
                                                    <option value="combo" <?php echo e(($level['discount_type'] ?? '') == 'combo' ? 'selected' : ''); ?>>Combo Offer</option>
                                                    <option value="no_price" <?php echo e(($level['discount_type'] ?? '') == 'no_price' ? 'selected' : ''); ?>>No Price Offer</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-2 offer-text-field" style="display: none;">
                                            <div class="mb-3">
                                                <label class="form-label">Offer Title *</label>
                                                <input type="text" class="form-control offer-text-input" 
                                                       name="levels[<?php echo e($index); ?>][offer_text]" 
                                                       value="<?php echo e($level['offer_text'] ?? ''); ?>" placeholder="Enter Offer Title (e.g. Free Hair Spa)">
                                            </div>
                                        </div>
                                        <div class="col-md-2 price-range-field" style="display: none;">
                                            <div class="mb-3">
                                                <label class="form-label">Price Range *</label>
                                                <input type="text" class="form-control price-range-input" 
                                                       name="levels[<?php echo e($index); ?>][price_range]" 
                                                       value="<?php echo e($level['price_range'] ?? ''); ?>" placeholder="Enter Price Range (e.g. ₹500 - ₹1,000)">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="mb-3">
                                                <label class="form-label">Discount *</label>
                                                <input type="number" step="0.01" class="form-control discount-input" 
                                                       name="levels[<?php echo e($index); ?>][discount]" 
                                                       value="<?php echo e($level['discount'] ?? ''); ?>" min="0" required>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="mb-3">
                                                <label class="form-label">Offer Price *</label>
                                                <input type="number" step="0.01" class="form-control offer-price-input" 
                                                       name="levels[<?php echo e($index); ?>][offer_price]" 
                                                       value="<?php echo e($level['offer_price'] ?? ''); ?>" min="0" readonly required>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="mb-3">
                                                <label class="form-label">Total Slots *</label>
                                                <input type="number" class="form-control" 
                                                       name="levels[<?php echo e($index); ?>][total_slots]" 
                                                       value="<?php echo e($level['total_slots'] ?? ''); ?>" min="1" required>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="mb-3">
                                                <label class="form-label">Status</label>
                                                <select class="form-select" name="levels[<?php echo e($index); ?>][is_active]">
                                                    <option value="1" <?php echo e(($level['is_active'] ?? true) ? 'selected' : ''); ?>>Active</option>
                                                    <option value="0" <?php echo e(!($level['is_active'] ?? true) ? 'selected' : ''); ?>>Inactive</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-1 d-flex align-items-end">
                                            <button type="button" class="btn btn-sm btn-danger remove-level-btn">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
            
            <div class="card-footer text-end">
                <button type="submit" class="btn btn-primary">Save Flash Sale</button>
                <a href="<?php echo e(route('admin.flashsales.index')); ?>" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    function toggleLevelFields(levelCard) {
        const discountTypeSelect = levelCard.querySelector('.discount-type-select') || levelCard.querySelector('select[name*="[discount_type]"]');
        if (!discountTypeSelect) return;
        const discountType = discountTypeSelect.value;
        
        const actualPriceInput = levelCard.querySelector('.actual-price-input') || levelCard.querySelector('input[name*="[actual_price]"]');
        const discountInput = levelCard.querySelector('.discount-input') || levelCard.querySelector('input[name*="[discount]"]');
        const offerPriceInput = levelCard.querySelector('.offer-price-input') || levelCard.querySelector('input[name*="[offer_price]"]');
        const offerTextInput = levelCard.querySelector('.offer-text-input') || levelCard.querySelector('input[name*="[offer_text]"]');
        const priceRangeInput = levelCard.querySelector('.price-range-input') || levelCard.querySelector('input[name*="[price_range]"]');
        
        const actualCol = actualPriceInput ? actualPriceInput.closest('.col-md-2') : null;
        const discountCol = discountInput ? discountInput.closest('.col-md-2') : null;
        const offerCol = offerPriceInput ? offerPriceInput.closest('.col-md-2') : null;
        const offerTextCol = offerTextInput ? offerTextInput.closest('.offer-text-field') : null;
        const priceRangeCol = priceRangeInput ? priceRangeInput.closest('.price-range-field') : null;
        
        if (discountType === 'no_price') {
            if (actualCol) actualCol.style.display = 'none';
            if (discountCol) discountCol.style.display = 'none';
            if (offerCol) offerCol.style.display = 'none';
            if (offerTextCol) offerTextCol.style.display = '';
            if (priceRangeCol) priceRangeCol.style.display = '';
            if (actualPriceInput) { actualPriceInput.removeAttribute('required'); actualPriceInput.disabled = true; actualPriceInput.value = '0'; }
            if (discountInput) { discountInput.removeAttribute('required'); discountInput.disabled = true; discountInput.value = '0'; }
            if (offerPriceInput) { offerPriceInput.removeAttribute('required'); offerPriceInput.disabled = true; offerPriceInput.value = '0'; }
            if (offerTextInput) { offerTextInput.disabled = false; offerTextInput.setAttribute('required', 'required'); }
            if (priceRangeInput) { priceRangeInput.disabled = false; priceRangeInput.setAttribute('required', 'required'); }
        } else if (discountType === 'combo') {
            if (actualCol) actualCol.style.display = '';
            if (discountCol) discountCol.style.display = 'none';
            if (offerCol) offerCol.style.display = '';
            if (offerTextCol) offerTextCol.style.display = '';
            if (priceRangeCol) priceRangeCol.style.display = 'none';
            
            if (actualPriceInput) { actualPriceInput.setAttribute('required', 'required'); actualPriceInput.disabled = false; }
            if (discountInput) { discountInput.removeAttribute('required'); discountInput.disabled = true; discountInput.value = '0'; }
            if (offerPriceInput) {
                offerPriceInput.setAttribute('required', 'required');
                offerPriceInput.disabled = false;
                offerPriceInput.removeAttribute('readonly');
            }
            if (offerTextInput) { offerTextInput.disabled = false; offerTextInput.setAttribute('required', 'required'); }
            if (priceRangeInput) { priceRangeInput.disabled = true; priceRangeInput.removeAttribute('required'); }
        } else {
            if (actualCol) actualCol.style.display = '';
            if (discountCol) discountCol.style.display = '';
            if (offerCol) offerCol.style.display = '';
            if (offerTextCol) offerTextCol.style.display = 'none';
            if (priceRangeCol) priceRangeCol.style.display = 'none';
            
            if (actualPriceInput) { actualPriceInput.setAttribute('required', 'required'); actualPriceInput.disabled = false; }
            if (discountInput) { discountInput.setAttribute('required', 'required'); discountInput.disabled = false; }
            if (offerPriceInput) {
                offerPriceInput.setAttribute('required', 'required');
                offerPriceInput.disabled = false;
                offerPriceInput.setAttribute('readonly', 'readonly');
            }
            if (offerTextInput) { offerTextInput.disabled = true; offerTextInput.removeAttribute('required'); }
            if (priceRangeInput) { priceRangeInput.disabled = true; priceRangeInput.removeAttribute('required'); }
            
            // Recalculate
            const actualPrice = parseFloat(actualPriceInput.value) || 0;
            const discount = parseFloat(discountInput.value) || 0;
            let offerPrice = actualPrice;
            if (discountType === 'percentage') {
                offerPrice = actualPrice - (actualPrice * discount / 100);
            } else if (discountType === 'fixed') {
                offerPrice = actualPrice - discount;
            }
            offerPrice = Math.max(0, offerPrice);
            offerPriceInput.value = offerPrice.toFixed(2);
        }
    }

    document.getElementById('add-level-btn').addEventListener('click', function() {
        const container = document.getElementById('levels-container');
        const levelCount = container.querySelectorAll('.level-card').length;
        const newIndex = levelCount;

        const levelCard = document.createElement('div');
        levelCard.className = 'level-card card mb-3';
        levelCard.innerHTML = `
            <div class="card-body">
                <div class="row">
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label class="form-label">Level Name *</label>
                            <input type="text" class="form-control" name="levels[${newIndex}][name]" required>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label class="form-label">Order *</label>
                            <input type="number" class="form-control" name="levels[${newIndex}][level_order]" min="1" value="${newIndex + 1}" required>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label class="form-label actual-price-label">Actual Price *</label>
                            <input type="number" step="0.01" class="form-control actual-price-input" name="levels[${newIndex}][actual_price]" min="0" required>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label class="form-label">Discount Type *</label>
                            <select class="form-select discount-type-select" name="levels[${newIndex}][discount_type]" required>
                                <option value="percentage" selected>Percentage</option>
                                <option value="fixed">Fixed Amount</option>
                                <option value="combo">Combo Offer</option>
                                <option value="no_price">No Price Offer</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2 offer-text-field" style="display: none;">
                        <div class="mb-3">
                            <label class="form-label">Offer Title *</label>
                            <input type="text" class="form-control offer-text-input" name="levels[${newIndex}][offer_text]" placeholder="Enter Offer Title (e.g. Free Hair Spa)">
                        </div>
                    </div>
                    <div class="col-md-2 price-range-field" style="display: none;">
                        <div class="mb-3">
                            <label class="form-label">Price Range *</label>
                            <input type="text" class="form-control price-range-input" name="levels[${newIndex}][price_range]" placeholder="Enter Price Range (e.g. ₹500 - ₹1,000)">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label class="form-label">Discount *</label>
                            <input type="number" step="0.01" class="form-control discount-input" name="levels[${newIndex}][discount]" min="0" required>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label class="form-label">Offer Price *</label>
                            <input type="number" step="0.01" class="form-control offer-price-input" name="levels[${newIndex}][offer_price]" min="0" readonly required>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label class="form-label">Total Slots *</label>
                            <input type="number" class="form-control" name="levels[${newIndex}][total_slots]" min="1" required>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="levels[${newIndex}][is_active]">
                                <option value="1" selected>Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <button type="button" class="btn btn-sm btn-danger remove-level-btn"><i class="fas fa-trash"></i></button>
                    </div>
                </div>
            </div>
        `;
        container.appendChild(levelCard);
        setupLevelPriceCalculation(levelCard);
        toggleLevelFields(levelCard);
    });

    document.querySelectorAll('.level-card').forEach(levelCard => {
        setupLevelPriceCalculation(levelCard);
        toggleLevelFields(levelCard);
    });

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-level-btn') || e.target.closest('.remove-level-btn')) {
            const levelCard = e.target.closest('.level-card');
            if (levelCard) {
                levelCard.remove();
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

    function setupLevelPriceCalculation(levelCard) {
        const actualPriceInput = levelCard.querySelector('.actual-price-input');
        const discountTypeSelect = levelCard.querySelector('.discount-type-select');
        const discountInput = levelCard.querySelector('.discount-input');
        const offerPriceInput = levelCard.querySelector('.offer-price-input');

        function calculateOfferPrice() {
            const actualPrice = parseFloat(actualPriceInput.value) || 0;
            const discount = parseFloat(discountInput.value) || 0;
            const type = discountTypeSelect.value;

            if (type === 'no_price' || type === 'combo') return;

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

        [actualPriceInput, discountInput].forEach(element => {
            if (element) {
                element.addEventListener('change', calculateOfferPrice);
                element.addEventListener('input', calculateOfferPrice);
            }
        });

        if (discountTypeSelect) {
            discountTypeSelect.addEventListener('change', function() {
                toggleLevelFields(levelCard);
            });
        }
    }
});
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
<?php $__env->stopPush(); ?>

<?php $__env->startPush('styles'); ?>
<style>
.level-card {
    position: relative;
}
.remove-level-btn {
    margin-bottom: 0.5rem;
}
</style>
<?php $__env->stopPush(); ?><?php /**PATH C:\Users\Hp\Desktop\Brandingwall\well-known (1)\resources\views/admin/flashsales/form.blade.php ENDPATH**/ ?>