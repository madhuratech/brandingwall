@if (count($errors) > 0)
   <div class = "alert alert-danger">
      <ul>
         @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
         @endforeach
      </ul>
   </div>
@endif
<style>
    @media only screen and (max-width: 479px){
        .mobile_related{
            display: none !important;
        }
        .header-logo{
            display: block !important;
        }
        .user-timeline-header {
        padding: 10px 18px 0px 18px !important;
        DISPLAY: FLEX !important;
    ALIGN-ITEMS: baseline !important;
    /* line-height: 0.5px !important; */
    }
    .auth-layout .page-content {
        padding: 30px 0px !important;
    }
    }
</style>

@if($user)
@php
$company = $user->company;
$articles = $user->article;
@endphp
@else
@php
$company = $model;
@endphp
<!-- Banner Area Start -->
@endif
@if(!empty($company->cover_img))
<div class="banner-user" style="background-image:url({{ $company->cover_img_url }})">
@else
<div class="banner-user" style="background-image:url({{ asset('assets/user/media/cover-placeholder.png') }})">
@endif   
    <div class="banner-content">
        <div class="media">
            @if(!empty($company->company_logo))
            <div class="item-img">
                <img src="{{ $company->logo_url }}" alt="User" style="width: 115px;" onerror="this.src='{{ asset('assets/user/media/user-placeholder.png') }}'">
            </div>
            @endif
            <div class="media-body">
                @if(!empty($company->company_name))
                    <h3 class="item-title">{{ $company->company_name }}</h3>
                    <div class="item-subtitle">{{ $company->business_type }}</div>               
                    <ul class="item-social">
                        @if($company->facebook_link) <li><a href="{{ $company->facebook_link }}" target="_blank" class="bg-fb"><i
                                    class="icofont-facebook"></i></a></li> @endif
                        @if($company->twitter_link) <li><a href="{{ $company->twitter_link }}" target="_blank" class="bg-twitter"><i
                                    class="icofont-twitter"></i></a></li> @endif
                        @if($company->youtube_link) <li><a href="{{ $company->youtube_link }}" target="_blank" class="bg-youtube"><i
                                    class="icofont-brand-youtube"></i></a></li> @endif
                        @if($company->whatsapp_link) <li><a href="{{ $company->whatsapp_link }}" target="_blank" class="bg-whatsapp"><i
                                    class="icofont-whatsapp"></i></a></li> @endif
                        @if($company->instagram_link)<li><a href="{{ $company->instagram_link }}" target="_blank" class="bg-instagram"><i
                                    class="icofont-instagram"></i></a></li> @endif
                        @if($company->website) <li><a href="{{ $company->website }}" target="_blank" class="bg-web"><i class="icofont-web"></i></a>
                        </li>@endif
                    </ul> 
               @endif
            </div>
        </div>
    </div>
</div>

@if(!request()->company_id)

<div class="block-box user-top-header mobile_related">
    <ul class="menu-list">
        @if((int)$user->account_type === 1 )
        <li class="{{ (request()->is('dashboard')) ? 'active' : '' }}"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
        
        <li class="{{ (request()->is('dashboard/user_evoucher*')) ? 'active' : '' }}">
            <a href="{{ route('user.dashboard.user_evoucher.index') }}">EVoucher</a>
        </li>
        <li><a href="javascript:" data-toggle="modal" data-target="#passwordModalToggle">Change Password</a></li>
        @elseif((int)$user->account_type === 2)
        <li class="{{ (request()->is('dashboard/profile*')) ? 'active' : '' }}"><a href="{{ route(USER_ROUTE_NAME_PREFIX . '.dashboard.profile') }}">Profile</a></li>
       
        <li class="{{ (request()->is('dashboard/evoucher*')) ? 'active' : '' }}"><a href="{{ route(USER_ROUTE_NAME_PREFIX. '.dashboard.evoucher.index') }}">EVoucher</a></li>
        
        {{-- <li class="{{ (request()->is('dashboard/company*')) ? 'active' : '' }}"><a href="{{ route(USER_ROUTE_NAME_PREFIX. '.dashboard.company') }}">Brand</a></li> --}}
        <li class="{{ (request()->is('dashboard/article*')) ? 'active' : '' }}"><a href="{{ route(USER_ROUTE_NAME_PREFIX. '.dashboard.article.index') }}">News Feed</a></li>

        <li class="{{ (request()->is('dashboard/brandflashsale*')) ? 'active' : '' }}">
    <a href="{{ route(USER_ROUTE_NAME_PREFIX . '.dashboard.flash-sale.index', auth()->id()) }}">Flash Sale</a>
