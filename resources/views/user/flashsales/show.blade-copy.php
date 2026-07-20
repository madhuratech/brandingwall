@extends('user.layouts.layout', ['visible' => true])

@section('content')
    <div class="container py-4 py-lg-5">
        <div class="row">
            <div class="col-lg-8">
                <!-- Flash Sale Header - Improved -->
                <div
                    class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
                    <div class="mb-3 mb-md-0">
                        <nav aria-label="breadcrumb" class="mb-2">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('user.flashsales.index') }}"
                                        class="text-decoration-none">Flash Sales</a></li>
                                <li class="breadcrumb-item active" aria-current="page">{{ $flashsale->title }}</li>
                            </ol>
                        </nav>
                        <h1 class="h2 mb-1">{{ $flashsale->title }}</h1>
                        <div class="d-flex align-items-center">
                            <i class="fas fa-map-marker-alt text-primary me-2"></i>
                            <span class="text-muted">{{ $flashsale->location }}</span>
                        </div>
                    </div>
                    <div class="d-flex flex-column align-items-end">
                        <span class="badge bg-danger rounded-pill px-3 py-2 mb-2" style="color:#fff">
                            <i class="fas fa-bolt me-1"></i> {{ $flashsale->discount }}% OFF
                        </span>
                        <div class="text-end">
                            <small class="text-muted d-block">
                            <i class="fas fa-calendar-alt text-primary me-1"></i>
                            {{ optional($flashsale->start_date)->format('M d, Y H:i') ?? 'N/A' }} -
                            {{ optional($flashsale->end_date)->format('M d, Y H:i') ?? 'N/A' }}
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Sale Banner - Improved -->
                <div class="banner-container mb-4 rounded-3 overflow-hidden" style="height: 300px;">
                    @if ($flashsale->offer_banner)
                        <img src="{{ \App\Services\ImageUploadService::resolveUrl($flashsale->offer_banner) }}" alt="{{ $flashsale->title }}"
                            class="h-100 w-100 object-fit-cover"
                            onerror="this.onerror=null;this.src='{{ asset('images/default-banner.jpg') }}'">
                    @endif
                </div>

                <!-- Price Display - Improved -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="text-danger fw-bold mb-0">Rs.{{ number_format($flashsale->offer_price, 2) }}</h3>
                                <del class="text-muted">Rs.{{ number_format($flashsale->actual_price, 2) }}</del>
                                <div class="mt-1">
                                    <small class="text-success">
                                        <i class="fas fa-wallet me-1"></i>
                                        Save Rs.{{ number_format($flashsale->actual_price - $flashsale->offer_price, 2) }}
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

                <!-- Progress Bar - Improved -->
                @php
                    $totalSlots = $flashsale->levels->sum('total_slots');
                    $bookedSlots = $totalSlots - $flashsale->levels->sum('available_slots');
                    $percentage = $totalSlots > 0 ? ($bookedSlots / $totalSlots) * 100 : 0;
                @endphp
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-bold">Deal Progress</span>
                            <span class="text-danger fw-bold">{{ intval($percentage) }}% booked</span>
                        </div>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar bg-danger progress-bar-striped progress-bar-animated"
                                role="progressbar" style="width: {{ $percentage }}%" aria-valuenow="{{ $percentage }}"
                                aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="d-flex justify-content-between mt-2 small text-muted">
                            <span><i class="fas fa-ticket-alt me-1"></i> {{ $bookedSlots }} booked</span>
                            <span><i class="fas fa-clock me-1"></i> {{ $totalSlots - $bookedSlots }} remaining</span>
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
                        <small class="text-muted">{{ $flashsale->levels->count() }} levels available</small>
                    </div>
                    <div class="card-body">
                        @foreach ($flashsale->levels as $level)
                            <div
                                class="level-card mb-3 border rounded-3 p-3 {{ $level->available_slots > 0 && $thisLevelAvailable($flashsale, $level) ? 'border-primary' : 'border-light' }}">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div>
                                        <h6 class="mb-0 fw-bold d-flex align-items-center">
                                            <span class="badge bg-primary me-2">Level {{ $level->level_order }}</span>
                                            {{ $level->name }}
                                        </h6>
                                        <small class="text-muted">
                                            <i class="fas fa-ticket-alt me-1"></i>
                                            {{ $level->available_slots }} of {{ $level->total_slots }} slots available
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        <span
                                            class="badge bg-primary rounded-pill px-3 py-2 fs-6">${{ number_format($level->price, 2) }}</span>
                                    </div>
                                </div>

                                @if ($level->available_slots > 0)
                                    <div class="progress mb-3" style="height: 6px;">
                                        @php
                                            $levelPercentage =
                                                (($level->total_slots - $level->available_slots) /
                                                    $level->total_slots) *
                                                100;
                                        @endphp
                                        <div class="progress-bar bg-success" role="progressbar"
                                            style="width: {{ $levelPercentage }}%" aria-valuenow="{{ $levelPercentage }}"
                                            aria-valuemin="0" aria-valuemax="100">
                                        </div>
                                    </div>
                                @endif

                                <div class="d-flex justify-content-between align-items-center">
                                    @if ($level->available_slots > 0 && $thisLevelAvailable($flashsale, $level))
                                        <button class="btn btn-primary guest-booking-btn flex-grow-1 me-2"
                                            data-level="{{ $level->id }}" data-max="{{ $level->available_slots }}">
                                            <i class="fas fa-calendar-check me-2"></i>Book Now
                                        </button>
                                    @elseif($level->available_slots == 0)
                                        <span class="badge bg-secondary py-2 w-100">
                                            <i class="fas fa-times-circle me-1"></i> Sold Out
                                        </span>
                                    @else
                                        <span class="badge bg-warning text-dark py-2 w-100">
                                            <i class="fas fa-lock me-1"></i> Complete previous level first
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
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
                                <span class="fw-bold">{{ $flashsale->levels->count() }}</span>
                            </li>
                            <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                                <span class="text-muted"><i class="fas fa-ticket-alt me-2"></i>Total Slots</span>
                                <span class="fw-bold">{{ $totalSlots }}</span>
                            </li>
                            <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                                <span class="text-muted"><i class="fas fa-check-circle me-2"></i>Booked Slots</span>
                                <span class="fw-bold text-danger">{{ $bookedSlots }}</span>
                            </li>
                            <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                                <span class="text-muted"><i class="fas fa-clock me-2"></i>Remaining Slots</span>
                                <span class="fw-bold text-success">{{ $totalSlots - $bookedSlots }}</span>
                            </li>
                            <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                                <span class="text-muted"><i class="fas fa-percentage me-2"></i>Discount</span>
                                <span class="fw-bold text-danger">{{ $flashsale->discount }}% OFF</span>
                            </li>
                        </ul>

                        {{-- <div class="mt-3">
                            <button class="btn btn-outline-primary w-100 mb-2">
                                <i class="fas fa-share-alt me-2"></i> Share This Deal
                            </button>
                            <button class="btn btn-outline-danger w-100">
                                <i class="fas fa-heart me-2"></i> Add to Wishlist
                            </button>
                        </div> --}}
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
            <form id="guestBookingForm" action="{{ route('user.flashsales.book', $flashsale) }}" method="POST">
                @csrf
                <input type="hidden" name="level_id" value="">
                <input type="hidden" name="quantity" value="1">
                
                <div class="modal-header text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-calendar-check me-2"></i>Complete Your Booking
                    </h5>
                    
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
                    <div class="mb-4">
                        <label for="quantity" class="form-label fw-bold">Quantity</label>
                        <input type="number" id="quantity" class="form-control quantity-input" min="1" value="1">
                    </div>
                    
                    <!-- Account Creation Checkbox -->
                    {{-- <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="create_account" id="createAccount">
                        <label class="form-check-label" for="createAccount">
                            Create an account for faster booking next time
                        </label>
                    </div> --}}
                    
                    <!-- Password Fields (Hidden by default) -->
                    {{-- <div id="passwordFields" style="display: none;">
                        <div class="mb-3">
                            <label for="password" class="form-label fw-bold">Password *</label>
                            <input type="password" id="password" name="password" class="form-control" placeholder="Create a password">
                        </div>
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label fw-bold">Confirm Password *</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Confirm your password">
                        </div>
                    </div> --}}
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        Confirm Booking
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection


