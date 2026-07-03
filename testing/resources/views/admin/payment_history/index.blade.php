@extends('admin.layouts.layout')
@section('content')
@section('title', 'Payment Master')
<!-- Begin Page Content -->
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <!-- Dropdown Card Example -->
            <div class="card shadow mb-4 border-bottom-primary">
                <!-- Card Header - Dropdown -->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Payment Master List</h6>
                </div> 
                <div class="table-responsive">
                        <a  class="btn btn-primary "  href = "{{ URL::to('admin/payment_history/create') }}"
                        style = "float:right;margin-right: 23px;margin-top: 10px;">ADD</a></br></br>
                <!-- Card Body -->
                <div class="card-body">
                    <table class="table table-" id="" width="100">
                        <th>S.No</th>
                        <th>Client Name</th>
                        <th>Total Leads</th>
                        <th>Commission Amount</th>
                        <th>Total Amount</th>
                        <th>Paid Amount</th>
                        <th>Pending Amount</th>
                        {{-- <th>Actions</th> --}}
                        <tbody>
                           
                            @foreach($datas as $key => $data)
                            
                            <tr>
                                <td>{{ $key +1 }}</td>
                                <td>{{ $data->company_name }}</td>
                                <td>{{ $data->total_leads }}</td>
                                <td>{{ $data->commission_amt }}</td>
                                <td>{{ $data->commission_amt*$data->total_leads }}</td>
                                <td>{{ ($data->commission_amt*$data->total_leads) - ($data->balance) }}</td>
                                <td>{{ $data->balance }}</td>
                                {{-- <td class=" text-center">
                                    <a href="#" class="btn btn-info btn-circle btn-sm table_action_show" >
                                        <i class="fas fa-eye"></i>
                                    </a>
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
<!-- /.container-fluid -->
 <!-- Modal -->

@endsection
@push('scripts')

@endpush
