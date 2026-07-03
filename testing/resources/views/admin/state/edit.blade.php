@extends('admin.layouts.layout')
@section('content')
@section('title', 'State Management')
<!-- Begin Page Content -->
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <!-- Dropdown Card Example -->
            <div class="card shadow mb-4 border-bottom-primary">
                <!-- Card Header - Dropdown -->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Edit State</h6>
                    <div class="dropdown no-arrow">
                        <a href="{{ route(ADMIN_ROUTE_NAME_PREFIX.'.state.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                            <i class="fas fa-list fa-sm text-white-50"></i> State List
                        </a>
                    </div>
                </div>
                @include('admin.state.form', ['route' => [ADMIN_ROUTE_NAME_PREFIX.'.state.update', $model->state_id], 'method' => 'put' ])
            </div>
        </div>
    </div>
</div>
<!-- /.container-fluid -->
@endsection
