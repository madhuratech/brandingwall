@forelse($flashSales as $flashSale)
    @php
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
    @endphp

    <div class="col-md-6 col-lg-4">
        <div class="flash-sale-card card h-100 border-0 shadow-sm overflow-hidden"
            data-end-date="{{ $flashSale->offer_end_time }}">
            <!-- Sale Badge -->
            <div class="position-absolute top-0 end-0 m-3">
                <span class="badge bg-danger rounded-pill px-3 py-2">
                    <i class="fas fa-bolt me-1"></i> FLASH SALE
                </span>
            </div>

            <!-- Sale Image -->
            <div class="banner-container mb-4 rounded-3 overflow-hidden" style="height: 200px;">
                @if ($flashSale->offer_banner)
                    <img src="{{ \App\Services\ImageUploadService::resolveUrl($flashSale->offer_banner) }}" alt="{{ $flashSale->title }}"
                        class="h-100 w-100 object-fit-cover"
                        onerror="this.onerror=null;this.src='{{ asset('images/default-banner.jpg') }}'">
                @else
                    <div class="h-100 w-100 bg-light d-flex align-items-center justify-content-center">
                        <i class="fas fa-image fa-3x text-muted"></i>
                    </div>
                @endif
            </div>

            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h3 class="h5 card-title mb-0">{{ $flashSale->title }}</h3>
                    <div class="text-end">
                        @if($firstLevel && in_array($firstLevel->discount_type, ['percentage', 'fixed']))
                            <span class="text-danger fw-bold">{{ $discount }}% OFF</span>
                            <h5 class="text-danger fw-bold mb-0">Rs.{{ number_format($offerPrice, 2) }}</h5>
                            <div class="text-muted small">
                                <del>Rs.{{ number_format($actualPrice, 2) }}</del>
                            </div>
                        @elseif($firstLevel && $firstLevel->discount_type === 'combo')
                            <span class="badge bg-warning text-dark mb-1">🎁 COMBO OFFER</span>
                            @if($firstLevel->offer_text)
                            <div class="fw-bolder mb-1" style="color: #000; font-size: 14px;">{{ is_numeric($firstLevel->name) ? 'Level ' . $firstLevel->name : $firstLevel->name }}</div>
                            @endif
                            <h5 class="text-dark fw-bold mb-1" style="font-size: 17px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis; line-height: 1.2;">{{ $firstLevel->offer_text ?: $firstLevel->name }}</h5>
                            <h5 class="text-danger fw-bold mb-0" style="font-size: 18px;">Rs.{{ number_format($actualPrice, 2) }}</h5>
                        @elseif($firstLevel && $firstLevel->discount_type === 'no_price')
                            <span class="badge bg-info text-white mb-1">🎁 SPECIAL OFFER</span>
                            @if($firstLevel->offer_text)
                            <div class="fw-bolder mb-1" style="color: #000; font-size: 14px;">{{ is_numeric($firstLevel->name) ? 'Level ' . $firstLevel->name : $firstLevel->name }}</div>
                            @endif
                            <h5 class="text-dark fw-bold mb-1" style="font-size: 17px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis; line-height: 1.2;">{{ $firstLevel->offer_text ?: $firstLevel->name }}</h5>
                            @if($firstLevel->price_range)
                            <h5 class="text-danger fw-bold mb-0" style="font-size: 18px;">Rs.{{ $firstLevel->price_range }}</h5>
                            @endif
                        @else
                            <h5 class="text-dark fw-bold mb-0">{{ $firstLevel->name ?? '' }}</h5>
                        @endif
                    </div>
                </div>

                <p class="card-text text-muted small mb-3">
                    <i class="fas fa-map-marker-alt text-primary me-1"></i> {{ $flashSale->description }}
                </p>

                <!-- Shop Info: Location, Phone, Map -->
                <div class="mb-3">
                    @if(!empty($flashSale->pickup_location))
                        <div class="d-flex align-items-start mb-1">
                            <i class="fas fa-store text-success me-2 mt-1" style="min-width:14px;"></i>
                            <span class="small text-dark">{{ $flashSale->pickup_location }}</span>
                        </div>
                    @endif
                    @if(!empty($flashSale->phone_number))
                        <div class="d-flex align-items-center mb-1">
                            <i class="fas fa-phone-alt text-info me-2" style="min-width:14px;"></i>
                            <a href="tel:{{ $flashSale->phone_number }}" class="small text-dark text-decoration-none">{{ $flashSale->phone_number }}</a>
                        </div>
                    @endif
                    @if(!empty($flashSale->location_map))
                        <div class="d-flex align-items-center mb-1">
                            <i class="fas fa-map-marked-alt text-danger me-2" style="min-width:14px;"></i>
                            <a href="{{ $flashSale->location_map }}" target="_blank" class="small text-primary text-decoration-none">
                                View on Google Maps <i class="fas fa-external-link-alt ms-1" style="font-size:10px;"></i>
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Terms & Instructions (collapsible) -->
                @if(!empty($flashSale->terms_conditions) || !empty($flashSale->instructions))
                    <div class="mb-3">
                        <a class="small text-muted text-decoration-none d-flex align-items-center" href="#"
                           data-toggle="collapse" data-target="#terms-{{ $flashSale->id }}" style="gap:4px;">
                            <i class="fas fa-info-circle" style="font-size:11px;"></i>
                            <span>Terms &amp; Instructions</span>
                            <i class="fas fa-chevron-down" style="font-size:9px; margin-left:auto;"></i>
                        </a>
                        <div class="collapse mt-2" id="terms-{{ $flashSale->id }}">
                            @if(!empty($flashSale->terms_conditions))
                                <div class="card card-body p-2 border-0 bg-light" style="font-size:0.78rem; border-radius:8px;">
                                    <strong class="text-dark d-block mb-1"><i class="fas fa-file-alt me-1"></i>Terms &amp; Conditions:</strong>
                                    <span class="text-muted">{{ Str::limit($flashSale->terms_conditions, 200) }}</span>
                                </div>
                            @endif
                            @if(!empty($flashSale->instructions))
                                <div class="card card-body p-2 border-0 bg-light mt-1" style="font-size:0.78rem; border-radius:8px;">
                                    <strong class="text-dark d-block mb-1"><i class="fas fa-list-ul me-1"></i>Instructions:</strong>
                                    <span class="text-muted">{{ Str::limit($flashSale->instructions, 200) }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Progress Bar -->
                <div class="progress mb-2" style="height: 8px;">
                    <div class="progress-bar bg-danger" role="progressbar" style="width: {{ $percentage }}%"
                        aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <div class="d-flex justify-content-between small text-muted mb-3">
                    <span>{{ $bookedSlots }} booked</span>
                    <span>{{ $availableSlots }} remaining</span>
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

                <a href="{{ route('user.flashsales.show', $flashSale) }}" class="btn btn-danger w-100">
                    View Deal <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>
@empty
    @if(request()->ajax())
        <!-- Empty response for AJAX requests when no more results -->
    @else
        <div class="col-12" id="no-flash-sales-found">
            <div class="alert alert-info text-center py-4">
                <i class="fas fa-info-circle fa-2x mb-3"></i>
                <h4>No flash sales found</h4>
                <p class="mb-0">@if(request('search'))Try adjusting your search terms @else Check back later for exciting offers! @endif</p>
            </div>
        </div>
    @endif
@endforelse