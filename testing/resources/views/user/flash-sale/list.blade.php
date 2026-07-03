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

    /* #copyText2{
        margin-top:-24px !important;
    } */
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
<section class="breadcrumbs-banner">
    <div class="container">
        <div class="breadcrumbs-area">
            <h1>Emart Flash Sales</h1>
            <ul>
                <li>
                    <a href="{{ route('user.home') }}">Home</a>
                </li>
                <li>Emart Flash Sale</li>
            </ul>
        </div>
    </div>
    <div class="breadcrumb-animate-img" data-sal="slide-up" data-sal-duration="1000">
        <img src="{{ asset('assets/user/media/figure/breadcrumb_img.png') }}" alt="img">
    </div>
</section>
@include('user.flash-sale.search')
@if($flashSales->total() === 0)
<div class="block-box load-more-btn">
    <a href="javascript:" class="item-btn"><i class="icofont-refresh"></i>No Sales Found.</a>
</div>
@else
<div class="page-content">
    <div class="container">
        <div class="">
            <div id="article-result">
                <section class="contact-page row">

                    @foreach ($flashSales as $key => $value)

                    <div class=" col-12 col-md-4 col-lg-4">
                        <div class="block-box post-view">
                            <div class="post-header">
                                <div class="media">
                                    <div class="user-img">
                                        <img src="{{ url('storage/' . $value->company->comapny_logo) }}"
                                            style="width: 44px" alt="{{ $value->company->company_name }}">
                                    </div>

                                    <div class="media-body">
                                        <div class="user-title">
                                            <a
                                                href="{{ route('user.brand-profile', ['company_id' => $value->company->user_id]) }}">{{ $value->company->company_name }}</a>
                                        </div>
                                        <ul class="entry-meta">
                                            <li class="meta-privacy"><i class="icofont-world"></i>Public</li>
                                            <li class="meta-time"><i class="icofont-calendar"></i>
                                                {{ $value->created_date }}</li>
                                        </ul>
                                    </div>
                                </div>

                            </div>

                            <div class="post-body">
                                <a href="{{URL::to('/view_sale/'.$value->id)}}">
                                    <h6 " style=" margin-bottom:5px">{{ $value->title }}</h6>
                                </a>
                                <p style="color:red;font-weight:600;font-size:15px;margin-bottom:0px;padding-bottom:5px"
                                    id="count_{{ $value->id }}"></p>
                                @php
                                $bookedSale = \App\Http\Controllers\FlashSaleController::get_booked($value->id);
                                @endphp

                                <p
                                    style="background:#e1e1e173;color:red;text-align:center;font-weight:bold;border-radius:10px;margin-bottom:5px">
                                    {{ $value->usage_limit - $bookedSale }} Slots Only Available</p>
                                <p>{{ $value->content }}</p>


                                @if ($value->media->count() === 1)
                                <div class="post-img">
                                    @foreach ($value->media as $key => $media)
                                    <img src="{{ url('storage/' . $media->media_path) }}"
                                        alt="{{ $value->article_title }}"
                                        style="width:100%;height:300px;object-fit:contain;border-radius:10px">
                                    @endforeach
                                </div>
                                @elseif($value->media->count() > 1)
                                <ul class="post-img-list">
                                    @foreach ($value->media as $key => $media)
                                    <li>
                                        <a href="{{ url('storage/' . $media->media_path) }}" target="_blank">
                                            @if ((int) $media->media_type === 1)
                                            <img src="{{ url('storage/' . $media->media_path) }}"
                                                alt="{{ $value->article_title }}"
                                                style="width:100%;height:300px;object-fit:contain;border-radius:10px">
                                            @endif
                                        </a>
                                    </li>
                                    @endforeach
                                </ul>
                                @endif

                                @if ($value->navigation_link)
                                <br>
                                <a href="{{ $value->navigation_link }}" target="_blank">Click here for more
                                    details..</a>
                                @endif

                                <p>Pickup Location: {{ $value->pickup_location }}</p>
                                @if($value->amount >0 )
                                <p style="margin:0px">Actual Price : {{ $value->amount }}</p>
                                @endif
                                @if($value->sale_amount != null)
                                <h5>Grab For : {{$value->sale_amount}} </h5>
                                @else
                                <h5>Flat {{$value->discount}}% OFF </h5>
                                @endif

                                @php
                                $bal = $value->usage_limit - $bookedSale ;
                                @endphp

                                @if($bal > 0)

                                <button class="btn btn-primary w-100 book_now grab_btn{{ $value->id }}"
                                    data-id="{{ $value->id }}" data-pre_booking="{{ $value->pre_booking }}"
                                    data-additional_order_price="{{$value->additional_order_price }}"
                                    data-price="{{ $value->sale_amount}}"
                                    data-additional="{{ $value->additional_order_status }}"
                                    style="background:#615dfa">Book Offer Now</button><br><br>
                                @endif

                            </div>

                        </div>
                    </div>
                    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
                    <script>
                    document.addEventListener('DOMContentLoaded', (event) => {
                        // Convert the Blade variable date to a JavaScript string
                        var date = '{{ $value->expiry_date }}';

                        // Parse the date using moment.js to ensure correct format
                        var expiryDate = moment(date).toDate().getTime();

                        // Function to calculate and update the countdown timer
                        function updateCountdown() {
                            var now = moment().toDate().getTime();
                            var timeDifference = expiryDate - now;

                            // Calculate days, hours, minutes, and seconds
                            var days = Math.floor(timeDifference / (1000 * 60 * 60 * 24));
                            var hours = Math.floor((timeDifference % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                            var minutes = Math.floor((timeDifference % (1000 * 60 * 60)) / (1000 * 60));
                            var seconds = Math.floor((timeDifference % (1000 * 60)) / 1000);

                            // Display the countdown
                            document.getElementById('count_{{ $value->id }}').innerHTML = 'Ends in : ' + days +
                                ' d ' + hours + ' h ' + minutes + ' m ' + seconds + 's ';

                            // If the countdown is over, display a message
                            if (timeDifference < 0) {
                                clearInterval(timerInterval);
                                document.getElementById('count_{{ $value->id }}').innerHTML = 'EXPIRED';
                                $('.grab_btn{{ $value->id }}').remove();
                            }
                        }

                        // Update the countdown every second
                        var timerInterval = setInterval(updateCountdown, 1000);
                    });
                    </script>
                    @endforeach


                </section>
                @if ($flashSales->nextPageUrl())
                <div class="block-box load-more-btn">
                    <a href="{{ $flashSales->nextPageUrl() }}" class="item-btn"><i class="icofont-refresh"></i>Load
                        more</a>
                </div>
                @endif
                @if ($flashSales->total() === 0)
                <div class="block-box load-more-btn">
                    <a href="javascript:" class="item-btn"><i class="icofont-refresh"></i>No flash sales found.</a>
                </div>
                @endif
            </div>
        </div>
    </div>

</div>
<!-- Modal -->
<!-- The Modal -->
<div class="modal fade" id="book_now">
    <div class="modal-dialog">
        <div class="modal-content modal_height">
            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Book Your Order</h4>
                <label class="final_amount"></label>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <!-- Modal body -->
            <div class="modal-body modal-body-height">
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <form action="{{URL::to('book_sale')}}" method="post" id="book_form">
                            @csrf
                            <input type="hidden" name="sale_id" id="sale_id">
                            <input type="hidden" name="total" id="total">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter Name" required>
                            <br>
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter Email" required>
                            <br>
                            <label>Phone Number</label>
                            <input type="number" name="whatsapp_no" class="form-control"
                                placeholder="Enter Phone Number" required>
                            <br>
                            <div class="home_delivery_desktop d-flex">
                                <p class="want_delivery">Do you want Home Delivery? </p>
                                <input class="delivery_yes" type="radio" name="home_delivery" value="1">Yes
                                <input class="delivery_yes" type="radio" name="home_delivery" value="0" checked
                                    style=" margin-left: 13px !important; ">No
                            </div>
                            <div class="home_delivery_mobile">
                                <p class="want_delivery">Do you want Home Delivery? </p>
                                <input class="delivery_yes" type="radio" name="home_delivery" value="1">Yes
                                <input class="delivery_yes" type="radio" name="home_delivery" value="0" checked
                                    style=" margin-left: 13px !important; ">No
                            </div>
                            <div class="deliverycharges " style="display:none">
                                <label style="padding-right:10px" ;><b>Delivery Charges :Rs.55</b></label>
                                <label><b>Platform Fees: Rs.5</b></label>

                            </div>
                            <div class="form-check additional_order_status">
                                <input class="form-check-input" type="checkbox" value="Yes" id="defaultCheck12">
                                <label class="form-check-label" for="defaultCheck1">
                                    Do You Need Additional Quantity?
                                </label>
                            </div>
                            <div class="additional" style="display:none">
                                <label class="additional_amt" margin-left: 270 !important; margin-top: -30
                                    !important;>Additional Order Price :</label><br>
                                <!-- <label>Enter Quantity</label>   -->
                                <input type="number" name="additional_quantity" id="additional_quantity"
                                    class="form-control" placeholder="Enter Quantity">
                            </div>
                            <div class="gpay gpay_desktop">
                                <!--gpay_desktop-->
                                <label>Transaction ID</label>
                                <input type="text" name="transaction_id" class="form-control"
                                    placeholder="Enter Transaction ID">
                            </div>
                            <br>
                    </div>

                    {{-- <div class="form-group col-md-6 pre_booking">
                        <img src="/public/qr.jpg" alt="QR Code">
                        <div class="d-flex " style="padding-top:15px" ;>
                            <p class="upi_id">UPI ID: </p> <span id="copyText2" class="upi_id">
                                9042012011-1@okbizaxis</span>
                            <button type="button" class="btn btn-primary upi_btn" onclick="clickToCopy();">Click to
                                Copy</button>
                        </div>

                        <label class="final_amount_mobileview"></label>
                        <div id="gpaymobileview">
                            <label>Transaction ID</label>
                            <input type="text" name="transaction_id" class="form-control"
                                placeholder="Enter Transaction ID">
                        </div>
                    </div> --}}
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
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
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
    if (pre_booking == 1) {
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
        var total = parseInt($('#total').val()) + parseInt($('#additional_quantity').val() * parseInt(
            additional_price));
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
                //console.log($('#total').val());
                $('.final_amount_mobileview').text('Total Amount: ' + parseInt(total));
                $('.final_amount').text('Total Amount: ' + parseInt($('#total').val()));
                $('#total').val($('#total').val());
            }
            $('.deliverycharges').hide();
        }
    });


})
</script>
@endif

