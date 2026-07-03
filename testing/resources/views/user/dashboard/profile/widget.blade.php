<div class="widget widget-user-about">
    <div class="widget-heading">
        <h3 class="widget-title">About Me</h3>
        <div class="dropdown">
            <button class="dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">
                ...
            </button>
            <div class="dropdown-menu dropdown-menu-right">
                <a class="dropdown-item" href="{{ route(USER_ROUTE_NAME_PREFIX . '.dashboard.profile') }}">My Profile</a>
            </div>
        </div>
    </div>
    <div class="user-info">
        <p>{{ $user->description }}</p>
        <ul class="info-list">
            <li><span>Joined:</span>{{ date(DISPLAY_DATE_FORMAT, strtotime($user->created_at)) }}</li>
            <li><span>E-mail:</span>{{ $user->email }}</li>
            <li><span>Phone:</span>{{ $user->phone_number }}</li>           
            <li><span>Country:</span>{{ $user->country->country_name ?? '-' }}</a></li>
            <li><span>State:</span>{{ $user->state->state_name ?? '-' }}</a></li>
            <li><span>City:</span>{{ $user->city->city_name ?? '-' }}</a></li>
            <li><span>Address:</span>{{ $user->address_line_1 }}</a></li>
            <li><span>Landmark:</span>{{ $user->address_line_2 }}</a></li>
            <li><span>Pincode:</span>{{ $user->pincode }}</a></li>
            @if($user->website)
            <li><span>Web:</span><a href="{{ $user->website }}">{{ $user->website }}</a></li>
            @endif
            <li class="social-share"><span>Social:</span>
                <div class="social-icon">
                    @if($user->facebook_link)
                    <a href="{{ $user->facebook_link }}"><i class="icofont-facebook"></i></a>
                    @endif
                    @if($user->twitter_link)
                    <a href="{{ $user->twitter_link }}"><i class="icofont-twitter"></i></a>
                    @endif
                    @if($user->instagram_link)
                    <a href="{{ $user->instagram_link }}"><i class="icofont-instagram"></i></a>
                    @endif
                    @if($user->linkedin_link) 
                    <a href="{{ $user->linkedin_link }}"><i class="icofont-linkedin"></i></a>
                    @endif
                    @if($user->whatsapp_link)
                    <a href="{{ $user->whatsapp_link }}"><i class="icofont-whatsapp"></i></a>
                    @endif
                </div>
            </li>
            
        </ul>
    </div>
</div>