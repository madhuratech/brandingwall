@extends('user.layouts.layout', ['visible' => true])

@section('content')
<div class="container py-5">
    <!-- Hero Section -->
    <div class="flash-sale-hero text-center mb-5">
        <h1 class="display-5 fw-bold mb-3">Flash Sales</h1>
        <p class="lead text-muted">Limited-time offers with exclusive discounts</p>
    </div>

    <!-- Active Sales Grid -->
    <div class="row g-4">
        @forelse($flashSales as $flashSale)
            <div class="col-md-6 col-lg-4">
                <div class="flash-sale-card card h-100 border-0 shadow-sm overflow-hidden" data-end-date="{{ $flashSale->end_date->format('Y-m-d H:i:s') }}">
                    <!-- Sale Badge -->
                    <div class="position-absolute top-0 end-0 m-3">
                        <span class="badge bg-danger rounded-pill px-3 py-2">
                            <i class="fas fa-bolt me-1"></i> FLASH SALE
                        </span>
                    </div>
                    
                    <!-- Sale Image (placeholder) -->
                   <div class="banner-container mb-4 rounded-3 overflow-hidden" style="height: 300px;">
                    @if ($flashSale->offer_banner)
                        <img src="{{ asset($flashSale->offer_banner) }}" alt="{{ $flashSale->title }}"
                            class="h-100 w-100 object-fit-cover"
                            onerror="this.onerror=null;this.src='{{ asset('images/default-banner.jpg') }}'">
                    @endif
                </div>
                    
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h3 class="h5 card-title mb-0">{{ $flashSale->title }}</h3>
                            <div class="text-end">
                                <span class="text-danger fw-bold">{{ $flashSale->discount }}% OFF</span>
                                <h5 class="text-danger fw-bold mb-0">Rs.{{ number_format($flashSale->offer_price, 2) }}</h5>
                                <div class="text-muted small">
                                    <del>Rs.{{ number_format($flashSale->actual_price, 2) }}</del>
                                </div>
                            </div>
                        </div>
                        
                        <p class="card-text text-muted small mb-3">
                            <i class="fas fa-map-marker-alt text-primary me-1"></i> {{ $flashSale->location }}
                        </p>
                        
                        <!-- Progress Bar -->
                        @php
                            $totalSlots = $flashSale->levels->sum('total_slots');
                            $bookedSlots = $totalSlots - $flashSale->levels->sum('available_slots');
                            $percentage = $totalSlots > 0 ? ($bookedSlots / $totalSlots) * 100 : 0;
                        @endphp
                        <div class="progress mb-2" style="height: 8px;">
                            <div class="progress-bar bg-danger" role="progressbar" 
                                 style="width: {{ $percentage }}%" 
                                 aria-valuenow="{{ $percentage }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100"></div>
                        </div>
                        <div class="d-flex justify-content-between small text-muted mb-3">
                            <span>{{ $bookedSlots }} booked</span>
                            <span>{{ $totalSlots - $bookedSlots }} remaining</span>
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
            <div class="col-12">
                <div class="alert alert-info text-center py-4">
                    <i class="fas fa-info-circle fa-2x mb-3"></i>
                    <h4>No active flash sales at the moment</h4>
                    <p class="mb-0">Check back later for exciting offers!</p>
                </div>
            </div>
        @endforelse
    </div>
    
    <!-- Pagination -->
    @if($flashSales->hasPages())
        <div class="d-flex justify-content-center mt-5">
            {{ $flashSales->links() }}
        </div>
    @endif
</div>
@endsection

@push('styles')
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
</style>
@endpush

@stack('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize countdown timers for each flash sale card
    document.querySelectorAll('.sale-countdown').forEach(function(countdownElement) {
        // Get the end date from data attribute or calculate from flash sale data
        const card = countdownElement.closest('.flash-sale-card');
        const endDateString = card.dataset.endDate; // You should add this data attribute
        
        // Parse the end date (format: YYYY-MM-DD HH:MM:SS)
        const endDate = new Date(endDateString);
        
        function updateCountdown() {
            const now = new Date();
            const diff = endDate - now;

            if (diff <= 0) {
                countdownElement.innerHTML = '<div class="alert alert-danger py-1 mb-0">Sale Ended</div>';
                clearInterval(timer);
                return;
            }

            // Calculate time units
            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((diff % (1000 * 60)) / 1000);

            // Update display
            const items = countdownElement.querySelectorAll('.countdown-item');
            if (items.length >= 4) {
                items[0].querySelector('.countdown-value').textContent = days.toString().padStart(2, '0');
                items[1].querySelector('.countdown-value').textContent = hours.toString().padStart(2, '0');
                items[2].querySelector('.countdown-value').textContent = minutes.toString().padStart(2, '0');
                items[3].querySelector('.countdown-value').textContent = seconds.toString().padStart(2, '0');
            }
        }

        updateCountdown();
        const timer = setInterval(updateCountdown, 1000);
    });
});
</script>