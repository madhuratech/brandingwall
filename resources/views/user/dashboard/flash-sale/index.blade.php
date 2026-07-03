@extends('user.layouts.layout', ['visible' => true])
@section('content')
    <div class="container-fluid px-0">
        <!-- Dashboard Header -->
        <div class="dashboard-header">
            <div class="container">
                @include('user.dashboard.includes.nav-header', ['user' => auth()->guard('web')->user()])
            </div>
        </div>

        <div class="container">
            <div class="block-box user-timeline-header" style="width: 16%;">
                <ul class="menu-list d-md-block">
                    <li><a href="{{ route('user.dashboard.flash-sale.create') }}">Create New</a></li>
                </ul>
            </div>
            @if(isset($message))
                <div class="alert alert-warning text-center">
                    <i class="fas fa-exclamation-triangle mr-2"></i> {{ $message }}
                </div>
            @endif
            <br>
            <!-- Filters and Search -->
            <div class="dashboard-filters">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <!-- Status Filter Dropdown -->
                        <div class="dropdown">
                            <button class="btn btn-filter dropdown-toggle" type="button" data-toggle="dropdown"
                                aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-filter mr-2"></i> Filter By Status
                            </button>
                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item {{ request('status') == ITEM_STATUS_ACTIVE ? 'active' : '' }}"
                                    href="{{ route('user.dashboard.flash-sale.index', ['status' => ITEM_STATUS_ACTIVE]) }}">
                                    <i class="fas fa-check-circle text-success"></i> Active
                                </a>
                                <a class="dropdown-item {{ request('status') == ITEM_STATUS_INACTIVE ? 'active' : '' }}"
                                    href="{{ route('user.dashboard.flash-sale.index', ['status' => ITEM_STATUS_INACTIVE]) }}">
                                    <i class="fas fa-times-circle text-secondary"></i> Inactive
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8 mb-3">
                        <form method="GET" action="{{ route('user.dashboard.flash-sale.index') }}">
                            <div class="input-group">
                                <input type="text" name="keyword" class="form-control"
                                    placeholder="Search by title or ID" value="{{ request('keyword') }}">
                                <div class="input-group-append">
                                    <button class="btn btn-primary" type="submit">
                                        <i class="fas fa-search"></i>
                                    </button>
                                    <a href="{{ route('user.dashboard.flash-sale.index') }}"
                                        class="btn btn-outline-secondary">
                                        <i class="fas fa-sync-alt"></i>
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Flash Sales Grid -->
            <div class="row">
                @forelse ($flashSales as $sale)
                 @php
                // Get the first active level (or default values if none exist)

                $firstLevel = $sale->levels->first();
                if ($firstLevel->discount_type == 'percentage') {
                    $discount = $firstLevel ? $firstLevel->discount : 0;
                } else {
                    // Calculate discount amount for fixed type
                    $discountAmount = $firstLevel->actual_price - $firstLevel->offer_price;
                    // Calculate equivalent percentage for display
                    $discountPercentage = round(($discountAmount / $firstLevel->actual_price) * 100);
                    $discount = $discountPercentage;
                }
                $offerPrice = $firstLevel ? $firstLevel->offer_price : 0;
                $actualPrice = $firstLevel ? $firstLevel->actual_price : 0;

                // Calculate slots information
                $totalSlots = $sale->levels->sum('total_slots');
                $availableSlots = $sale->levels->sum('available_slots');
                $bookedSlots = $totalSlots - $availableSlots;
                $percentage = $totalSlots > 0 ? ($bookedSlots / $totalSlots) * 100 : 0;

            @endphp
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card sale-card h-100">
                            <!-- Sale Header -->
                            <div class="card-header">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        @if ($sale->company && $sale->company->company_logo)
                                            <img src="{{ $sale->company->logo_url }}"
                                                class="company-logo" alt="{{ $sale->company->company_name }}">
                                        @endif
                                        <div class="ml-3">
                                            <h5 class="mb-0">{{ $sale->company->company_name }}</h5>
                                            <div class="sale-status">
                                                @if ($sale->is_active == ITEM_STATUS_ACTIVE)
                                                    <span class="badge badge-success">Active</span>
                                                @else
                                                    <span class="badge badge-secondary">Inactive</span>
                                                @endif
                                                @if ($sale->is_live)
                                                    <span class="badge badge-danger ml-2">Live</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="dropdown">
                                        <button class="btn btn-icon dropdown-toggle" type="button"
                                            id="dropdownMenuButton-{{ $sale->id }}" data-toggle="dropdown"
                                            aria-haspopup="true" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right"
                                            aria-labelledby="dropdownMenuButton-{{ $sale->id }}">
                                            <a class="dropdown-item" href="{{ route('user.dashboard.flash-sale.edit', $sale->id) }}">
                                                <i class="fas fa-edit mr-2 text-primary"></i> Edit
                                            </a>
                                            <a class="dropdown-item"
                                                href="{{ url('dashboard/flash-sale/clone_flashsale', $sale->id) }}">
                                                <i class="fas fa-copy mr-2 text-success"></i> Clone
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <form action="{{ route('user.dashboard.flash-sale.destroy', $sale->id) }}"
                                                method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this offer?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger">
                                                    <i class="fas fa-trash-alt mr-2"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Sale Image -->
                            <div class="banner-container mb-4 rounded-3 overflow-hidden" style="height: 300px;">
                                @if ($sale->offer_banner)
                                    <img src="{{ asset($sale->offer_banner) }}" alt="{{ $sale->title }}"
                                        class="h-100 w-100 object-fit-cover"
                                        onerror="this.onerror=null;this.src='{{ asset('images/default-banner.jpg') }}'">
                                @endif
                            </div>
                            <!-- Sale Body -->
                            <div class="card-body">
                                <h5 class="card-title">
                                    <a href="{{ url('/view_sale/' . $sale->id) }}">{{ $sale->title }}</a>
                                </h5>
                                <p class="card-text text-muted">{{ Str::limit($sale->content, 100) }}</p>

                                @if ($sale->navigation_link)
                                    <div class="mb-3">
                                        <a href="{{ $sale->navigation_link }}" target="_blank" class="text-primary">
                                            <i class="fas fa-external-link-alt"></i> Visit Offer
                                        </a>
                                    </div>
                                @endif

                                <!-- Pricing -->
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h3 class="h5 card-title mb-0">{{ $sale->title }}</h3>
                                    <div class="text-end">
                                        <span class="text-danger fw-bold">{{ $discount }}% OFF</span>
                                        <h5 class="text-danger fw-bold mb-0">Rs.{{ number_format($offerPrice, 2) }}
                                        </h5>
                                        <div class="text-muted small">
                                            <del>Rs.{{ number_format($actualPrice, 2) }}</del>
                                        </div>
                                    </div>
                                </div>
                               

                                <!-- Availability -->
                               
                                <div class="availability mb-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <small class="text-muted">Available: {{ $totalSlots- $bookedSlots}} slots</small>
                                        <small class="text-muted">{{ $bookedSlots }} booked</small>
                                    </div>
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-success" style="width: {{ $percentage }}%"
                                            aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Card Footer -->
                            <div class="card-footer bg-white">
                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-outline-success btn-sm"
                                        data-toggle="modal" data-target="#bookingsModal"
                                        data-flashsale-id="{{ $sale->id }}"
                                        data-flashsale-title="{{ $sale->title }}">
                                        <i class="fas fa-ticket-alt"></i> Bookings
                                    </button>
                                    <a href="{{ url('/flashsales/' . $sale->id) }}"
                                        class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info text-center py-4">
                            <i class="fas fa-tag fa-2x mb-3"></i>
                            <h4>No flash sales found</h4>
                            <p>Create your first flash sale to get started</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if ($flashSales->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $flashSales->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Bookings Detail Modal -->
    <div class="modal fade" id="bookingsModal" tabindex="-1" role="dialog" aria-labelledby="bookingsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="bookingsModalLabel">
                        Bookings - <span id="modalFlashSaleName"></span>
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Loading -->
                    <div id="bookingsLoading" class="text-center py-5">
                        <div class="spinner-border text-primary mb-3" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                        <p class="text-muted">Loading bookings...</p>
                    </div>

                    <!-- Error -->
                    <div id="bookingsError" class="text-center py-5 d-none">
                        <i class="fas fa-exclamation-triangle text-danger fa-2x mb-3"></i>
                        <p class="text-danger">Failed to load bookings. Please try again.</p>
                        <button class="btn btn-outline-primary btn-sm" onclick="location.reload()">Retry</button>
                    </div>

                    <!-- Content -->
                    <div id="bookingsContent" class="d-none">
                        <!-- Summary Cards -->
                        <div class="row mb-4" id="summaryCards"></div>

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
                                        <th>Quantity Booked</th>
                                        <th>Unit Price</th>
                                        <th>Total Amount</th>
                                        <th>Booking Date &amp; Time</th>
                                        <th>Payment Status</th>
                                        <th>Booking Status</th>
                                    </tr>
                                </thead>
                                <tbody id="bookingsTableBody"></tbody>
                            </table>
                        </div>

                        <!-- Empty -->
                        <div id="noBookings" class="text-center py-5 d-none">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted h5">No bookings available for this Flash Sale.</p>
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
        @keyframes slideIn {
            0% {
                transform: translateY(10px);
                opacity: 0;
            }

            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .dropdown-menu.animate {
            animation: slideIn 0.3s ease forwards;
        }

        /* Gradient background for active dropdown */
        .dropdown.show .btn-filter {
            background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
        }

        /* Premium divider */
        .dropdown-divider {
            border-color: rgba(0, 0, 0, 0.05);
            margin: 0.5rem 0;
        }

        /* Dashboard Header */
        .dashboard-header {
            background-color: #fff;
            padding: 1.5rem 0;
            border-bottom: 1px solid #eee;
            margin-bottom: 2rem;
        }

        .dashboard-title {
            font-weight: 600;
            color: #333;
            margin-bottom: 0.25rem;
        }

        .dashboard-subtitle {
            color: #6c757d;
            margin-bottom: 0;
        }

        /* Filters */
        .dashboard-filters {
            margin-bottom: 2rem;
        }

        .btn-filter {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            color: #495057;
        }

        /* Sale Card */
        .sale-card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .sale-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background-color: #fff;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            padding: 1rem 1.25rem;
        }

        .company-logo {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        .sale-image-container {
            height: 180px;
            overflow: hidden;
        }

        .sale-image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .card-body {
            padding: 1.25rem;
        }

        .card-title a {
            color: #333;
            text-decoration: none;
        }

        .card-title a:hover {
            color: #0d6efd;
        }

        .card-footer {
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            padding: 1rem 1.25rem;
        }

        /* Badges */
        .badge {
            font-weight: 500;
            padding: 0.35em 0.65em;
            font-size: 0.75em;
        }

        /* Responsive */
        @media (max-width: 767.98px) {
            .dashboard-header .text-md-right {
                text-align: left;
                margin-top: 1rem;
            }

            .dashboard-filters .col-md-4 {
                margin-bottom: 1rem;
            }
        }

        /* Premium Dropdown Styles */
        .dropdown-menu {
            border: none;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            padding: 0.5rem 0;
            min-width: 200px;
            transform: translateY(10px);
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            display: block;
        }

        .dropdown:hover .dropdown-menu {
            transform: translateY(0);
            opacity: 1;
            visibility: visible;
        }

        .dropdown-item {
            padding: 0.75rem 1.5rem;
            font-size: 0.9rem;
            color: #4a5568;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
            color: #1a365d;
            padding-left: 1.75rem;
        }

        .dropdown-item i {
            margin-right: 10px;
            width: 18px;
            text-align: center;
        }

        .dropdown-toggle::after {
            display: none;
        }

        .btn-filter {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 0.5rem 1.5rem;
            box-shadow: 0 4px 15px rgba(118, 75, 162, 0.3);
            transition: all 0.3s ease;
        }

        .btn-filter:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(118, 75, 162, 0.4);
        }

        /* Ellipsis dropdown */
        .btn-icon {
            background: transparent;
            border: none;
            color: #6c757d;
            transition: all 0.2s ease;
        }

        .btn-icon:hover {
            color: #1a365d;
            transform: scale(1.1);
        }

        /* Status dropdown items */
        .dropdown-item.active {
            background-color: rgba(102, 126, 234, 0.1);
            color: #667eea;
            font-weight: 500;
        }

        .dropdown-menu.show {
            display: block !important;
            opacity: 1 !important;
            visibility: visible !important;
            transform: translate(0, 0) !important;
        }

        /* Button styling */
        .btn-icon {
            background: none;
            border: none;
            color: #6c757d;
            padding: 0.25rem 0.5rem;
            font-size: 1rem;
        }

        .btn-icon:hover {
            color: #495057;
            background-color: rgba(0, 0, 0, 0.05);
        }

        /* Dropdown menu styling */
        .dropdown-menu {
            min-width: 180px;
            border: 1px solid rgba(0, 0, 0, 0.1);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
            transition: all 0.2s ease;
        }

        .dropdown-item {
            padding: 0.5rem 1.5rem;
            display: flex;
            align-items: center;
        }

        .dropdown-item i {
            width: 18px;
            margin-right: 10px;
            text-align: center;
        }
    </style>
    @push('script')
        <script>
            $(document).ready(function() {
                $('.dropdown-toggle').dropdown();

                $(document).on('click', '.dropdown-toggle', function(e) {
                    e.stopPropagation();
                    $(this).dropdown('toggle');
                });

                $(document).click(function() {
                    $('.dropdown-menu').removeClass('show');
                });
            });
        </script>
        <script>
            $(document).ready(function() {
                $('.dropdown').on('show.bs.dropdown', function() {
                    $(this).find('.dropdown-menu').addClass('animate slideIn');
                });

                $('.dropdown').on('hide.bs.dropdown', function() {
                    $(this).find('.dropdown-menu').removeClass('animate slideIn');
                });

                $(document).click(function(e) {
                    if (!$(e.target).closest('.dropdown').length) {
                        $('.dropdown-menu').removeClass('show');
                    }
                });
            });
        </script>
        <script>
            $(document).ready(function() {
                $('#bookingsModal').on('show.bs.modal', function (event) {
                    var button = $(event.relatedTarget);
                    var flashSaleId = button.data('flashsale-id');
                    var flashSaleTitle = button.data('flashsale-title');
                    var modal = $(this);

                    modal.find('#modalFlashSaleName').text(flashSaleTitle);
                    modal.find('#bookingsContent, #bookingsError, #noBookings').addClass('d-none');
                    modal.find('#bookingsLoading').removeClass('d-none');
                    modal.find('#summaryCards').empty();
                    modal.find('#bookingsTableBody').empty();

                    $.ajax({
                        url: '{{ route(USER_ROUTE_NAME_PREFIX . ".dashboard.flash-sale.bookings-data", "") }}/' + flashSaleId,
                        method: 'GET',
                        dataType: 'json',
                        success: function (res) {
                            modal.find('#bookingsLoading').addClass('d-none');
                            modal.find('#bookingsContent').removeClass('d-none');

                            if (!res.bookings || res.bookings.length === 0) {
                                modal.find('#noBookings').removeClass('d-none');
                                return;
                            }

                            var summary = res.summary;
                            var cards = [
                                { label: 'Total Bookings', value: summary.total_bookings, color: 'primary', icon: 'fa-shopping-cart' },
                                { label: 'Total Quantity', value: summary.total_quantity, color: 'info', icon: 'fa-cubes' },
                                { label: 'Total Revenue', value: 'Rs. ' + summary.total_revenue.toFixed(2), color: 'success', icon: 'fa-rupee-sign' },
                                { label: 'Pending', value: summary.pending, color: 'warning', icon: 'fa-clock' },
                                { label: 'Confirmed', value: summary.confirmed, color: 'success', icon: 'fa-check-circle' },
                                { label: 'Cancelled', value: summary.cancelled, color: 'danger', icon: 'fa-times-circle' }
                            ];

                            $.each(cards, function (i, card) {
                                $('#summaryCards').append(
                                    '<div class="col-md-4 col-lg-2 mb-3">' +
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

                            var tbody = modal.find('#bookingsTableBody');
                            $.each(res.bookings, function (i, b) {
                                var statusBadge = 'secondary';
                                if (b.status === 'Pending') statusBadge = 'warning';
                                else if (b.status === 'Confirmed') statusBadge = 'success';
                                else if (b.status === 'Cancelled') statusBadge = 'danger';

                                tbody.append(
                                    '<tr>' +
                                        '<td>' + (i + 1) + '</td>' +
                                        '<td><code>' + $('<span>').text(b.booking_reference).html() + '</code></td>' +
                                        '<td>' + $('<span>').text(b.deal_name).html() + '</td>' +
                                        '<td>' + $('<span>').text(b.customer_name).html() + '</td>' +
                                        '<td>' + $('<span>').text(b.phone).html() + '</td>' +
                                        '<td>' + b.quantity + '</td>' +
                                        '<td>Rs. ' + b.unit_price.toFixed(2) + '</td>' +
                                        '<td>Rs. ' + b.total_amount.toFixed(2) + '</td>' +
                                        '<td>' + $('<span>').text(b.booking_date).html() + '</td>' +
                                        '<td>' + $('<span>').text(b.payment_status).html() + '</td>' +
                                        '<td><span class="badge badge-' + statusBadge + '">' + b.status + '</span></td>' +
                                    '</tr>'
                                );
                            });
                        },
                        error: function () {
                            modal.find('#bookingsLoading').addClass('d-none');
                            modal.find('#bookingsError').removeClass('d-none');
                        }
                    });
                });
            });
        </script>
    @endpush
@endsection
