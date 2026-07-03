@extends('user.layouts.layout', ['visible' => true])
@section('content')
    <style>
        /* Enable horizontal scrolling with small scrollbar */
        @media (max-width: 768px) {
            .card-body {
                padding: 0.55rem;
            }

            .card-body {
                overflow-x: auto;
            }

            .table {
                width: 100%;
                min-width: 800px;
                /* Prevents table from squeezing */
                white-space: nowrap;
                /* Keeps content in a single line */
            }

            /* Small Scrollbar Styling */
            .card-body::-webkit-scrollbar {
                height: 4px;
                /* Small height */
            }

            .card-body::-webkit-scrollbar-track {
                background: #f1f1f1;
                border-radius: 10px;
            }

            .card-body::-webkit-scrollbar-thumb {
                background: #888;
                border-radius: 10px;
            }

            .card-body::-webkit-scrollbar-thumb:hover {
                background: #555;
            }

            /* Responsive Inputs & Buttons */
            .form-control {
                font-size: 14px;
                padding: 6px;
            }

            .btn {
                font-size: 12px;
                padding: 6px 12px;
                white-space: nowrap;
            }

            th,
            td {
                font-size: 14px;
                padding: 6px;
            }
        }
    </style>
    <div class="page-content">
        <div class="container">
            @include('user.dashboard.includes.nav-header', ['user' => auth()->guard('web')->user()])
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">
                                <h3>Booking History</h3>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <input type="text" id="searchInput" class="form-control"
                                    placeholder="Search by Name, Phone, or Status">
                            </div>
                            <table class="table">
                                <thead class="thead-dark">
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Phone</th>
                                        <th scope="col">Date</th>
                                        <th scope="col" style="width:100px;">Order ID</th>
                                        <th scope="col">Total</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Enter OTP</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="tableBody">
                                    @foreach ($data as $key => $item)
                                        <tr>
                                            <th scope="row">{{ $key + 1 }}</th>
                                            <td>{{ $item->customer_name }}</td>
                                            <td>{{ $item->phone }}</td>
                                            <td>{{ date('d-m-Y', strtotime($item->updated_at)) }}</td>
                                            <td style="width:18%">{{ $item->booking_reference }}</td>
                                            <td>{{ $item->total_amount }}</td>
                                            <td>{{ $item->status }}</td>
                                           
                                            <td>
                                                @if ($item->status == 'pending')
                                                    <input type ="text" class="form-control"
                                                        id = "flashsale-{{ $item->id }}"  style="width:38%">
                                                
                                                @endif
                                            </td>
                                            <td>
                                                @if ($item->status == 'pending')
                                                    <button type="button" class="btn btn-info btn-sm verify_transaction"
                                                        flashsale_id="{{ $item->flash_sale_id }}"  level_id="{{ $item->flash_sale_level_id }}"
                                                        mobile="{{ $item->phone }}" row_id={{ $item->id }}>
                                                        <i class="icofont-duotone icofont-unlock"></i>Verify
                                                    </button>
                                                @else
                                                    <button type="button" class="btn btn-info btn-sm">
                                                        <i class="icofont-duotone icofont-lock"></i>Verified
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <input type="hidden" name="_token" id="token" value="{{ csrf_token() }}">
    @push('script')
        <script>
            document.getElementById('searchInput').addEventListener('input', function() {
                var searchValue = this.value.toLowerCase();
                var tableRows = document.querySelectorAll('#tableBody tr');

                tableRows.forEach(function(row) {
                    var name = row.cells[1].textContent.toLowerCase();
                    var phone = row.cells[2].textContent.toLowerCase();
                    var status = row.cells[4].textContent.toLowerCase();

                    if (name.includes(searchValue) || phone.includes(searchValue) || status.includes(
                            searchValue)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        </script>
        <script>
            $(document).ready(function() {
                $('.verify_transaction').click(function() {
                     const $button = $(this);
                    const rowId = $(this).attr('row_id');
                    let receivedAmount = $(`#received_amount_${rowId}`).val();
                    if (receivedAmount == '' || receivedAmount == 0) {
                        receivedAmount = 0;
                    }
                    let otp = $('#flashsale-' + $(this).attr('row_id')).val();
                    if (otp == '') {
                       toastr.error('Please enter OTP');
                        return false;
                    }
                    let flashsale_id = $(this).attr('flashsale_id');
                    let level_id = $(this).attr('level_id');                    
                    let mobile = $(this).attr('mobile');
                    $button.prop('disabled', true)
                    .html('<i class="fa fa-spinner fa-spin"></i> Verifying...');
                    
                    $.ajax({
                        type: 'post',
                        url: "{{ route(USER_ROUTE_NAME_PREFIX . '.dashboard.flash-sale.verify_booking') }}",
                        data: {
                            flashsale_id: flashsale_id,
                            flash_sale_level_id: level_id,
                            mobile_no: mobile,
                            received_amount: receivedAmount,
                            "_token": $('#token').val(),
                            otp: otp
                        },
                        success: function(result) {
                            if (result.status === 200) {
                                toastr.success(result.message, 'Thanks for Verifying !');
                                 $('.card-body').load(location.href + ' .card-body > *');
                            } else if (result.status === 3) {
                                toastr.error(result.message);
                                $button.prop('disabled', false)
                              .html('<i class="icofont-duotone icofont-unlock"></i> Verify');
                            } else {
                                toastr.error(result.message,
                                'Sorry! You are not booked this offer');
                                return false;
                            }
                        },
                        error: function(xhr, ajaxOptions, thrownError) {
                            toastr.error('Oops! Something went wrong.');
                           $button.prop('disabled', false)
                          .html('<i class="icofont-duotone icofont-unlock"></i> Verify');
                        }
                    });
                })
            })
        </script>
    @endpush
@endsection
