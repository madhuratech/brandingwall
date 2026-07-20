@extends('user.layouts.layout', ['visible' => true])
@section('content')
    <!-- Page Content -->
    <div class="page-content">
        <!--=====================================-->
        <!--=        Newsfeed  Area Start       =-->
        <!--=====================================-->
        <div class="container">
            @include('user.dashboard.includes.nav-header', ['user' => auth()->guard('web')->user()])
            <div class="row">
                <div class="col-lg-8">
                    <div class="block-box post-view">
                        <div class="post-header">
                            <div class="media">
                                <div class="user-img">
                                    <img src="{{ \App\Services\ImageUploadService::resolveUrl($model->company->comapny_logo) }}" style="width: 44px"
                                        alt="{{ $model->company->company_name }}">
                                </div>
                                <div class="media-body">
                                    <div class="user-title">
                                        <a href="user-timeline.html">{{ $model->company->company_name }}</a>
                                        @if ((int) $model->status === ITEM_STATUS_ACTIVE)
                                            <i class="icofont-check"></i> Active
                                        @endif
                                        @if ((int) $model->status === ITEM_STATUS_INACTIVE)
                                            <i class="icofont-close red"></i> Inactive
                                        @endif
                                        @if ((int) $model->is_live === 1)
                                            <i class="icofont-star"></i> In Live
                                        @endif
                                        @if ((int) $model->is_live === 0)
                                            <i class="icofont-star red"></i> Not In Live
                                        @endif
                                    </div>
                                    <ul class="entry-meta">
                                        <li class="meta-privacy"><i class="icofont-world"></i>Public</li>
                                        <li class="meta-time"><i class="icofont-calendar"></i> {{ $model->created_date }}
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="dropdown">
                                <button class="dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">
                                    ...
                                </button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item"
                                        href="{{ route('user.dashboard.flash-sale.status', ['flash_sale_id' => $model->flash_sale_id, 'status' => (int) $model->status === ITEM_STATUS_ACTIVE ? ITEM_STATUS_INACTIVE : ITEM_STATUS_ACTIVE]) }}">{{ (int) $model->status === ITEM_STATUS_ACTIVE ? 'Make Inactive' : 'Make Active' }}</a>
                                    <a class="dropdown-item"
                                        href="{{ route('user.dashboard.flash-sale.live_mode', ['flash_sale_id' => $model->flash_sale_id, 'is_live' => (int) $model->is_live === 1 ? 0 : 1]) }}">{{ (int) $model->is_live === 1 ? 'Remove from Live' : 'Move to Live' }}</a>                                    
                                    <a class="dropdown-item"
                                        href="{{ route('user.dashboard.flash-sale.edit', $model->flash_sale_id) }}">Edit</a>
                                    <a class="dropdown-item" href="javascript:"
                                        onclick="event.preventDefault(); document.getElementById('delete-form-{{ $model->flash_sale_id }}').submit();">Delete</a>
                                    <!-- <a class="dropdown-item" href="javascript:"
                                        onclick="event.preventDefault(); document.getElementById('delete-form-{{ $model->flash_sale_id }}').submit();">Clone</a> -->
                                    <form id="delete-form-{{ $model->flash_sale_id }}"
                                        action="{{ route('user.dashboard.flash-sale.destroy', $model->flash_sale_id) }}"
                                        method="POST" style="display: none;">
                                        @method('DELETE')
                                        @csrf
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="post-body">
                            <h5>{{ $model->article_title }}</h5>
                            <p>{{ $model->content }}</p>
                                @if ($model->media->count() === 1)
                                    <div class="post-img">
                                        @foreach ($model->media as $key => $media)
                                            <img src="{{ \App\Services\ImageUploadService::resolveUrl($media->media_path) }}"
                                                alt="{{ $model->article_title }}">
                                        @endforeach
                                    </div>
                                @elseif($model->media->count() > 1)
                                    <ul class="post-img-list">
                                        @foreach ($model->media as $key => $media)
                                            <li>
                                                <a href="{{ \App\Services\ImageUploadService::resolveUrl($media->media_path) }}" target="_blank">
                                                    @if ((int) $media->media_type === 1)
                                                        <img src="{{ \App\Services\ImageUploadService::resolveUrl($media->media_path) }}"
                                                            alt="{{ $model->article_title }}">
                                                    @endif
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            <div class="row">
                                @php
                                    $tags = explode(',', $model->tags);
                                @endphp
                                @if (count($tags) > 0)
                                    <div class="col-md-6">
                                        <div class="block-box user-blog">
                                            <div class="blog-content p-0">
                                                <div class="blog-category">
                                                    <p class="font-weight-bolder mb-1">Tags:</p>
                                                    @foreach ($tags as $item)
                                                        <a href="#">#{{ $item }}</a>
                                                    @endforeach

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @php
                                    $keywords = explode(',', $model->keywords);
                                @endphp
                                @if (count($keywords) > 0)
                                    <div class="col-md-6">
                                        <div class="block-box user-blog">
                                            <div class="blog-content p-0">
                                                <div class="blog-category">
                                                    <p class="font-weight-bolder mb-1">Keywords:</p>
                                                    @foreach ($keywords as $item)
                                                        <a href="#">{{ $item }}</a>
                                                    @endforeach

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                <div class="col-md-12">
                                    <div class="block-box user-blog">
                                        <div class="blog-content p-0">
                                            <div class="blog-category">
                                                <p class="font-weight-bolder mb-1">Targeted Locations:</p>
                                                @foreach ($targetedLocation as $item)
                                                    <a href="#">{{ $item->zone_name }}</a>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="post-meta-wrap">
                                <div class="post-meta">
                                    <div class="post-reaction">
                                        <div class="reaction-icon">
                                            <img src="{{ asset('assets/user/media/figure/reaction_1.png') }}"
                                                alt="icon">
                                            <img src="{{ asset('assets/user/media/figure/reaction_2.png') }}"
                                                alt="icon">
                                            <img src="{{ asset('assets/user/media/figure/reaction_3.png') }}"
                                                alt="icon">
                                        </div>
                                        <div class="meta-text">15</div>
                                    </div>
                                </div>
                                <div class="post-meta">
                                    <div class="meta-text">2 Comments</div>
                                    <div class="meta-text">05 Share</div>
                                </div>
                            </div>
                        </div>
                        <div class="post-footer">
                            <ul>
                                <li class="post-react">
                                    <a href="#"><i class="icofont-thumbs-up"></i>React!</a>
                                    <ul class="react-list">
                                        <li><a href="#"><img
                                                    src="{{ asset('assets/user/media/figure/reaction_1.png') }}"
                                                    alt="Like"></a>
                                        </li>
                                        <li><a href="#"><img
                                                    src="{{ asset('assets/user/media/figure/reaction_3.png') }}"
                                                    alt="Like"></a>
                                        </li>
                                        <li><a href="#"><img
                                                    src="{{ asset('assets/user/media/figure/reaction_4.png') }}"
                                                    alt="Like"></a>
                                        </li>
                                        <li><a href="#"><img
                                                    src="{{ asset('assets/user/media/figure/reaction_2.png') }}"
                                                    alt="Like"></a>
                                        </li>
                                        <li><a href="#"><img
                                                    src="{{ asset('assets/user/media/figure/reaction_7.png') }}"
                                                    alt="Like"></a>
                                        </li>
                                        <li><a href="#"><img
                                                    src="{{ asset('assets/user/media/figure/reaction_6.png') }}"
                                                    alt="Like"></a>
                                        </li>
                                        <li><a href="#"><img
                                                    src="{{ asset('assets/user/media/figure/reaction_5.png') }}"
                                                    alt="Like"></a>
                                        </li>
                                    </ul>
                                </li>
                                <li><a href="#"><i class="icofont-comment"></i>Comment</a></li>
                                <li class="post-share">
                                    <a href="javascript:void(0);" class="share-btn"><i
                                            class="icofont-share"></i>Share</a>
                                    <ul class="share-list">
                                        <li><a href="#" class="color-fb"><i class="icofont-facebook"></i></a>
                                        </li>
                                        <li><a href="#" class="color-messenger"><i
                                                    class="icofont-facebook-messenger"></i></a></li>
                                        <li><a href="#" class="color-instagram"><i
                                                    class="icofont-instagram"></i></a></li>
                                        <li><a href="#" class="color-whatsapp"><i
                                                    class="icofont-brand-whatsapp"></i></a></li>
                                        <li><a href="#" class="color-twitter"><i class="icofont-twitter"></i></a>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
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
