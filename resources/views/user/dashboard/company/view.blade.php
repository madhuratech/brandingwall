@extends('user.layouts.layout', ['visible' => true])
@section('content')
    <div class="page-content">
        <div class="container">
            @include('user.dashboard.includes.nav-header', ['user' => auth()->guard('web')->user()])
            <div class="row">
                <div class="col-lg-8">
                    <div class="block-box user-about">
                        <div class="widget-heading">
                            <h3 class="widget-title">Company General Info</h3>
                            <div class="dropdown">
                                <button class="dropdown-toggle" type="button" data-toggle="dropdown"
                                    aria-expanded="false">...</button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item"
                                        href="{{ route(USER_ROUTE_NAME_PREFIX . '.dashboard.company.edit', ['company_id' => $model->company_id]) }}">Edit</a>
                                </div>
                            </div>
                        </div>
                        <ul class="user-info">
                            <li>
                                <label>Company Name:</label>
                                <p>{{ $model->company_name }}</p>
                            </li>
                            {{-- <li>
                                <label>Company Title:</label>
                                <p>{{ $model->title }}</p>
                            </li> --}}
                            <li>
                                <label>Business Type:</label>
                                <p>{{ $model->business_type }}</p>
                            </li>
                            <li>
                                <label>GST / PAN Number:</label>
                                <p>{{ $model->gst_pan }}</p>
                            </li>
                            <li>
                                <label>Company Started From:</label>
                                <p>{{ date(DISPLAY_DATE_FORMAT, strtotime($model->starts_at)) }}</p>
                            </li>
                            <li>
                                <label>Description:</label>
                                <p>{{ $model->description }}</p>
                            </li>
                            {{-- <li>
                                <label>Keywords:</label>
                                <p>{{ $model->keywords }}</p>
                            </li> --}}
                        </ul>
                    </div>
                    <div class="block-box user-about">
                        <div class="widget-heading">
                            <h3 class="widget-title">Address Info</h3>
                            <div class="dropdown">
                                <button class="dropdown-toggle" type="button" data-toggle="dropdown"
                                    aria-expanded="false">...</button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item"
                                        href="{{ route(USER_ROUTE_NAME_PREFIX . '.dashboard.company.edit', ['company_id' => $model->company_id]) }}">Edit</a>
                                </div>
                            </div>
                        </div>
                        <ul class="user-info">
                            <li>
                                <label>Country:</label>
                                <p>{{ $model->country->country_name ?? 'Nill' }}</p>
                            </li>
                            <li>
                                <label>State:</label>
                                <p>{{ $model->state->state_name ?? 'Nill' }}</p>
                            </li>
                            <li>
                                <label>City:</label>
                                <p>{{ $model->city->city_name ?? 'Nill' }}</p>
                            </li>
                            <li>
                                <label>Address:</label>
                                <p>{{ "$model->address_line_1$model->address_line_2" ?? 'Nill' }}</p>
                            </li>
                            <li>
                                <label>Pincode:</label>
                                <p>{{ $model->pincode ?? 'Nill' }}</p>
                            </li>
                        </ul>
                    </div>
                    <div class="block-box user-about">
                        <div class="widget-heading">
                            <h3 class="widget-title">Social Media </h3>
                            <div class="dropdown">
                                <button class="dropdown-toggle" type="button" data-toggle="dropdown"
                                    aria-expanded="false">...</button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item"
                                        href="{{ route(USER_ROUTE_NAME_PREFIX . '.dashboard.company.edit', ['company_id' => $model->company_id]) }}">Edit</a>
                                </div>
                            </div>
                        </div>
                        <ul class="user-info">
                            <li>
                                <label>E-mail:</label>
                                <p>{{$model->email}}</p>
                            </li>
                            <li>
                                <label>Phone Number:</label>
                                <p>{{$model->phone_number}}</p>
                            </li>
                            <li>
                                <label>Alternate Phone Number:</label>
                                <p>{{$model->alternate_phone_number}}</p>
                            </li>
                            @if($model->website)
                            <li>
                                <label>Website:</label>
                                <p><a href="{{$model->website}}">{{$model->website}}</a></p>
                            </li>
                            @endif
                            <li class="social-share">
                                <label>Social:</label>
                                <div class="social-icon">
                                    @if($model->facebook_link) <a href="{{$model->facebook_link}}"><i class="icofont-facebook"></i></a> @endif
                                    @if($model->twitter_link) <a href="{{$model->twitter_link}}"><i class="icofont-twitter"></i></a> @endif
                                    @if($model->instagram_link) <a href="{{$model->instagram_link}}"><i class="icofont-instagram"></i></a> @endif
                                    @if($model->linkedin_link) <a href="{{$model->linkedin_link}}"><i class="icofont-linkedin"></i></a> @endif
                                    @if($model->whatsapp_link) <a href="{{$model->whatsapp_link}}"><i class="icofont-whatsapp"></i></a> @endif
                                    @if($model->website) <a href="{{$model->website}}"><i class="icofont-web"></i></a> @endif
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 widget-block widget-break-lg">
                    @include('user.dashboard.profile.widget', ['user' => auth()->guard('web')->user()])
                </div>
            </div>
        </div>
    </div>
@endsection
