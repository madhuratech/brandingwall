@extends('admin.layouts.layout')

@section('content')
    @include('admin.flashsales.form', [
        'action' => route('admin.flashsales.store'),
        'method' => 'POST',
        'flashsale' => null, // No flash sale for create
        'levels' => [],
    ])
@endsection