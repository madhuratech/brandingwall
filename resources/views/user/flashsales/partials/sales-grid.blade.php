@forelse($flashSales as $flashSale)
    @php
        // Get the first active level (or default values if none exist)
        $firstLevel = $flashSale->levels->first();
        if($firstLevel && $firstLevel->discount_type == 'percentage'){
            $discount = $firstLevel ? $firstLevel->discount : 0;
        } else if($firstLevel) {
            // Calculate discount amount for fixed type
            $discountAmount = $firstLevel->actual_price - $firstLevel->offer_price;
            // Calculate equivalent percentage for display
            $discountPercentage = round(($discountAmount / $firstLevel->actual_price) * 100);
            $discount = $discountPercentage;
        } else {
            $discount = 0;
            $offerPrice = 0;
            $actualPrice = 0;
        }
        
        $offerPrice = $firstLevel ? $firstLevel->offer_price : 0;
        $actualPrice = $firstLevel ? $firstLevel->actual_price : 0;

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
                    <img src="{{ asset($flashSale->offer_banner) }}" alt="{{ $flashSale->title }}"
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
                        <span class="text-danger fw-bold">{{ $discount }}% OFF</span>
                        <h5 class="text-danger fw-bold mb-0">Rs.{{ number_format($offerPrice, 2) }}</h5>
                        <div class="text-muted small">
                            <del>Rs.{{ number_format($actualPrice, 2) }}</del>
                        </div>
                    </div>
                </div>

                <p class="card-text text-muted small mb-3">
                    <i class="fas fa-map-marker-alt text-primary me-1"></i> {{ $flashSale->description }}
                </p>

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