</li>

         <li class="{{ (request()->is('dashboard/package*')) ? 'active' : '' }}"><a href="{{ route(USER_ROUTE_NAME_PREFIX. '.dashboard.package') }}">Packages</a></li>
        <li class="{{ (request()->is('dashboard/transaction*')) ? 'active' : '' }}"><a href="{{ route(USER_ROUTE_NAME_PREFIX. '.dashboard.transaction.index') }}">Transactions</a></li>
        <li><a href="javascript:" data-toggle="modal" data-target="#passwordModalToggle">Change Password</a></li>
        <li>
            <a href="{{ URL::to('scorecard') }}" style="display:inline-flex;align-items:center;gap:6px;">
                <i class="icofont-star" style="color:#f7c948;"></i>
                Brand Score:
                <span class="badge badge-primary" style="font-size:13px;padding:4px 10px;border-radius:12px;background:linear-gradient(135deg,#4361ee,#3a0ca3);">
                    @php
                        $brandScoreValue = isset($brandScore) ? $brandScore : \Illuminate\Support\Facades\DB::table('flash_sale_bookings')
                            ->where('company_user_id', auth()->id())
                            ->whereIn('status', ['pending', 'confirmed'])
                            ->sum('points');
                    @endphp
                    {{ number_format($brandScoreValue) }}
                </span>
            </a>
        </li>
        @elseif((int)$user->account_type === 3)
        <li class="{{ (request()->is('dashboard/profile*')) ? 'active' : '' }}"><a href="{{ route(USER_ROUTE_NAME_PREFIX . '.dashboard.profile') }}">Profile</a></li>
        <li class="{{ (request()->is('dashboard/supplier*')) ? 'active' : '' }}"><a href="{{ route(USER_ROUTE_NAME_PREFIX. '.dashboard.supplier.index') }}">Flash Sale</a></li>
       
        @endif
       
    </ul>
</div>
<div class="modal fade" id="passwordModalToggle" aria-hidden="true" aria-labelledby="passwordModalToggleLabel"
    tabindex="-1">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            {{ Form::open(['route' => USER_ROUTE_NAME_PREFIX . '.dashboard.profile.change-password', 'method' => 'POST', 'id' => 'profile-password-form']) }}
            <div class="modal-header">
                <h5 class="modal-title" id="passwordModalToggleLabel">Change Password</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-row">                   
                    <div class="form-group col-md-6">
                        {{ Form::label('password', 'Password') }}
                        {{ Form::password('password', ['class' => 'form-control', 'placeholder' => 'Password']) }}
                    </div>
                    <div class="form-group col-md-6">
                        {{ Form::label('password_confirmation', 'Confirm Password') }}
                        {{ Form::password('password_confirmation', ['class' => 'form-control', 'placeholder' => 'Confirm Password']) }}
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <div class="form-group">
                    <button class="submit-btn" type="submit">Change Password</button>
                </div>
            </div>
            {{ Form::close() }}
        </div>
    </div>
</div>
@push('script')
    <script>
        $(document).ready(function() {
            $('#profile-password-form').submit(function(e) {
                e.preventDefault();
                if ($('#profile-password-form').valid()) {
                    $.ajax({
                        type: 'POST',
                        url: $(this).attr('action'),
                        data: $(this).serializeArray(),
                        success: function(result) {
                            if (result.status === 200) {
                                toastr.success(result.message, 'Welcome!');
                                $('#passwordModalToggle').modal('hide');
                            } else {
                                toastr.error(result.message, 'Sorry!');
                                return false;
                            }
                        },
                        error: function(xhr, ajaxOptions, thrownError) {
                            alert('Oops! Something went wrong. Please try again.');
                            return false;
                        }
                    });
                }

            })
        });
    </script>
   
@endpush
@endif