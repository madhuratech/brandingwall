@extends('user.layouts.layout', ['visible' => true])
@section('content')
@php
$route = $model->exists ? [USER_ROUTE_NAME_PREFIX . '.dashboard.evoucher.update', $model->id] : USER_ROUTE_NAME_PREFIX . '.dashboard.evoucher.store';
@endphp
    <div class="page-content">
        <div class="container">
            @include('user.dashboard.includes.nav-header', ['user' => auth()->guard('web')->user()])
            <div class="row">
                <div class="col-lg-12">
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
                                        {{ Form::text('end_date', $model->end_date, ['class' => 'form-control datetimepicker-here', 'placeholder' => 'Expiry date']) }}
                                    </div>      
                                    <div class="form-group  col-md-6">
                                        {{ Form::label('media', 'EVoucher Image') }}
                                        {{ Form::file('media', ['class' => 'form-control',  'accept' => 'image/png, image/jpeg']) }}
                                        @if(!empty($model->image))
                                            <img src = "{{\App\Services\ImageUploadService::resolveUrl($model->image)}}" width="100px">
                                        @endif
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
                                        {{ Form::textarea('description', $model->description, ['class' => 'form-control', 'placeholder' => 'Share what are you thinking . . .', 'rows' => 5]) }}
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
               
            </div>
        </div>
    </div>
    
   
@endsection
