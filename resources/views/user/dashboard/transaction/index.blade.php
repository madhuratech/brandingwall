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
                                <h3>Transaction history</h3>
                            </div>
                        </div>
                        <div class="card-body">
                            <table class="table">
                                <thead class="thead-dark">
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Package Name</th>
                                        <th scope="col">Paid Amount</th>
                                        <th scope="col">Date & Time</th>
                                        <th scope="col">Reference ID</th>
                                        <th scope="col">From ID</th>
                                        <th scope="col">Uploaded File</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($model as $key => $item)
                                        <tr>
                                            <th scope="row">{{ $key + 1 }}</th>
                                            <td>{{ $item->package_name }}</td>
                                            <td>{{ $item->amount_paid }}</td>
                                            <td>{{ $item->transaction_datetime }}</td>
                                            <td>{{ $item->reference_id }}</td>
                                            <td>{{ $item->from_id }}</td>
                                            <td>
                                                @if ($item->transaction_file)
                                                    <a style="text-align: center"
                                                        href="{{ \App\Services\ImageUploadService::resolveUrl($item->transaction_file) }}"><i
                                                            class="icofont-download"></i> Download</a>
                                                @else
                                                    Nill
                                                @endif
                                            </td>
                                            <td>{{ transactionStatus($item->status) }}</td>
                                            <td>
                                                <button type="button" class="btn btn-info btn-sm view-transaction"
                                                    transaction_id="{{ $item->transaction_id }}">
                                                    <i class="icofont-eye-alt"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            {{ $model->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="transactionModalToggle" aria-hidden="true" aria-labelledby="transactionModalToggleLabel"
        tabindex="-1">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="passwordModalToggleLabel">Transaction Detail</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    
                </div>
            </div>
        </div>
    </div>
    @push('script')
        <script>
            $(document).ready(function() {
                $('.view-transaction').click(function() {
                    let transactionId = $(this).attr('transaction_id');
                    $.ajax({
                        type: 'get',
                        url: "{{ route(USER_ROUTE_NAME_PREFIX . '.dashboard.transaction.show') }}",
                        data: {
                            transaction_id: transactionId
                        },
                        success: function(result) {
                            
                            if (result.status === 200) {
                                $('#transactionModalToggle').modal('show');
                                $('#transactionModalToggle .modal-body').html(result.html);
                            } else {
                                toastr.error(result.message, 'Sorry!');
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
