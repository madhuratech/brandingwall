@extends('admin.layouts.layout')
@section('title','Create Member')

@section('content')
@include('admin.layouts.errors')
<form action="{{ route('admin.members.store') }}" method="POST">
  <div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <!-- Dropdown Card Example -->
            <div class="card shadow mb-4 border-bottom-primary">
                <!-- Card Header - Dropdown -->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  
                    <div class="dropdown no-arrow">
                        <a href="{{ route(ADMIN_ROUTE_NAME_PREFIX.'.members.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                            <i class="fas fa-list fa-sm text-white-50"></i> Members List
                        </a>
                    </div>
                </div>               
                @include('admin.members._form',['groups'=>$groups])
            </div>
        </div>
    </div>
</div>
<!-- /.container-fluid -->

</form>

@endsection
