@extends('admin.layouts.layout')
@section('content')
<div class="card-body"><div class="container-fluid">
<form action="{{ $member->exists ? route('admin.members.update', $member->id) : route('admin.members.store') }}" method="POST">
   @csrf
   @if($member->exists)
     @method('PUT')
   @endif
  @include('admin.members._form',['groups'=>$groups,'member'=>$member])
  </div>
</form>
</div>
@endsection
 