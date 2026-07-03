@extends('user.layouts.layout', ['visible' => true])
@section('content')
    <div class="page-content">
        <div class="container">
            @include('user.dashboard.includes.nav-header', ['user' => auth()->guard('web')->user()])
            <div class="widget-heading">
                <h3 class="widget-title">Create / Update Company Info</h3>
            </div>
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
                            <ul class="nav nav-tabs" role="tablist">
                                <li class="nav-item" role="presentation" data-toggle="tooltip" data-placement="top"
                                    title="General Info">
                                    <a class="nav-link {{ (!request()->step || (int)request()->step === 1) ? 'active' : ''}}" data-toggle="tab" href="#post-status" role="tab"
                                        aria-selected="{{ (!request()->step || (int)request()->step === 1) ? 'true' : 'false'}}"><i class="icofont-copy"></i>General Details</a>
                                </li>
                                <li class="nav-item" role="presentation" data-toggle="tooltip" data-placement="top"
                                    title="Address Info">
                                    <a class="nav-link {{ ((int)request()->step === 2) ? 'active' : '' }}" data-toggle="tab" href="#post-media" role="tab"
                                        aria-selected="{{ ((int)request()->step === 2) ? 'true' : 'false' }}"><i class="icofont-image"></i>Address Details</a>
                                </li>
                                <li class="nav-item" role="presentation" data-toggle="tooltip" data-placement="top"
                                    title="Contact Info">
                                    <a class="nav-link {{ ((int)request()->step === 3) ? 'active' : '' }}" data-toggle="tab" href="#post-blog" role="tab"
                                        aria-selected="{{ ((int)request()->step === 3) ? 'true' : 'false' }}"><i class="icofont-list"></i>Contact Info</a>
                                </li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane fade {{ (!request()->step || (int)request()->step === 1) ? 'show active' : ''}}" id="post-status" role="tabpanel">
                                    {{ Form::open(['route' => USER_ROUTE_NAME_PREFIX . '.dashboard.company.general', 'method' => 'post', 'files' => true, 'id' => 'company-general-form']) }}
                                    <div class="form-row">
                                        {{ Form::hidden('company_id', $model->company_id) }}
                                        <div class="form-group col-md-6">
                                            {{ Form::label('company_name', 'Company name') }}
                                            {{ Form::text('company_name', $model->company_name, ['class' => 'form-control', 'placeholder' => 'Company Name']) }}
                                        </div>
                                        <div class="form-group col-md-6">
                                            {{ Form::label('business_type', 'Business Type') }}
                                            {{ Form::text('business_type', $model->business_type, ['class' => 'form-control', 'placeholder' => 'Business Type']) }}
                                        </div>
                                        <div class="form-group col-md-6">
                                            {{ Form::label('title', 'Caption') }}
                                            {{ Form::text('title', $model->title, ['class' => 'form-control', 'placeholder' => 'Caption']) }}
                                        </div>
                                        <div class="form-group col-md-6">
                                            {{ Form::label('comapny_logo', 'Company Logo (W: 115px, H:115px)') }}
                                            {{ Form::file('comapny_logo', ['class' => 'form-control', 'placeholder' => 'Company Logo']) }}
                                        </div>
                                        <div class="form-group col-md-6">
                                            {{ Form::label('cover_img', 'Cover Image (W: 1170px, H: 340px)') }}
                                            {{ Form::file('cover_img', ['class' => 'form-control', 'placeholder' => 'Cover Image']) }}
                                        </div>
                                        <div class="form-group col-md-6">
                                            {{ Form::label('registration_certificate', 'Registration Certificate') }}
                                            {{ Form::file('registration_certificate', ['class' => 'form-control', 'placeholder' => 'Registration Certificate']) }}
                                        </div>

                                        <div class="form-group col-md-6">
                                            {{ Form::label('gst_pan', 'GST / PAN Number') }}
                                            {{ Form::text('gst_pan', $model->gst_pan, ['class' => 'form-control', 'placeholder' => 'GST / PAN Number']) }}
                                        </div>
                                        <div class="form-group col-md-6">
                                            {{ Form::label('starts_at', 'Company Started From') }}
                                            {{ Form::text('starts_at', $model->starts_at, ['class' => 'form-control datepicker-here', 'placeholder' => 'Company Started From']) }}
                                        </div>
                                        <div class="form-group col-md-6">
                                            {!! HTML::decode(Form::label('description', 'Company Details <sub class="text-danger">180 Char allowed</sub>')) !!}
                                            {{ Form::text('description', $model->description, ['class' => 'form-control', 'placeholder' => 'Company Details', 'rows' => 3]) }}
                                        </div>
                                        <div class="form-group col-md-6">
                                            {!! HTML::decode(Form::label('keywords', 'Company Keywords <sub class="text-danger">180 Char allowed</sub>')) !!}
                                            {{ Form::textarea('keywords', $model->keywords, ['class' => 'form-control', 'placeholder' => 'Company Keywords', 'rows' => 3]) }}
                                        </div>
                                    </div>
                                    <button type="reset" class="btn btn-secondary">Reset</button>
                                    <button type="submit" class="btn btn-primary float-right">Submit</button>
                                    {{ Form::close() }}
                                </div>
                                <div class="tab-pane fade {{ ((int)request()->step === 2) ? 'show active' : ''}}" id="post-media" role="tabpanel">
                                    {{ Form::open(['route' => USER_ROUTE_NAME_PREFIX . '.dashboard.company.address', 'method' => 'post', 'id' => 'company-address-form']) }}
                                    <div class="form-row">
                                        {{ Form::hidden('company_id', $model->company_id) }}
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
                                    <button type="reset" class="btn btn-secondary">Reset</button>
                                    <button type="submit" class="btn btn-primary float-right">Submit</button>
                                    {{ Form::close() }}
                                </div>
                                <div class="tab-pane fade {{ ((int)request()->step === 3) ? 'show active' : ''}}" id="post-blog" role="tabpanel">
                                    {{ Form::open(['route' => USER_ROUTE_NAME_PREFIX . '.dashboard.company.contact', 'method' => 'POST', 'id' => 'profile-contact-form']) }}
                                    <div class="form-row">
                                        {{ Form::hidden('company_id', $model->company_id) }}
                                        <div class="form-group col-md-6">
                                            {{ Form::label('email', 'Company Email address') }}
                                            {{ Form::text('email', $model->email, ['class' => 'form-control', 'placeholder' => 'Company Email address']) }}
                                        </div>
                                        <div class="form-group col-md-6">
                                            {{ Form::label('phone_number', 'Phone Number') }}
                                            {{ Form::text('phone_number', $model->phone_number, ['class' => 'form-control', 'placeholder' => 'Phone Number']) }}
                                        </div>
                                        <div class="form-group col-md-6">
                                            {{ Form::label('alternate_phone_number', 'Alternate Phone Number') }}
                                            {{ Form::text('alternate_phone_number', $model->alternate_phone_number, ['class' => 'form-control', 'placeholder' => 'Alternate Phone Number']) }}
                                        </div>
                                    </div>
                                    <div class="form-row mt-4">                                        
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
                                </div>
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
        {{-- {!! JsValidator::formRequest('App\Http\Requests\User\CompanyGeneralRequest', '#company-general-form') !!} --}}
        {!! JsValidator::formRequest('App\Http\Requests\User\CompanyAddressRequest', '#company-address-form') !!}
        {!! JsValidator::formRequest('App\Http\Requests\User\CompanyContactRequest', '#profile-contact-form') !!}
    @endpush
@endsection
