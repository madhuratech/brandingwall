@extends('admin.layouts.layout')
@section('content')
@section('title', '403 - Forbidden')
<!-- Begin Page Content -->
<div class="container-fluid">

    <div class="text-center">
        <div class="error mx-auto" data-text="404">403</div>
        <p class="lead text-gray-800 mb-5">Forbidden</p>
        <p class="text-gray-500 mb-0">You don't have an access to this route...</p>
        <a href="{{ route(ADMIN_ROUTE_NAME_PREFIX.'.dashboard') }}">&larr; Back to Dashboard</a>
    </div>
   
</div>
<!-- /.container-fluid -->

@endsection