@extends('admin.layouts.layout')
@section('title', isset($banner) ? 'Edit Banner' : 'Create Banner')
@section('content')
    @include('admin.layouts.errors')
    <form action="{{ isset($banner) ? route('admin.banners.update', ['banner' => $banner->id]) : route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($banner))
            @method('PUT')
        @endif
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card shadow mb-4 border-bottom-primary">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <div class="dropdown no-arrow">
                                <a href="{{ route(ADMIN_ROUTE_NAME_PREFIX.'.banners.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                                    <i class="fas fa-list fa-sm text-white-50"></i> Banners List
                                </a>
                            </div>
                        </div>
                        @include('admin.banners._form', ['banner' => $banner ?? null])
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

