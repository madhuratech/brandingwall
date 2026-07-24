<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h2>{{ isset($flashsale) ? 'Edit' : 'Create' }} Flash Sale</h2>
            <a href="{{ route('admin.flashsales.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
        
        <form action="{{ isset($flashsale) ? route('admin.flashsales.update', $flashsale) : route('admin.flashsales.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($flashsale))
                @method('PUT')
            @endif

            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="title" class="form-label">Title *</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                   id="title" name="title" value="{{ old('title', $flashsale->title ?? '') }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="locations" class="form-label">Target Locations *</label>
                            <select name="locations[]" id="locations" class="form-select select2-multiple rounded-3" multiple required>
                                @foreach($areas as $value)
                                    @php
                                        $currentLocations = isset($flashsale) 
                                            ? (is_array($flashsale->locations) 
                                                ? $flashsale->locations 
                                                : json_decode($flashsale->locations, true)) ?? []
                                            : [];
                                    @endphp
                                    <option value="{{ $value->zone_name }}" 
                                        {{ in_array($value->zone_name, old('locations', $currentLocations)) ? 'selected' : '' }}>
                                        {{ $value->zone_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('locations')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
    <div class="mb-3">
        <label for="company_id" class="form-label">Company *</label>
        <select class="form-select @error('company_id') is-invalid @enderror" id="company_id" name="company_id" required>
            <option value="">Select Company</option>
            @foreach($companyList as $companyId => $companyName)
                <option value="{{ $companyId }}" 
                    {{ (old('company_id', isset($flashsale) ? $flashsale->user_id : '') == $companyId) ? 'selected' : '' }}>
                    {{ $companyName }}
                </option>
            @endforeach
        </select>
        @error('company_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
                    
                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="scheduler_type" class="form-label">Schedule Type *</label>
                                    <select class="form-select @error('scheduler_type') is-invalid @enderror" 
                                            id="scheduler_type" name="scheduler_type" required>
                                        <option value="daily" {{ (old('scheduler_type', $flashsale->scheduler_type ?? '') == 'daily' ? 'selected' : '') }}>Daily</option>
                                        <option value="weekly" {{ (old('scheduler_type', $flashsale->scheduler_type ?? '') == 'weekly' ? 'selected' : '') }}>Weekly</option>
                                        <option value="monthly" {{ (old('scheduler_type', $flashsale->scheduler_type ?? '') == 'monthly' ? 'selected' : '') }}>Monthly</option>
                                    </select>
                                    @error('scheduler_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="is_active">
                                    <option value="1" {{ old('is_active', isset($flashsale) ? $flashsale->is_active : false) ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ !old('is_active', isset($flashsale) ? $flashsale->is_active : false) ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="start_date" class="form-label">Start Date *</label>
                                    <input type="datetime-local" class="form-control @error('start_date') is-invalid @enderror" 
                                           id="start_date" name="start_date" 
                                           value="{{ old('start_date', isset($flashsale) ? $flashsale->start_date->format('Y-m-d\TH:i') : '') }}" required>
                                    @error('start_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="end_date" class="form-label">End Date *</label>
                                    <input type="datetime-local" class="form-control @error('end_date') is-invalid @enderror" 
                                           id="end_date" name="end_date" 
                                           value="{{ old('end_date', isset($flashsale) ? $flashsale->end_date->format('Y-m-d\TH:i') : '') }}" required>
                                    @error('end_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>   
                            </div>                        

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="additional_order_price" class="form-label">Additional Order Price</label>
                                    <input type="number" class="form-control @error('additional_order_price') is-invalid @enderror" 
                                           id="additional_order_price" name="additional_order_price" 
                                           value="{{ old('additional_order_price', isset($flashsale) ? $flashsale->additional_order_price : '') }}" >
                                    @error('additional_order_price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>   
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="offer_start_time" class="form-label">Offer Start Time *</label>
                            <input type="time" class="form-control @error('offer_start_time') is-invalid @enderror" 
                                   name="offer_start_time" 
                                   value="{{ old('offer_start_time', isset($flashsale) ? $flashsale->offer_start_time : '') }}" 
                                   step="60" required>
                            @error('offer_start_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="offer_end_time" class="form-label">Offer End Time *</label>
                            <input type="time" class="form-control @error('offer_end_time') is-invalid @enderror" 
                                   name="offer_end_time" 
                                   value="{{ old('offer_end_time', isset($flashsale) ? $flashsale->offer_end_time : '') }}" 
                                   step="60" required>
                            @error('offer_end_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>   
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Pickup Location *</label>
                            <textarea class="form-control" name="pickup_location" style="height: 159px;" required>{{ old('pickup_location', $flashsale->pickup_location ?? '') }}</textarea>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Description *</label>
                            <textarea class="form-control" name="description" style="height: 159px;" required>{{ old('description', $flashsale->description ?? '') }}</textarea>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Terms & Conditions *</label>
                            <textarea class="form-control" name="terms_conditions" style="height: 159px;" required>{{ old('terms_conditions', $flashsale->terms_conditions ?? '') }}</textarea>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Instructions for use *</label>
                            <textarea class="form-control" name="instructions" style="height: 159px;" required>{{ old('instructions', $flashsale->instructions ?? '') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="location_map" class="form-label">Location Map *</label>
                            <input type="text" class="form-control @error('location_map') is-invalid @enderror" 
                                   id="location_map" name="location_map" value="{{ old('location_map', $flashsale->location_map ?? '') }}" required>
                            @error('location_map')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="phone_number" class="form-label">Mobile Number *</label>
                            <input type="text" class="form-control @error('phone_number') is-invalid @enderror" 
                                   id="phone_number" name="phone_number" value="{{ old('phone_number', $flashsale->phone_number ?? '') }}" required>
                            @error('phone_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="offer_banner" class="form-label">Offer Banner</label>
                            <input type="file" class="form-control @error('offer_banner') is-invalid @enderror" 
                                   id="offer_banner" name="offer_banner" accept="image/*">
                            @error('offer_banner')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @if(isset($flashsale) && $flashsale->offer_banner)
                                <div class="mt-2">
                                    <img src="{{ asset($flashsale->offer_banner) }}" alt="Offer Banner" style="max-height: 150px;">
                                </div>
                            @endif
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
                        @php
                            $oldLevels = old('levels', []);
                            $existingLevels = isset($flashsale) ? $flashsale->levels->toArray() : [];
                            $levelsToDisplay = !empty($oldLevels) ? $oldLevels : $existingLevels;
                        @endphp

                        @foreach($levelsToDisplay as $index => $level)
                            <div class="level-card card mb-3">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-2">
                                            <div class="mb-3">
                                                <label class="form-label">Level Name *</label>
                                                <input type="text" class="form-control" 
                                                       name="levels[{{ $index }}][name]" 
                                                       value="{{ $level['name'] ?? '' }}" required>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="mb-3">
                                                <label class="form-label">Order *</label>
                                                <input type="number" class="form-control" 
                                                       name="levels[{{ $index }}][level_order]" 
                                                       value="{{ $level['level_order'] ?? $index + 1 }}" min="1" required>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="mb-3">
                                                <label class="form-label">Actual Price *</label>
                                                <input type="number" step="0.01" class="form-control actual-price-input" 
                                                       name="levels[{{ $index }}][actual_price]" 
                                                       value="{{ $level['actual_price'] ?? '' }}" min="0" required>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="mb-3">
                                                <label class="form-label">Discount Type *</label>
                                                <select class="form-select discount-type-select" name="levels[{{ $index }}][discount_type]" required>
                                                    <option value="percentage" {{ ($level['discount_type'] ?? 'percentage') == 'percentage' ? 'selected' : '' }}>Percentage</option>
                                                    <option value="fixed" {{ ($level['discount_type'] ?? '') == 'fixed' ? 'selected' : '' }}>Fixed Amount</option>
                                                    <option value="combo" {{ ($level['discount_type'] ?? '') == 'combo' ? 'selected' : '' }}>Combo Offer</option>
                                                    <option value="no_price" {{ ($level['discount_type'] ?? '') == 'no_price' ? 'selected' : '' }}>No Price Offer</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-2 offer-text-field" style="display: none;">
                                            <div class="mb-3">
                                                <label class="form-label">Offer Title *</label>
                                                <input type="text" class="form-control offer-text-input" 
                                                       name="levels[{{ $index }}][offer_text]" 
                                                       value="{{ $level['offer_text'] ?? '' }}" placeholder="Enter Offer Title (e.g. Free Hair Spa)">
                                            </div>
                                        </div>
                                        <div class="col-md-2 price-range-field" style="display: none;">
                                            <div class="mb-3">
                                                <label class="form-label">Price Range *</label>
                                                <input type="text" class="form-control price-range-input" 
                                                       name="levels[{{ $index }}][price_range]" 
                                                       value="{{ $level['price_range'] ?? '' }}" placeholder="Enter Price Range (e.g. ₹500 - ₹1,000)">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="mb-3">
                                                <label class="form-label">Discount *</label>
                                                <input type="number" step="0.01" class="form-control discount-input" 
                                                       name="levels[{{ $index }}][discount]" 
                                                       value="{{ $level['discount'] ?? '' }}" min="0" required>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="mb-3">
                                                <label class="form-label">Offer Price *</label>
                                                <input type="number" step="0.01" class="form-control offer-price-input" 
                                                       name="levels[{{ $index }}][offer_price]" 
                                                       value="{{ $level['offer_price'] ?? '' }}" min="0" readonly required>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="mb-3">
                                                <label class="form-label">Total Slots *</label>
                                                <input type="number" class="form-control" 
                                                       name="levels[{{ $index }}][total_slots]" 
                                                       value="{{ $level['total_slots'] ?? '' }}" min="1" required>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="mb-3">
                                                <label class="form-label">Status</label>
                                                <select class="form-select" name="levels[{{ $index }}][is_active]">
                                                    <option value="1" {{ ($level['is_active'] ?? true) ? 'selected' : '' }}>Active</option>
                                                    <option value="0" {{ !($level['is_active'] ?? true) ? 'selected' : '' }}>Inactive</option>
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
                        @endforeach
                    </div>
                </div>
            </div>
            
            <div class="card-footer text-end">
                <button type="submit" class="btn btn-primary">Save Flash Sale</button>
                <a href="{{ route('admin.flashsales.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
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
@endpush

@push('styles')
<style>
.level-card {
    position: relative;
}
.remove-level-btn {
    margin-bottom: 0.5rem;
}
</style>
@endpush