<!--=====================================-->
<!--=          NewsLetter Start       		=-->
<!--=====================================-->
<section class="banner-newsletter">
    <ul class="section-cloud">
        <li><img src="{{ asset('assets/user/media/figure/cloud_1.png') }}" alt="shape"></li>
        <li><img src="{{ asset('assets/user/media/figure/cloud_2.png') }}" alt="shape"></li>
        <li><img src="{{ asset('assets/user/media/figure/cloud_2.png') }}" alt="shape"></li>
        <li><img src="{{ asset('assets/user/media/figure/cloud_1.png') }}" alt="shape"></li>
    </ul>
    <div class="container">
        <ul class="section-shape">
            <li><img src="{{ asset('assets/user/media/figure/shape_1.png') }}" alt="shape"></li>
            <li><img src="{{ asset('assets/user/media/figure/shape_2.png') }}" alt="shape"></li>
            <li><img src="{{ asset('assets/user/media/figure/shape_3.png') }}" alt="shape"></li>
            <li><img src="{{ asset('assets/user/media/figure/shape_4.png') }}" alt="shape"></li>
            <li><img src="{{ asset('assets/user/media/figure/shape_5.png') }}" alt="shape"></li>
        </ul>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="newsletter-box">
                    <h2 class="item-title">Subscribe <span class="font-weight-bold">BrandingWall</span> Newsletter</h2>
                    <p>Subscribe to be the first one to know about updates, new features and much more! Enter your email
                    </p>
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Enter your e-mail">
                        <div class="input-group-append">
                            <button class="button-slide" type="button">
                                <span class="btn-text">Subscribe Now</span>
                                <span class="btn-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                        width="21px" height="10px">
                                        <path fill-rule="evenodd" fill="#ffffff"
                                            d="M16.671,9.998 L12.997,9.998 L16.462,6.000 L5.000,6.000 L5.000,4.000 L16.462,4.000 L12.997,0.002 L16.671,0.002 L21.003,5.000 L16.671,9.998 ZM17.000,5.379 L17.328,5.000 L17.000,4.621 L17.000,5.379 ZM-0.000,4.000 L3.000,4.000 L3.000,6.000 L-0.000,6.000 L-0.000,4.000 Z" />
                                    </svg>
                                </span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection