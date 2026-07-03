@extends('user.layouts.layout', ['visible' => true])
@section('content')
    <div class="page-content">
        <div class="container">
            @include('user.dashboard.includes.nav-header', ['user' => auth()->guard('web')->user()])
            <div class="row justify-content-center">
                <div class="col-lg-4">
                    <div class="widget widget-banner product-box">
                        <h3 class="item-title">{{ $package->package_name }}</h3>
                        <div class="item-subtitle">{{ $package->validity_days }} Days & {{ $package->post_count }} Post</div>
                        <div class="product-content">
                            <p class="product-price">{{ moneyFormat($package->amount) }}</p>
                        </div>
                        <img src="{{ asset('assets/common/payment-qr.jpeg') }}" />
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="product-content card card-body">
                        {{ Form::open(['route' => [USER_ROUTE_NAME_PREFIX . '.dashboard.package.subscribe', [$package->package_id]], 'files' => true, 'method' => 'POST', 'id' => 'package-subscribe-form']) }}
                        <div class="form-row">
                            <div class="alert alert-info" role="alert">
                                Kindly scan QR code and Pay amount! To Activate Please Submit following details.
                            </div>
                            <div class="form-group col-md-12">
                                {{ Form::label('reference_id', 'Reference Transaction ID') }}
                                {{ Form::text('reference_id', null, ['class' => 'form-control', 'placeholder' => 'Reference Transaction ID']) }}
                            </div>
                            <div class="form-group col-md-12">
                                {{ Form::label('from_id', 'From ID (UPI or Account Number)') }}
                                {{ Form::text('from_id', null, ['class' => 'form-control', 'placeholder' => 'From ID']) }}
                            </div>
                            <div class="form-group col-md-12">
                                {{ Form::label('transaction_datetime', 'Transaction Date and Time') }}
                                {{ Form::text('transaction_datetime', null, ['class' => 'form-control datetimepicker-here', 'placeholder' => 'Transaction Date and Time']) }}
                            </div>
                            <div class="form-group col-md-12">
                                {{ Form::label('transaction_file', 'Upload Receipt (optional)') }}
                                {{ Form::file('transaction_file', ['class' => 'form-control', 'placeholder' => 'Upload Receipt']) }}
                            </div>
                            <button type="submit" class="btn btn-primary float-right">Submit</button>
                        </div>
                        {{ Form::close() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    @push('script')
        {!! JsValidator::formRequest('App\Http\Requests\User\SubscribeRequest', '#package-subscribe-form') !!}
    @endpush
@endsection
