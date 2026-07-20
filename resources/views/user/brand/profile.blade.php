@extends('user.layouts.layout', ['visible' => true])
@section('content')
    <style>
        body {
            background-color: #eff4fb;
        }

        .form-group img {
            padding-top: 10px;
            height: 510px;
            /* margin-left: 60px; */
            width: 100%;
            padding-left: 55px;
        }

        .modal-title {
            padding-left: 25px !important;
        }

        .modal-body-height {
            height: 600px;
            padding: 30px 45px;
        }

        .model-footer {
            margin-top: 5px !important;
            margin-right: 25px !important;
        }

        .model-footer button {
            padding: 10px 25px !important;
        }

        .upi_id {
            padding-left: 0px;
            display: none;
        }

        .upi_btn {
            /* margin-top:10px !important; */
            margin-left: 20px !important;
            display: none;
        }

        .upi_submit_btn {
            margin-right: 25px;
            padding: 10px 25px;

        }

       
        .modal_height {
            margin-left: -240px !important;
            width: 200% !important;
        }

        .delivery_yes {
            height: auto !important;
            margin-right: 6px !important;
            margin-left: 25px !important;
            margin-top: -10px !important;
        }

        .gpay {
            margin-top: 10px;
        }

        #additional_quantity {
            width: 176px;
            margin-left: 273px;
            margin-top: -60px;
            padding: 15px;
        }

        .final_amount {
            margin-left: 500px !important;
        }

        .home_delivery_mobile {
            display: none;
        }

        .gpay_mobile {
            display: none;
        }

        @media only screen and (max-width: 479px) {
            .scrollup {
                z-index: 0;
            }

            .upi_submit_btn {
                margin-right: 15px !important;
                padding: 7px 20px !important;
                z-index: 9999 !important;
            }

            .upi_id {
                display: block !important;
                font-size: 11px !important;
                margin-top: 10px;
            }

            .upi_btn {
                display: block !important;
                font-size: 0.6rem;
                padding: 0.02rem 0.9rem !important;
            }

            .gpay_desktop {
                display: none !important;
            }

            .gpay_mobile {
                display: block;
            }

            .home_delivery_mobile {
                display: block !important;
                margin-bottom: 15px !important;
            }

            .home_delivery_desktop {
                display: none !important;
            }

            #additional_quantity {
                width: 260px !important;
                margin-left: 25px !important;
                margin-top: 0px !important;
                padding: 20px !important;
            }

            .final_amount {
                display: none !important;
            }

            .modal_height {
                margin-left: 5px !important;
                width: 97% !important;
                z-index: 9999999999999 !important;
            }

            .final_amount {
                margin-left: 47px !important;
            }

            .modal-footer {
                margin-top: 0px !important;
            }

            .form-group img {
                margin-top: -40px !important;
                height: 360px !important;
                width: 100%;
                padding-left: 0px !important;
            }

            .modal-body-height {
                height: auto !important;
                padding: 10px 25px !important;
            }

            .form-group input {
                height: 10px !important;
            }

            .modal .fade .show {
                padding-right: 0px !important;
            }

            .modal-footer {
                padding: 10px !important;
            }
        }
    </style>
    @if (!auth()->guard('web')->check())
        <!--=====================================-->
        <!--=          Banner Start       		=-->
        <!--=====================================-->
        <section class="breadcrumbs-banner">
            
            <
        </section>
    @endif
    <div class="page-content py-4">
        <div class="container">
            @include('user.dashboard.includes.nav-header', ['user' => auth()->guard('web')->user()])
            <!-- FLASH SALE PART -->
            <div class="row g-4">
        @forelse($flashSales as $flashSale)
         @php
                    // Get the first active level (or default values if none exist)
                    $firstLevel = $flashSale->levels->first();
                    $discount = $firstLevel ? $firstLevel->discount : 0;
                    $offerPrice = $firstLevel ? $firstLevel->offer_price : 0;
                    $actualPrice = $firstLevel ? $firstLevel->actual_price : 0;

                    // Calculate slots information
                    $totalSlots = $flashSale->levels->sum('total_slots');
                    $availableSlots = $flashSale->levels->sum('available_slots');
                    $bookedSlots = $totalSlots - $availableSlots;
                    $percentage = $totalSlots > 0 ? ($bookedSlots / $totalSlots) * 100 : 0;

                    // Get locations
                    $locations = json_decode($flashSale->locations, true) ?? [];
                    $locationText = implode(', ', $locations);
                @endphp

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
                        <img src="{{ \App\Services\ImageUploadService::resolveUrl($flashSale->offer_banner) }}" alt="{{ $flashSale->title }}"
                            class="h-100 w-100 object-fit-cover"
                            onerror="this.onerror=null;this.src='{{ asset('images/default-banner.jpg') }}'">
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
                            <i class="fas fa-map-marker-alt text-primary me-1"></i> {{ $locationText }}
                        </p>
                        
                        <!-- Progress Bar -->
                       
                        <div class="progress mb-2" style="height: 8px;">
                            <div class="progress-bar bg-danger" role="progressbar" 
                                 style="width: {{ $percentage }}%" 
                                 aria-valuenow="{{ $percentage }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100"></div>
                        </div>
                        <div class="d-flex justify-content-between small text-muted mb-3">
                            <span>{{ $bookedSlots }} booked</span>
                                <span>{{ $availableSlots }} remaining</span>
                        </div>
                        
                        <!-- Countdown Timer -->
                        
                        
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

            <!-- Modal -->
            <!-- The Modal -->
            <div class="modal fade" id="book_now">
                <div class="modal-dialog">
                    <div class="modal-content modal_height">

                        <!-- Modal Header -->
                        <div class="modal-header">
                            <h4 class="modal-title">Book Your Order</h4>
                            <label class= "final_amount"></label>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>

                        <!-- Modal body -->
                        <div class="modal-body modal-body-height">
                            <div class="form-row">


                                <div class="form-group col-md-6">
                                    <form action="{{ URL::to('book_sale') }}" method="post" id="book_form">
                                        @csrf
                                        <input type="hidden" name="sale_id" id="sale_id">
                                        <input type="hidden" name="total" id="total">
                                        <label>Name</label>
                                        <input type="text" name="name" class="form-control" placeholder="Enter Name"
                                            required>
                                        <br>
                                        <label>Email</label>
                                        <input type="email" name="email" class="form-control" placeholder="Enter Email"
                                            required>
                                        <br>
                                        <label>Phone Number</label>
                                        <input type="number" name="whatsapp_no" class="form-control"
                                            placeholder="Enter Phone Number" required>
                                        <br>

                                        
                                        <div class ="gpay gpay_desktop"> <!--gpay_desktop-->
                                            <label>Transaction ID</label>
                                            <input type="text" name="transaction_id" class="form-control"
                                                placeholder="Enter Transaction ID">
                                        </div>
                                        <br>

                                </div>
                                <div class="form-group col-md-6 pre_booking">
                                    <img src = "/public/qr.jpg" alt = "QR Code">
                                    <div class="d-flex" style ="padding-top:15px";>
                                        <p class="upi_id">UPI ID: </p> <span id="copyText2" class="upi_id">
                                            9042012011-1@okbizaxis</span>
                                        <button type="button" class="btn btn-primary upi_btn"
                                            onclick="clickToCopy();">Click to Copy</button>
                                    </div>

                                    <label class= "final_amount_mobileview"></label>
                                    <div id ="gpaymobileview">
                                        <label>Transaction ID</label>
                                        <input type="text" name="transaction_id" class="form-control"
                                            placeholder="Enter Transaction ID">
                                    </div>
                                </div>
                                </form>




                            </div>
                        </div>

                        <!-- Modal footer -->
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary upi_submit_btn" form="book_form"
                                style="background:#615dfa">Submit</button>
                        </div>

                    </div>
                </div>
            </div>
            <script src="https://code.jquery.com/jquery-3.7.1.min.js"
                integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
            <script>
                $(window).width(function() {
                    if ($(this).width() > 500) {
                        $('#gpaymobileview').hide();
                        $('.final_amount_mobileview').hide();

                    } else {
                        $('#gpaymobileview').show();
                        $('.final_amount_mobileview').show();

                    }

                });

                function clickToCopy() {
                    var temp = document.createElement('input');
                    var texttoCopy = document.getElementById('copyText2').innerHTML;
                    temp.type = 'input';
                    temp.setAttribute('value', texttoCopy);
                    document.body.appendChild(temp);
                    temp.select();
                    document.execCommand("copy");
                    temp.remove();
                }

                $(document).on('click', '.book_now', function() {

                    var total = 0;
                    var platformcharges = parseInt(60);
                    var id = $(this).data('id');
                    var pre_booking = $(this).data('pre_booking');
                    var additional = $(this).data('additional');
                    var additional_price = $(this).data('additional_order_price');
                    total = $(this).data('price');
                    $('#total').val(parseInt(total));
                    $('.final_amount').text('Total Amount: ' + parseInt(total));
                    $('.final_amount_mobileview').text('Total Amount: ' + parseInt(total));
                    if (additional == 1) {
                        $('.additional_order_status').show();
                    } else {
                        $('.additional_order_status').hide();
                    }
                    if (pre_booking == 1 || pre_booking == 2) {
                        $('.pre_booking').show();
                        $('.gpay').show();

                    } else {
                        $('.pre_booking').hide();
                        $('.gpay').hide();
                    }

                    $('#sale_id').val(id);
                    $('#book_now').modal('show');
                    $('#defaultCheck12').change(function() {
                        if (this.checked) {
                            $('.additional').show();
                            $('.additional_amt').show();
                            $('.additional_amt').html("Additional Order Price :Rs." + additional_price);
                        } else {
                            //incase customer deslect the additional order 
                            var additioal_quantity = parseInt($('#additional_quantity').val());
                            var reducedPrice = parseInt(parseInt(additional_price) * parseInt(additioal_quantity));
                            var newtotal = parseInt($('#total').val()) - parseInt(reducedPrice);
                            $('#total').val(newtotal);

                            $('.final_amount').text('');
                            $('.final_amount').text('Total Amount: ' + newtotal);
                            $('.final_amount_mobileview').text('');
                            $('.final_amount_mobileview').text('Total Amount: ' + newtotal);
                            $('#additional_quantity').val('');
                            $('.additional').hide();
                            $('.additional_amt').hide();
                        }
                    });

                    // Additional quantity Update
                    $('#additional_quantity').change(function() {
                        var quantity = $('#additional_quantity').val();
                        $('.final_amount').text('');
                        var total = parseInt($('#total').val()) + parseInt($('#additional_quantity').val() *
                            parseInt(additional_price));
                        $('.final_amount').text('Total Amount: ' + total);
                        $('.final_amount_mobileview').text('Total Amount: ' + total);
                        $('#total').val(total);


                    });
                    //Delivery charges area
                    $("input[name$='home_delivery']").click(function() {

                        if ($(this).val() == '1') {
                            $('.deliverycharges').show();
                            $('.final_amount').text('');
                            var total = parseInt($('#total').val()) + parseInt(platformcharges);
                            $('.final_amount_mobileview').text('Total Amount: ' + total);
                            $('.final_amount').text('Total Amount: ' + total);
                            $('#total').val(total);

                        } else {
                            $('.final_amount').text('');
                            if ($('#total').val() > 1) {
                                var total = parseInt($('#total').val()) - parseInt(platformcharges);
                                $('.final_amount').text('Total Amount: ' + total);
                                $('.final_amount_mobileview').text('Total Amount: ' + parseInt(total));
                                $('#total').val(total);
                            } else {
                                $('.final_amount_mobileview').text('Total Amount: ' + parseInt(total));
                                $('.final_amount').text('Total Amount: ' + parseInt($('#total').val()));
                                $('#total').val($('#total').val());
                            }
                            $('.deliverycharges').hide();
                        }
                    });


                })
            </script>
            {{-- <div class="row">
            <div class="col-lg-6">
                <div class="block-box user-about">
                    <div class="widget-heading">
                        <h3 class="widget-title">Company General Info</h3>
                        <div class="dropdown">
                            <button class="dropdown-toggle" type="button" data-toggle="dropdown"
                                aria-expanded="false">...</button>
                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item"
                                    href="{{ route(USER_ROUTE_NAME_PREFIX . '.dashboard.company.edit', ['company_id' => $model->company_id]) }}">Edit</a>
                            </div>
                        </div>
                    </div>
                    <ul class="user-info">
                        <li>
                            <label>Company Name:</label>
                            <p>{{ $model->company_name }}</p>
                        </li>
                       
                        <li>
                            <label>Business Type:</label>
                            <p>{{ $model->business_type }}</p>
                        </li>
                        <li>
                            <label>GST / PAN Number:</label>
                            <p>{{ $model->gst_pan }}</p>
                        </li>
                        <li>
                            <label>Company Started From:</label>
                            <p>{{ date(DISPLAY_DATE_FORMAT, strtotime($model->starts_at)) }}</p>
                        </li>
                        <li>
                            <label>Description:</label>
                            <p>{{ $model->description }}</p>
                        </li>
                       
                    </ul>
                </div>
                <div class="block-box user-about">
                    <div class="widget-heading">
                        <h3 class="widget-title">Address Info</h3>
                        <div class="dropdown">
                            <button class="dropdown-toggle" type="button" data-toggle="dropdown"
                                aria-expanded="false">...</button>
                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item"
                                    href="{{ route(USER_ROUTE_NAME_PREFIX . '.dashboard.company.edit', ['company_id' => $model->company_id]) }}">Edit</a>
                            </div>
                        </div>
                    </div>
                    <ul class="user-info">
                        <li>
                            <label>Country:</label>
                            <p>{{ $model->country->country_name ?? 'Nill' }}</p>
                        </li>
                        <li>
                            <label>State:</label>
                            <p>{{ $model->state->state_name ?? 'Nill' }}</p>
                        </li>
                        <li>
                            <label>City:</label>
                            <p>{{ $model->city->city_name ?? 'Nill' }}</p>
                        </li>
                        <li>
                            <label>Address:</label>
                            <p>{{ "$model->address_line_1$model->address_line_2" ?? 'Nill' }}</p>
                        </li>
                        <li>
                            <label>Pincode:</label>
                            <p>{{ $model->pincode ?? 'Nill' }}</p>
                        </li>
                    </ul>
                </div>
                <div class="block-box user-about">
                    <div class="widget-heading">
                        <h3 class="widget-title">Social Media </h3>
                        <div class="dropdown">
                            <button class="dropdown-toggle" type="button" data-toggle="dropdown"
                                aria-expanded="false">...</button>
                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item"
                                    href="{{ route(USER_ROUTE_NAME_PREFIX . '.dashboard.company.edit', ['company_id' => $model->company_id]) }}">Edit</a>
                            </div>
                        </div>
                    </div>
                    <ul class="user-info">
                        <li>
                            <label>E-mail:</label>
                            <p>{{$model->email}}</p>
                        </li>
                        <li>
                            <label>Phone Number:</label>
                            <p>{{$model->phone_number}}</p>
                        </li>
                        <li>
                            <label>Alternate Phone Number:</label>
                            <p>{{$model->alternate_phone_number}}</p>
                        </li>
                        @if ($model->website)
                        <li>
                            <label>Website:</label>
                            <p><a href="{{$model->website}}">{{$model->website}}</a></p>
                        </li>
                        @endif
                        <li class="social-share">
                            <label>Social:</label>
                            <div class="social-icon">
                                @if ($model->facebook_link) <a href="{{$model->facebook_link}}"><i class="icofont-facebook"></i></a> @endif
                                @if ($model->twitter_link) <a href="{{$model->twitter_link}}"><i class="icofont-twitter"></i></a> @endif
                                @if ($model->instagram_link) <a href="{{$model->instagram_link}}"><i class="icofont-instagram"></i></a> @endif
                                @if ($model->linkedin_link) <a href="{{$model->linkedin_link}}"><i class="icofont-linkedin"></i></a> @endif
                                @if ($model->whatsapp_link) <a href="{{$model->whatsapp_link}}"><i class="icofont-whatsapp"></i></a> @endif
                                @if ($model->website) <a href="{{$model->website}}"><i class="icofont-web"></i></a> @endif
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-6 widget-block widget-break-lg">
                @include('user.dashboard.profile.widget', ['user' => $model->user])
            </div>
        </div> --}}

        </div>
    </div>
    @push('script')
        <script>
            $(document).ready(function() {
                if (!$('body').hasClass('bg-link-water')) {
                    $('body').addClass('bg-link-water')
                }
            })
        </script>
    @endpush
@endsection
