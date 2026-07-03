@extends('admin.layouts.layout')
@section('content')
@section('title', 'Leads Cost Management')
<!-- Begin Page Content -->
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <!-- Dropdown Card Example -->
            <div class="card shadow mb-4 border-bottom-primary">
                <!-- Card Header - Dropdown -->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Leads Cost List</h6>      
                    
                </div> 
                <div class="table-responsive">
                        <a  class="btn btn-primary "  href = "{{ URL::to('admin/lead_cost/create') }}"
                        style = "float:right;margin-right: 23px;margin-top: 10px;">ADD</a></br></br>
                <!-- Card Body -->
                <div class="card-body">
                    
                   
                    {!! $dataTable->table() !!}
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
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.0.1/css/buttons.dataTables.min.css">
<!--<script src="https://cdn.datatables.net/buttons/2.0.1/js/dataTables.buttons.min.js"></script>-->
<!--<script src="{{ asset('vendor/datatables/buttons.server-side.js') }}"></script>-->
{!! $dataTable->scripts() !!}
@endpush
