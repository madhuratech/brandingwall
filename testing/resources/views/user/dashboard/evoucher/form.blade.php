@extends('user.layouts.layout', ['visible' => true])
@section('content')
@php
$route = $model->exists ? [USER_ROUTE_NAME_PREFIX . '.dashboard.flash-sale.update', $model->id] : USER_ROUTE_NAME_PREFIX . '.dashboard.evoucher.store';
@endphp
    <div class="page-content">
        <div class="container">
            @include('user.dashboard.includes.nav-header', ['user' => auth()->guard('web')->user()])
            <div class="row">
                <div class="col-lg-8">
                    <div class="block-box post-input-tab post-form">
                        
                        
                        <div class="widget-block widget-break-lg">
                            {{ Form::open(['route' => $route, 'method' => $model->exists ? 'PUT' : 'POST', 'id' => 'post-form', 'files' => true]) }}
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <ul class="nav nav-tabs" role="tablist" id="article-tab">
                                <li  role="presentation" data-toggle="tooltip" data-placement="top"
                                    title="Create a new flash sale">
                                    <a class="nav-link active" role="tab" aria-selected="true"><i class="icofont-sale-discount"></i>Create a new Emart Voucher</a>
                                </li>                                
                            </ul>
                            
                        </div>
                        
                            <div class="px-3 my-3">
                                <h5>Common Elements</h5>
                                <div class="form-row">                                    
                                    <div class="form-group col-md-6">
                                        {{ Form::label('title', 'eVoucher Title') }}
                                        {{ Form::text('title', $model->title, ['class' => 'form-control', 'placeholder' => 'eVoucher Title']) }}
                                    </div> 
                                    <div class="form-group col-md-6">
                                        {{ Form::label('evoucher_value', 'Number of ReGET Reward Points') }}
                                        {{ Form::number('evoucher_value', $model->evoucher_value, ['class' => 'form-control', 'placeholder' => 'Number of ReGET Reward Points (eVoucher Value)']) }}
                                    </div> 
                                    <div class="form-group col-md-6">
                                        {{ Form::label('start_date', 'Start date') }}
                                        {{ Form::text('start_date', $model->start_date, ['class' => 'form-control datetimepicker-here', 'placeholder' => 'Start date']) }}
                                    </div>
                                    <div class="form-group col-md-6">
                                        {{ Form::label('expiry_date', 'Expiry date') }}
                                        {{ Form::text('expiry_date', $model->expiry_date, ['class' => 'form-control datetimepicker-here', 'placeholder' => 'Expiry date']) }}
                                    </div>      
                                    <div class="form-group  col-md-6">
                                        {{ Form::label('image', 'EVoucher Image') }}
                                        {{ Form::file('image', ['class' => 'form-control',  'accept' => 'image/png, image/jpeg']) }}
                                    </div> 
                                            
                                    <div class="form-group col-md-12">
                                        {!! HTML::decode(Form::label('keywords', 'Search Keywords <sub class="text-danger">180 Char allowed</sub>')) !!}
                                        {{ Form::text('keywords', $model->keywords, ['class' => 'form-control keyword_input', 'placeholder' => 'Search Keywords', "data-role" => "tagsinput"]) }}
                                    </div>                                                                 
                                    <div class="form-group col-md-12">
                                        {{ Form::label('target_location', 'Targeted Zones') }}
                                        {{ Form::select('target_location[]', $zones, $model->target_location, ['class' => 'select2', 'multiple' => true]) }}
                                        <br />
                                        <span id="target_location[]-error" class="invalid-feedback"
                                            style="display: inline;"></span>
                                    </div>
                                    <div class="form-group col-md-12">
                                        {{ Form::label('content', 'Order Pickup Location') }}
                                        {{ Form::textarea('pickup_location', $model->pickup_location, ['class' => 'form-control', 'placeholder' => 'Enter Pickup Location . . .', 'rows' => 3]) }}
                                    </div> 
                                  
                                    <div class="form-group col-md-12">
                                        {{ Form::label('content', 'Sale Description') }}
                                        {{ Form::textarea('description', $model->content, ['class' => 'form-control', 'placeholder' => 'Share what are you thinking . . .', 'rows' => 5]) }}
                                    </div>    
                                    <div class="form-group col-md-12">
                                        {{ Form::label('instruction_for_use', 'Instructions for use ') }}
                                        {{ Form::textarea('instruction_for_use', $model->instruction_for_use, ['class' => 'form-control', 'placeholder' => 'Share the instructions . . .', 'rows' => 5]) }}
                                    </div> 
                                    
                                    <div class="form-group col-md-12">
                                        {{ Form::label('content', 'Terms/Note') }}
                                        {{ Form::textarea('terms_note', $model->terms_note, ['class' => 'form-control', 'placeholder' => 'Share the Terms & Notes . . .', 'rows' => 5]) }}
                                    </div> 
                                </div>
                            </div>
                            
                        <div class="post-footer">                                
                            <div class="submit-btn float-right">
                               
                                <button type="submit" class="btn btn-primary">Save & submit</button>
                            </div>
                        </div>
                        {{ Form::close() }}                           
                       
                    </div>
                </div>
                <div class="col-lg-4 widget-block widget-break-lg">
                    @include('user.dashboard.profile.widget', ['user' => auth()->guard('web')->user()])                    
                    <div class="widget widget-banner">
                        <h3 class="item-title">Most Popular</h3>
                        <div class="item-subtitle">Circle Application</div>
                        <a href="#" class="item-btn">
                            <span class="btn-text">Register Now</span>
                            <span class="btn-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                    width="21px" height="10px">
                                    <path fill-rule="evenodd"
                                        d="M16.671,9.998 L12.997,9.998 L16.462,6.000 L5.000,6.000 L5.000,4.000 L16.462,4.000 L12.997,0.002 L16.671,0.002 L21.003,5.000 L16.671,9.998 ZM17.000,5.379 L17.328,5.000 L17.000,4.621 L17.000,5.379 ZM-0.000,4.000 L3.000,4.000 L3.000,6.000 L-0.000,6.000 L-0.000,4.000 Z" />
                                </svg>
                            </span>
                        </a>
                        <div class="item-img">
                            <img src="{{ asset('assets/user/media/figure/widget_banner_1.png') }}" alt="banner">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
   
@endsection
