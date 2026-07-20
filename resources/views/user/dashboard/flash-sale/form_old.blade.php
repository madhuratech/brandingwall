@extends('user.layouts.layout', ['visible' => true])
@section('content')
@php
$route = $model->exists ? [USER_ROUTE_NAME_PREFIX . '.dashboard.flash-sale.update', $model->flash_sale_id] : USER_ROUTE_NAME_PREFIX . '.dashboard.flash-sale.store';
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
                                <li class="nav-item" role="presentation" data-toggle="tooltip" data-placement="top"
                                    title="Create a new flash sale">
                                    <a class="nav-link active" role="tab" aria-selected="true"><i class="icofont-sale-discount"></i>Create a new flash sale</a>
                                </li>                                
                            </ul>
                            
                            <div class="tab-content px-3 my-3">
                                <div class="form-row sale_form" >
                                    <input type="hidden" name="level[]" value="1">
                                    <div class="form-group col-md-6">
                                        {{ Form::label('title', 'Title') }}
                                        {{ Form::text('title[]', $model->title, ['class' => 'form-control', 'placeholder' => 'Sale Title']) }}
                                    </div>
                                    <div class="form-group col-md-6">
                                        {{ Form::label('usage_limit', 'Usage Limit') }}
                                        {{ Form::text('usage_limit[]', $model->usage_limit, ['class' => 'form-control', 'placeholder' => 'Usage Limit']) }}
                                    </div>
                                    <div class="form-group col-md-6">
                                        {{ Form::label('sale_type', 'Sale Type') }}
                                        {{ Form::select('sale_type[]', [
                                            1 => "Offer Price",
                                            2 => "Discount Percentage",
                                            3 => "Discount Value"
                                        ], $model->sale_type, ['class' => 'custom-select sale_type', 'placeholder' => '--Sale Type--']) }}
                                    </div>
                                    <div class="form-group col-md-6 " style="display:none">
                                        {{ Form::label('discount', 'Offer Percent') }}
                                        {{ Form::number('discount[]', $model->discount, ['class' => 'form-control discount', 'placeholder' => 'Discount']) }}
                                    </div>
                                    <div class="form-group col-md-6 " style="display:none">
                                        {{ Form::label('sale_amount', 'Offer Price') }}
                                        {{ Form::number('sale_amount[]', $model->sale_amount, ['class' => 'form-control sale_amount', 'placeholder' => 'Selling Cost']) }}
                                    </div>
                                    <div class="form-group col-md-6">
                                        {{ Form::label('offer_id', 'Offer ID') }}
                                        {{ Form::number('offer_id[]', $model->offer_id, ['class' => 'form-control', 'placeholder' => 'Offer ID']) }}
                                    </div>
                                    <div class="form-group col-md-6">
                                        {{ Form::label('coupon_code', 'Coupon Code') }}
                                        {{ Form::text('coupon_code[]', $model->coupon_code, ['class' => 'form-control', 'placeholder' => 'Coupon Code']) }}
                                    </div>
                               
                                </div>

                                <div class="block-box post-view mt-3">
                                    <div class="post-body p-0">
                                        @if ($model->media_path)
                                            <ul class="post-img-list">
                                               
                                                    <li>
                                                        @if ((int) $model->media_type === 1)
                                                            <img src="{{ \App\Services\ImageUploadService::resolveUrl($model->media_path) }}"
                                                                alt="{{ $model->article_title }}">
                                                        @endif
                                                    </li>
                                            </ul>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <hr>
                            
                        </div>
                        
                        <div class="px-3 my-3">
                            <h5>Common Elements</h5>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    {{ Form::label('pre_booking', 'Pre Booking') }}
                                    {{ Form::select('pre_booking', [
                                        1 => "Not Available",
                                        2 => "Available"
                                    ], $model->pre_booking, ['class' => 'custom-select pre_booking']) }}
                                </div>  
                                <div class="form-group col-md-6">
                                    {{ Form::label('additional_order', 'Additional Order') }}
                                    {{ Form::select('additional_order', [
                                        1 => "Not Available",
                                        2 => "Available"
                                    ], $model->additional_order, ['class' => 'custom-select additional_order']) }}
                                </div>  
                                <div class="form-group col-md-6">
                                    {{ Form::label('navigation_link', 'Navigation Link') }}
                                    {{ Form::text('navigation_link', $model->navigation_link, ['class' => 'form-control', 'placeholder' => 'Navigate to your website']) }}
                                </div>        
                                <div class="form-group  col-md-6">
                                    {{ Form::label('media', 'Flash Sale Image') }}
                                    {{ Form::file('media', ['class' => 'form-control',  'accept' => 'image/png, image/jpeg']) }}
                                </div>                                                            
                                    
                                <div class="form-group col-md-6">
                                    {{ Form::label('amount', 'Actual Price') }}
                                    {{ Form::number('amount', $model->amount, ['class' => 'form-control', 'placeholder' => 'Amount']) }}
                                </div>
                                <div class="form-group col-md-6">
                                    {{ Form::label('Additional Order Price', 'Additional Order Price') }}
                                    {{ Form::number('additional_order_price', $model->additional_order_price, ['class' => 'form-control', 'placeholder' => 'Additional Order Price']) }}
                                </div>
                                <div class="form-group col-md-6">
                                    {{ Form::label('start_date', 'Start date') }}
                                    {{ Form::text('start_date', $model->start_date, ['class' => 'form-control datetimepicker-here', 'placeholder' => 'Start date']) }}
                                </div>
                                <div class="form-group col-md-6">
                                    {{ Form::label('expiry_date', 'Expiry date') }}
                                    {{ Form::text('expiry_date', $model->expiry_date, ['class' => 'form-control datetimepicker-here', 'placeholder' => 'Expiry date']) }}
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
                                    {{ Form::textarea('content', $model->content, ['class' => 'form-control', 'placeholder' => 'Share what are you thinking . . .', 'rows' => 5]) }}
                                </div>    
                                <div class="form-group col-md-12">
                                    {{ Form::label('content', 'Instructions for use ') }}
                                    {{ Form::textarea('instruction_for_use', $model->instruction_for_use, ['class' => 'form-control', 'placeholder' => 'Share the instructions . . .', 'rows' => 5]) }}
                                </div> 
                                
                                <div class="form-group col-md-12">
                                    {{ Form::label('content', 'Terms/Note') }}
                                    {{ Form::textarea('terms_note', $model->terms_note, ['class' => 'form-control', 'placeholder' => 'Share the Terms & Notes . . .', 'rows' => 5]) }}
                                </div> 

                                <div class="form-group  col-md-6">
                                    {{ Form::label('qr_image', 'QR Image') }}
                                    {{ Form::file('qr_image', ['class' => 'form-control',  'accept' => 'image/png, image/jpeg']) }}
                                </div>   
                            </div>
                        </div>
                        <div class="post-footer">                                
                            <div class="submit-btn float-right">
                                <?php $segment = request()->segment(3); ?>
                                @if($segment == 'create')
                                <button class="btn btn-secondary add_more" data-level="1" type="button">Add New Level</button>
                                @endif
                                <button type="submit" class="btn btn-primary">Save & submit</button>
                            </div>
                        </div>
                        {{ Form::close() }}
                            
                       
                    </div>
                </div>
                {{-- <div class="col-lg-4 widget-block widget-break-lg">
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
                </div> --}}
            </div>
        </div>
    </div>
    @push('script')
        <script>
            $(document).ready(function() {                                               
                $('.keyword_input').tagsinput('items');
                // loadSaleTypes();
                $(document).on('change','.sale_type',function(){
                    // loadSaleTypes();
                    if(parseInt($(this).val()) === 2) {
                        $(this).closest('div').parent('.sale_form').find('.discount').closest('.form-group').show();
                        $(this).closest('div').parent('.sale_form').find('.sale_amount').closest('.form-group').hide();
                    } else {
                        $(this).closest('div').parent('.sale_form').find('.discount').closest('.form-group').hide();
                        $(this).closest('div').parent('.sale_form').find('.sale_amount').closest('.form-group').show();
                    }
                });
            });
            
            @if($segment == 'create')
            $(document).ready(function() {
              
                $('.add_more').on('click',function(){
                    var level = $(this).attr('data-level'); // Read the attribute using attr
                    level = parseInt(level) + 1; // Increment the level
                    $(this).attr('data-level', level);
                    
                    var html = `<div class="new_level">
                                <hr><br>
                                <h5>Next Level</h5>
                                <div class="form-row sale_form" >
                                    <input type="hidden" name="level[]" value="${level}">
                                    <div class="form-group col-md-6">
                                        <labe>Title</label>
                                        <input type="text" name="title[]" class="form-control focus-field" placeholder="Sale Title">
                                    </div>
                                    
                                    <div class="form-group col-md-6">
                                        <labe>Usage Limit</label>
                                        <input type="number" name="usage_limit[]" class="form-control" placeholder="Usage Limit">
                                    </div>
                                    
                                    <div class="form-group col-md-6">
                                        <labe>Sale type</label>
                                        <select class="custom-select sale_type" name="sale_type[]" placeholder="--Sale Type--">
                                            <option value="">--Sale Type--</option>
                                            <option value="1">Offer Price</option>
                                            <option value="2">Discount Percentage</option>
                                            <option value="3">Discount Value</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <labe>Offer Percent</label>
                                        <input type="number" name="discount[]" class="form-control discount" placeholder="Discount Percentage">
                                    </div>
                                    
                                    <div class="form-group col-md-6">
                                        <labe>Selling Cost</label>
                                        <input type="number" name="sale_amount[]" class="form-control sale_amount" placeholder="Selling Cost">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <labe>Offer ID</label>
                                        <input type="number" name="offer_id[]" class="form-control" placeholder="Offer ID">
                                    </div>
                                    
                                    <div class="form-group col-md-6">
                                        <labe>Coupon Code</label>
                                        <input type="text" name="coupon_code[]" class="form-control" placeholder="Coupon Code">
                                    </div>
                                    
                                </div><br><button class="btn btn-danger remove" type="button">Remove</button></div>`;
                   // $('.tab-content').append(html);
                    $('.dropify').dropify();
                    var newElement = $(html);
                    $('.tab-content').append(newElement);
                    // Ensure focus happens after appending
                    setTimeout(function () {
                            $('.focus-field').last().focus();
                        }, 100);
                })
                
            });

            $(document).on('click','.remove',function(){
                $(this).parent('.new_level').remove();
            })
            @endif
        </script>
        
      
    @endpush
    <style>
        .dropify-wrapper {
            height: 135px;
        }
    </style>
   
@endsection
