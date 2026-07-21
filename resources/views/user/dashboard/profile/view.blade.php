@extends('user.layouts.layout', ['visible' => true])
@section('content')
    <div class="page-content">
        <div class="container">
            @include('user.dashboard.includes.nav-header', ['user' => auth()->guard('web')->user()])
            <div class="row">
                <div class="col-lg-6">
                    <div class="block-box user-about">
                        <div class="widget-heading">
                            <h3 class="widget-title">Address Info</h3>
                            <div class="dropdown">
                                <button class="dropdown-toggle" type="button" data-toggle="dropdown"
                                    aria-expanded="false">...</button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item"
                                        href="{{ route(USER_ROUTE_NAME_PREFIX . '.dashboard.profile.edit', ['user_id' => $model->user_id, 'step' => 2]) }}">Edit</a>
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
                    @if($model->account_type ==2)
                    <div class="block-box user-about">
                        <div class="widget-heading">
                            <h3 class="widget-title">Leads Details </h3>                           
                        </div>
                       
                        <ul class="user-info">
                           
                            <li class="social-share">
                                <label><b>Total FlashSales : {{ $flashsaleCount }}</b></label>
                            </li>
                            <li class="social-share">
                                <label><b>Active Offers : {{ $activeOffers }}</b></label>
                            </li>
                            <li class="social-share">
                                <label><b>Total Booking Count : {{ $bookingCount }}</b></label>
                            </li>
                            <li class="social-share">
                                <label><b>Customer Count : {{ $customerCount }}</b></label>
                            </li>
                            <li class="social-share">
                                <label><b>Total FlashSales Views :  {{ $flashViews }}</b></label>                               
                            </li>
                            <li class="social-share">
                                <label><b>Total Profile Views :  {{ $profileViews }}</b></label>                               
                            </li>
                            <li class="social-share">
                                <label><b>Total Banner Views :  {{ $bannerViews }}</b></label>                               
                            </li>
                            
                        </ul>
                    </div>
                    @endif
                </div>
                @if($model->account_type ==2)
                <div class="col-lg-6 widget-block widget-break-lg">
                    <div class="widget widget-user-about">
                        <div class="widget-heading">
                            <h3 class="widget-title">Payment History</h3>
                           
                        </div>
                        <div class="user-info">
                            <table class="table">
                                <thead class="thead-dark">
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Paid Date</th>
                                        <th scope="col">Paid  Amount</th>
                                        <th scope="col">Payment Mode</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(isset($payment_history))
                                    @foreach($payment_history as $key =>$data)
                                    <tr>                                        
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $data->paid_date }}</td>
                                        <td>{{ $data->paid_amount }}</td>
                                        <td>{{ $data->payment_mode }}</td>

                                    </tr>
                                    @endforeach
                                    @else
                                    <tr colspan="4"> NO Data Found </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @else
                <div class="col-lg-6 widget-block widget-break-lg">
                    <div class="widget widget-user-about">
                        <div class="widget-heading">
                            <h3 class="widget-title">Payment History</h3>
                           
                        </div>
                        <div class="user-info">
                            <table class="table">
                                <thead class="thead-dark">
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Order ID</th>
                                        <th scope="col">Paid  Amount</th>
                                        <th scope="col">Payment Mode</th>
                                        <th scope="col">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(isset($payment_history))
                                    @foreach($payment_history as $key =>$data)
                                    <tr>                                        
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $data->order_id }}</td>
                                        <td>{{ $data->total_amount }}</td>
                                        <td>{{ $data->payment_mode }}</td>
                                        <td>{{ $data->status }}</td>

                                    </tr>
                                    @endforeach
                                    @else
                                    <tr colspan="4"> NO Data Found </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @endif
                <div class="col-lg-6 widget-block widget-break-lg">
                    <div class="widget widget-user-about">
                        <div class="widget-heading">
                            <h3 class="widget-title">About Me</h3>
                            <div class="dropdown">
                                <button class="dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">
                                    ...
                                </button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="{{ route(USER_ROUTE_NAME_PREFIX . '.dashboard.profile.edit', ['user_id' => $model->user_id, 'step' => 1]) }}">Edit</a>
                                </div>
                            </div>
                        </div>
                        <div class="user-info">
                            {{-- <p>{{ $model->description }}</p> --}}
                            <ul class="info-list">
                                <li><span>Joined:</span>{{ date(DISPLAY_DATE_FORMAT, strtotime($model->created_at)) }}</li>
                                {{-- <li><span>Profession:</span>{{ $model->profession }}</li> --}}
                                <li><span>E-mail:</span>{{ $model->email }}</li>
                                <li><span>Phone:</span>{{ $model->phone_number }}</li>
                                {{-- <li><span>DOB:</span>{{ date(DISPLAY_DATE_FORMAT, strtotime($model->dob)) }}</li>
                                <li><span>Gender:</span>{{ gender($model->gender) }}</li> --}}
                            </ul>
                        </div>
                    </div>
                </div>

                
            </div>
        </div>
    </div>
   
@endsection