@stack('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Countdown Timer
        const endTimestamp = @json($end_timestamp) * 1000;
        const endDate = new Date(endTimestamp);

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
                    '<div class="alert alert-danger">This flash sale has ended</div>';
                clearInterval(timer);
                return;
            }

            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((diff % (1000 * 60)) / 1000);

            const values = document.querySelectorAll('.countdown-value');
            if (values.length === 4) {
                values[0].textContent = String(days).padStart(2, '0');
                values[1].textContent = String(hours).padStart(2, '0');
                values[2].textContent = String(minutes).padStart(2, '0');
                values[3].textContent = String(seconds).padStart(2, '0');
            }
        }

        updateCountdown();
        const timer = setInterval(updateCountdown, 1000);

        // Guest Booking Modal
        document.querySelectorAll('.guest-booking-btn').forEach(button => {
            button.addEventListener('click', function() {
                const modal = new bootstrap.Modal(document.getElementById('guestBookingModal'));
                const form = document.getElementById('guestBookingForm');

                form.querySelector('input[name="level_id"]').value = this.dataset.level;
                form.querySelector('input[name="quantity"]').value = 1;
                form.querySelector('.quantity-input').max = this.dataset.max;

                modal.show();
            });
        });

        // Toggle password fields
        // document.getElementById('createAccount').addEventListener('change', function() {
        //     const passwordFields = document.getElementById('passwordFields');
        //     passwordFields.style.display = this.checked ? 'block' : 'none';

        //     // Add required attribute when shown
        //     if (this.checked) {
        //         passwordFields.querySelectorAll('input').forEach(input => {
        //             input.required = true;
        //         });
        //     }
        // });

        // Handle quantity changes
        document.querySelector('.quantity-input').addEventListener('change', function() {
            document.querySelector('input[name="quantity"]').value = this.value;
        });
    });
</script>
