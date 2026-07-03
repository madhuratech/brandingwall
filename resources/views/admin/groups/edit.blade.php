@extends('admin.layouts.layout')
@section('title','Edit Group')
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
@section('content')
@include('admin.layouts.errors')
<div class="card-body">
<form action="{{ route('admin.groups.update',$group) }}" method="POST" enctype="multipart/form-data">
<div class="container-fluid">
  @method('PUT')
  @include('admin.groups._form',['group'=>$group])
</div>
</form>
</div>
@endsection
