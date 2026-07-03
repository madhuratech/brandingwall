{{-- Extend the create view --}}
@extends('admin.flashsales.create')

@section('content')
    @include('admin.flashsales.form', [
        'action' => route('admin.flashsales.update', $flashsale),
        'method' => 'PUT',
        'flashsale' => $flashsale,
        'levels' => $flashsale->levels,
    ])
@endsection