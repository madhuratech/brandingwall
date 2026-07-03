@extends('user.layouts.layout', ['visible' => true])
@section('content')
    <div class="page-content">
        <div class="container">
            @include('user.dashboard.includes.nav-header', ['user' => auth()->guard('web')->user()])
            @if (session('info'))
                <div class="alert alert-info" role="alert">
                    <h4 class="alert-heading">Please Note. Info!</h4>
                    {{ session('info') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
            <div class="row">
                <div class="col-lg-12">
                    <div class="widget widget-user-about">
                        <div class="block-box post-input-tab custom-tab">
                            {{-- <ul class="nav nav-tabs" role="tablist">
                                <li class="nav-item" role="presentation" data-toggle="tooltip" data-placement="top"
                                    title="General Info">
                                    <a class="nav-link active{{ !request()->step || (int) request()->step === 1 ? '' : '' }}"
                                        data-toggle="tab" href="#general_details" ><i
                                            class="icofont-copy"></i>General Details</a>
                                </li> 
                                <li class="nav-item" role="presentation" data-toggle="tooltip" data-placement="top"
                                    title="Address Info">
                                    <a class="nav-link {{ (int) request()->step === 2 ? 'active' : '' }}" data-toggle="tab"
                                        href="#post-media" role="tab"
                                        aria-selected="{{ (int) request()->step === 2 ? 'true' : 'false' }}"><i
                                            class="icofont-image"></i>Address Details</a>
                                </li>
                                <li class="nav-item" role="presentation" data-toggle="tooltip" data-placement="top"
                                    title="Social Media">
                                    <a class="nav-link {{ (int) request()->step === 3 ? 'active' : '' }}" data-toggle="tab"
                                        href="#post-blog" role="tab"
                                        aria-selected="{{ (int) request()->step === 3 ? 'true' : 'false' }}"><i
                                            class="icofont-list"></i>Social Media</a>
                                </li>
                            </ul> --}}
                            
                            <div class="tab-content">
                                <div class="tab-pane fade show active"
                                    id="general_details" role="tabpanel">
                                    {{ Form::model($model, ['route' => USER_ROUTE_NAME_PREFIX . '.dashboard.profile.personal', 'method' => 'POST', 'files' => true, 'id' => 'profile-personal-form']) }}
                                    <div class="form-row">
                                        {{ Form::hidden('user_id', $model->user_id) }}
                                        <div class="form-group col-md-6">
                                            {{ Form::label('name', 'User name') }}
                                            {{ Form::text('name', $model->name, ['class' => 'form-control', 'placeholder' => 'User Name', 'required' => true]) }}
                                        </div>
                                       
                                        <div class="form-group col-md-6">
                                            {{ Form::label('email', 'Email Address') }}
                                            {{ Form::text('email', $model->email, ['class' => 'form-control', 'placeholder' => 'Email Address', 'required' => true]) }}
                                        </div>
                                        <div class="form-group col-md-6">
                                            {{ Form::label('phone_number', 'Phone Number') }}
                                            {{ Form::number('phone_number', $model->phone_number, ['class' => 'form-control', 'placeholder' => 'Phone Number', 'required' => true]) }}
                                        </div>
                                      
                                         <div class="form-group col-md-6">
                                            {{ Form::label('cover_img', 'Cover Image (W: 1170px, H: 340px)') }}
                                            {{ Form::file('cover_img', ['class' => 'form-control', 'placeholder' => 'Cover Iamge', 'required' => $model->cover_img ? false : true]) }}
                                        </div> 
                                      
                                        <div class="form-group col-md-6">
                                            {{ Form::label('profile_img', 'Profile Picture (W: 115px, H:115px)') }}
                                            {{ Form::file('profile_img', ['class' => 'form-control', 'placeholder' => 'Profile Picture', 'required' => $model->profile_img ? false : true]) }}
                                        </div>
                                       <div class="form-group col-md-6">
                                            {{ Form::label('facebook_link', 'Facebook Link') }}
                                            {{ Form::text('facebook_link', $model->facebook_link, ['class' => 'form-control', 'placeholder' => 'Facebook Link']) }}
                                        </div>
                                        <div class="form-row">
                                            {{ Form::hidden('user_id', $model->user_id) }}
                                            <div class="form-group col-md-6">
                                                {{ Form::label('country_id', 'Select Country') }}
                                                {{ Form::select('country_id', $countryList, $model->country_id, ['class' => 'custom-select', 'id' => 'country_dropdown', 'placeholder' => 'Select Country']) }}
                                            </div>
                                            <div class="form-group col-md-6">
                                                {{ Form::label('state_id', 'Select State') }}
                                                {{ Form::select('state_id', $stateList, $model->state_id, ['class' => 'custom-select', 'id' => 'state_dropdown', 'placeholder' => 'Select State']) }}
                                            </div>
    
                                            <div class="form-group col-md-6">
                                                {{ Form::label('city_id', 'Select City') }}
                                                {{ Form::select('city_id', $cityList, $model->city_id, ['class' => 'custom-select', 'id' => 'city_dropdown', 'placeholder' => 'Select City']) }}
                                            </div>
    
                                            <div class="form-group col-md-6">
                                                {{ Form::label('address_line_1', 'Address Line 1') }}
                                                {{ Form::text('address_line_1', $model->address_line_1, ['class' => 'form-control', 'placeholder' => 'Address Line 1']) }}
                                            </div>
    
                                            <div class="form-group col-md-6">
                                                {{ Form::label('address_line_2', 'Address Line 2') }}
                                                {{ Form::text('address_line_2', $model->address_line_2, ['class' => 'form-control', 'placeholder' => 'Address Line 2']) }}
                                            </div>
    
                                            <div class="form-group col-md-6">
                                                {{ Form::label('pincode', 'Pincode') }}
                                                {{ Form::text('pincode', $model->pincode, ['class' => 'form-control', 'placeholder' => 'Pincode']) }}
                                            </div>
                                            
                                        </div>
                                    </div>
                                    <div class="mt-4">
                                        <button type="reset" class="btn btn-secondary">Reset</button>
                                        <button type="submit" class="btn btn-primary float-right">Submit</button>
                                    </div>
                                    {{ Form::close() }}
                                </div>
                                {{-- <div class="tab-pane fade {{ (int) request()->step === 2 ? 'show active' : '' }}"
                                    id="post-media" role="tabpanel">
                                    {{ Form::model($model, ['route' => USER_ROUTE_NAME_PREFIX . '.dashboard.profile.address', 'method' => 'POST', 'files' => true, 'id' => 'address-profile-form']) }}
                                    
                                    <button type="reset" class="btn btn-secondary">Reset</button>
                                    <button type="submit" class="btn btn-primary float-right">Submit</button>
                                    {{ Form::close() }}
                                </div> --}}
                                {{-- <div class="tab-pane fade {{ (int) request()->step === 3 ? 'show active' : '' }}"
                                    id="post-blog" role="tabpanel">
                                    {{ Form::open(['route' => USER_ROUTE_NAME_PREFIX . '.dashboard.profile.social-media', 'method' => 'POST', 'id' => 'profile-social-media-form']) }}
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            {{ Form::label('facebook_link', 'Facebook Link') }}
                                            {{ Form::text('facebook_link', $model->facebook_link, ['class' => 'form-control', 'placeholder' => 'Facebook Link']) }}
                                        </div>
                                        <div class="form-group col-md-6">
                                            {{ Form::label('twitter_link', 'Twitter Link') }}
                                            {{ Form::text('twitter_link', $model->twitter_link, ['class' => 'form-control', 'placeholder' => 'Twitter Link']) }}
                                        </div>
                                        <div class="form-group col-md-6">
                                            {{ Form::label('youtube_link', 'Youtube Link') }}
                                            {{ Form::text('youtube_link', $model->youtube_link, ['class' => 'form-control', 'placeholder' => 'Youtube Link']) }}
                                        </div>
                                        <div class="form-group col-md-6">
                                            {{ Form::label('instagram_link', 'Instagram Link') }}
                                            {{ Form::text('instagram_link', $model->instagram_link, ['class' => 'form-control', 'placeholder' => 'Instagram Link']) }}
                                        </div>
                                        <div class="form-group col-md-6">
                                            {{ Form::label('whatsapp_link', 'Whatsapp Link') }}
                                            {{ Form::text('whatsapp_link', $model->whatsapp_link, ['class' => 'form-control', 'placeholder' => 'Whatsapp Link']) }}
                                        </div>
                                        <div class="form-group col-md-6">
                                            {{ Form::label('website', 'Website Link') }}
                                            {{ Form::text('website', $model->website, ['class' => 'form-control', 'placeholder' => 'Website Link']) }}
                                        </div>
                                    </div>
                                    <button type="reset" class="btn btn-secondary">Reset</button>
                                    <button type="submit" class="btn btn-primary float-right">Submit</button>
                                    {{ Form::close() }}
                                </div> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @push('script')
        <script>
            $(document).ready(function() {

                $('#country_dropdown').change(function(e) {
                    let value = $(this).val();
                    loadStates(value)
                });
                $('#state_dropdown').change(function(e) {
                    let value = $(this).val();
                    loadCities(value);
                });

                function loadStates(countryId) {
                    $("#state_dropdown").find('option').remove();
                    $.ajax({
                        url: "{{ route(USER_ROUTE_NAME_PREFIX . '.state.index') }}",
                        type: 'GET',
                        data: {
                            country_id: countryId
                        },
                        success: function(data) {
                            $.each(data, function(key, value) {
                                $('#state_dropdown')
                                    .append($("<option></option>")
                                        .attr("value", value.id)
                                        .text(value.text));
                            });
                            loadCities($("#state_dropdown").val());
                        }
                    });
                }

                function loadCities(stateId) {
                    $("#city_dropdown").find('option').remove();
                    $.ajax({
                        url: "{{ route(USER_ROUTE_NAME_PREFIX . '.city.index') }}",
                        type: 'GET',
                        data: {
                            state_id: stateId
                        },
                        success: function(data) {
                            $.each(data, function(key, value) {
                                $('#city_dropdown')
                                    .append($("<option></option>")
                                        .attr("value", value.id)
                                        .text(value.text));
                            });
                        }
                    });
                }
            });
        </script>
        {{-- {!! JsValidator::formRequest('App\Http\Requests\User\ProfilePersonalRequest', '#profile-personal-form') !!}
        {!! JsValidator::formRequest('App\Http\Requests\User\ProfileAddressRequest', '#address-profile-form') !!}
        {!! JsValidator::formRequest('App\Http\Requests\User\PersonalSocialMediaRequest', '#profile-social-media-form') !!} --}}
    @endpush
@endsection
