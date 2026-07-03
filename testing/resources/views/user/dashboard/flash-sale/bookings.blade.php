@extends('user.layouts.layout', ['visible' => true])
@section('content')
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
                                        <th scope="col">Recived AMT</th>
                                        <th scope="col">OTP</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead> 
                                <tbody>
                                    @foreach ($data as $key => $item)
                                        <tr>
                                            <th scope="row">{{ $key + 1 }}</th>
                                            <td>{{ $item->name }}</td>
                                            <td>{{ $item->whatsapp_no }}</td>
                                            <td>{{ date('d-m-Y',strtotime($item->updated_at)) }}</td>
                                            <td>{{ $item->order_id }}</td>
                                            <td>{{ $item->total_amount}}</td>
                                            <td>{{ $item->status }}</td>
                                            @if($item->total_amount == $item->amount_received)
                                            <td>{{ $item->amount_received}}</td>
                                            @else
                                            <td><input type ="text" class="form-control" placeholder="Enter Recived Amount" id="received_amount_{{ $item->id }}">
                                            @endif
                                           
                                            <td> @if($item->status == 'pending')
                                                <input type ="text" class="form-control" id = "flashsale-{{$item->id}}">
                                                @else
                                                <input type ="text" class="form-control" value="{{$item->otp}}" readonly>
                                                @endif
                                            </td>
                                            <td>
                                                @if($item->status == 'pending')
                                                <button type="button" class="btn btn-info btn-sm verify_transaction"
                                                flashsale_id="{{ $flashsale_id }}" mobile="{{ $item->whatsapp_no}}" row_id={{$item->id}} >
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
            $(document).ready(function() {
                $('.verify_transaction').click(function() {
                    const rowId = $(this).attr('row_id');
                    let receivedAmount = $(`#received_amount_${rowId}`).val();
                    if (receivedAmount ==''|| receivedAmount ==0) {                       
                        receivedAmount= 0;
                    } 
                    let otp = $('#flashsale-' +$(this).attr('row_id')).val();
                    if(otp == '') {
                        toastr.error('Sorry! enter OTP');
                                return false; 
                    }
                    let flashsale_id = $(this).attr('flashsale_id'); 
                    let mobile = $(this).attr('mobile');
                    $.ajax({                        
                        type: 'post',
                        url: "{{ route(USER_ROUTE_NAME_PREFIX . '.dashboard.flash-sale.verify_booking') }}",
                        data: {
                            flashsale_id: flashsale_id,
                            mobile_no:mobile,
                            received_amount:receivedAmount,
                            "_token": $('#token').val(),
                            otp:otp
                        },
                        success: function(result) {                            
                            if (result.status === 200) {
                                toastr.success(result.message, 'Thanks for Verifying !');
                                return false;
                            }  
                            else if (result.status === 3) {
                                toastr.error(result.message);
                                return false;
                            } 
                            else {
                                toastr.error(result.message, 'Sorry! You are not booked this offer');
                                return false;
                            }
                        },
                        error: function(xhr, ajaxOptions, thrownError) {
                            alert('Oops! Something went wrong. Please try again.');
                            return false;
                        }
                    });
                })
            })
        </script>
    @endpush
   
@endsection
