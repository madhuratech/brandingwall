@extends('admin.layouts.layout')
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
@section('title','Create Group')
@section('content')
<h2>Create Group</h2>
@include('admin.layouts.errors')
<form action="{{ route('admin.groups.store') }}" method="POST" enctype="multipart/form-data">
  <div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <!-- Dropdown Card Example -->
            <div class="card shadow mb-4 border-bottom-primary">
                <!-- Card Header - Dropdown -->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  
                    <div class="dropdown no-arrow">
                        <a href="{{ route(ADMIN_ROUTE_NAME_PREFIX.'.groups.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                            <i class="fas fa-list fa-sm text-white-50"></i> Groups List
                        </a>
                    </div>
                </div>               
              @include('admin.groups._form')
            </div>
        </div>
    </div>
</div>
<!-- /.container-fluid -->
@endsection

</form>
