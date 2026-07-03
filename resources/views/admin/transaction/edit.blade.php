@extends('admin.layouts.layout')
@section('content')
@section('title', 'Shopkeeper Management')
<!-- Begin Page Content -->
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <!-- Dropdown Card Example -->
            <div class="card shadow mb-4 border-bottom-primary">
                <!-- Card Header - Dropdown -->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Edit Shopkeeper</h6>
                    <div class="dropdown no-arrow">
                        <a href="{{ route(ADMIN_ROUTE_NAME_PREFIX.'.shopkeeper.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                            <i class="fas fa-list fa-sm text-white-50"></i> Shopkeepers List
                        </a>
                    </div>
                </div>
                @include('admin.shopkeeper.form', ['route' => [ADMIN_ROUTE_NAME_PREFIX.'.shopkeeper.update', $model->shop_keeper_id], 'method' => 'put' ])
            </div>
        </div>
    </div>
</div>
<!-- /.container-fluid -->
@endsection
