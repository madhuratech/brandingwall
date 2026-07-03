@extends('admin.layouts.layout')
@section('content')
@section('title', 'Package Management')
<!-- Begin Page Content -->
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <!-- Dropdown Card Example -->
            <div class="card shadow mb-4 border-bottom-primary">
                <!-- Card Header - Dropdown -->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Package List</h6>      
                    <div class="dropdown" id="toggle-status" style="display: none;">
                        <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownStatusButton" data-action="{{ route(ADMIN_ROUTE_NAME_PREFIX.'.package.status') }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Action
                        </button>
                        <div class="dropdown-menu animated--fade-in" aria-labelledby="dropdownStatusButton">
                            <a class="dropdown-item" href="javascript:" data-status="{{ITEM_STATUS_ACTIVE}}">Active</a>
                            <a class="dropdown-item" href="javascript:" data-status="{{ITEM_STATUS_INACTIVE}}">Inactive</a>
                        </div>
                    </div>                
                </div>
                <!-- Card Body -->
                <div class="card-body">
                    <div class="table-responsive">
                    <a  class="btn btn-primary "  href = "{{ URL::to('admin/package/create') }}"
                    style = "float:right;margin-right: 23px;margin-top: 10px;">ADD</a></br></br>
                        {!! $dataTable->table() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.container-fluid -->
@endsection
@push('scripts')
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.0.1/css/buttons.dataTables.min.css">
<!--<script src="https://cdn.datatables.net/buttons/2.0.1/js/dataTables.buttons.min.js"></script>-->
<!--<script src="{{ asset('vendor/datatables/buttons.server-side.js') }}"></script>-->
{!! $dataTable->scripts() !!}
@endpush
