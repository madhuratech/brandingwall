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
                            <div class="mb-3">
                                <input type="text" id="searchInput" class="form-control" placeholder="Search by Name, Phone, or Status">
                            </div>
                            <table class="table">
                                <thead class="thead-dark">
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Phone</th>
                                        <th scope="col">Date</th>                                      
                                        <th scope="col">Status</th>
                                        <th scope="col">Wallet Value</th>
                                        {{-- <th scope="col">OTP</th>
                                        <th scope="col">Action</th> --}}
                                    </tr>
                                </thead> 
                                <tbody  id="tableBody">
                                    @foreach ($data as $key => $item)
                                        <tr>
                                            <th scope="row">{{ $key + 1 }}</th>
                                            <td>{{ $item->name }}</td>
                                            <td>{{ $item->whatsapp_no }}</td>
                                            <td>{{ date('d-m-Y',strtotime($item->updated_at)) }}</td>
                                            <td>{{ $item->status }}</td>
                                            
                                            <td>{{ $item->amount_received}}</td>
                                           
                                            {{-- <td> @if($item->status == 'booked')
                                                <input type ="text" class="form-control" id = "evoucher_id-{{$item->id}}">
                                                @else
                                                <input type ="text" class="form-control" value="{{$item->otp}}" readonly>
                                                @endif
                                            </td>
                                            <td>
                                                @if($item->status == 'booked')
                                                <button type="button" class="btn btn-info btn-sm verify_transaction"
                                                evoucher_id="{{ $evoucher_id }}" mobile="{{ $item->whatsapp_no}}" row_id={{$item->id}} >
                                                    <i class="icofont-duotone icofont-unlock"></i>Verify
                                                </button>
                                                @else
                                                <button type="button" class="btn btn-info btn-sm">
                                                    <i class="icofont-duotone icofont-lock"></i>Completed
                                                </button>
                                                @endif
                                            </td> --}}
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
        document.getElementById('searchInput').addEventListener('input', function () {
            var searchValue = this.value.toLowerCase();
            var tableRows = document.querySelectorAll('#tableBody tr');
            
            tableRows.forEach(function(row) {
                var name = row.cells[1].textContent.toLowerCase();
                var phone = row.cells[2].textContent.toLowerCase();
                var status = row.cells[4].textContent.toLowerCase();
                
                if (name.includes(searchValue) || phone.includes(searchValue) || status.includes(searchValue)) {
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
                    const rowId = $(this).attr('row_id');
                    let receivedAmount = $(`#received_amount_${rowId}`).val();
                    if (receivedAmount ==''|| receivedAmount ==0) {                       
                        receivedAmount= 0;
                    } 
                    let otp = $('#evoucher_id-' +$(this).attr('row_id')).val();
                    if(otp == '') {
                        toastr.error('Sorry! enter OTP');
                                return false; 
                    }
                    let evoucher_id = $(this).attr('evoucher_id'); 
                    let mobile = $(this).attr('mobile');
                    $.ajax({                        
                        type: 'post',
                        url: "{{ route(USER_ROUTE_NAME_PREFIX . '.dashboard.evoucher.verify_booking') }}",
                        data: {
                            evoucher_id: evoucher_id,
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
