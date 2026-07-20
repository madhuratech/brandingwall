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
                    <div class="block-box user-timeline-header">
                        <div class="header-dropdown">
                            <div class="dropdown">
                                <button class="dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">
                                    Filter By
                                </button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item"
                                        href="{{ route('user.dashboard.article.index', ['status' => ITEM_STATUS_ACTIVE]) }}">Active
                                        Posts</a>
                                    <a class="dropdown-item"
                                        href="{{ route('user.dashboard.article.index', ['status' => ITEM_STATUS_INACTIVE]) }}">Inactive
                                        Posts</a>
                                    <a class="dropdown-item"
                                        href="{{ route('user.dashboard.article.index', ['is_live' => 1]) }}">Live Posts</a>
                                    <a class="dropdown-item"
                                        href="{{ route('user.dashboard.article.index', ['is_live' => 0]) }}">Inanimate
                                        Posts</a>
                                </div>
                            </div>
                        </div>
                        <div class="header-dropdown">
                            <div class="dropdown">
                                <button class="dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">
                                    Everything
                                </button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item"
                                        href="{{ route('user.dashboard.article.index') }}">Everything</a>
                                    @foreach (articleTypes() as $key => $value)
                                        <a class="dropdown-item"
                                            href="{{ route('user.dashboard.article.index', ['article_type' => $key]) }}">{{ $value }}</a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <ul class="menu-list d-md-block">
                            <li><a href="#">Friends</a></li>
                            <li><a href="#">Groups</a></li>
                            <li><a href="{{ route('user.dashboard.article.create') }}">Create new</a></li>
                        </ul>
                    </div>
                    @foreach ($articles as $key => $value)
                        <div class="block-box post-view">
                            <div class="post-header">
                                <div class="media">
                                    <div class="user-img">
                                        <img src="{{ \App\Services\ImageUploadService::resolveUrl($value->company->comapny_logo) }}" style="width: 44px"
                                            alt="{{ $value->company->company_name }}">
                                    </div>
                                    <div class="media-body">
                                        <div class="user-title">
                                            <a href="user-timeline.html">{{ $value->company->company_name }}</a>
                                            @if ((int) $value->status === ITEM_STATUS_ACTIVE)
                                                <i class="icofont-check"></i> Active
                                            @endif
                                            @if ((int) $value->status === ITEM_STATUS_INACTIVE)
                                                <i class="icofont-close red"></i> Inactive
                                            @endif
                                            @if ((int) $value->is_live === 1)
                                                <i class="icofont-star"></i> In Live
                                            @endif
                                            @if ((int) $value->is_live === 0)
                                                <i class="icofont-star red"></i> Not In Live
                                            @endif
                                        </div>
                                        <ul class="entry-meta">
                                            <li class="meta-privacy"><i class="icofont-world"></i>Public</li>
                                            <li class="meta-time"><i class="icofont-calendar"></i>
                                                {{ $value->created_date }}</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="dropdown">
                                    <button class="dropdown-toggle" type="button" data-toggle="dropdown"
                                        aria-expanded="false">
                                        ...
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <a class="dropdown-item"
                                            href="{{ route('user.dashboard.article.live_mode', ['article_id' => $value->article_id, 'is_live' => (int) $value->is_live === 1 ? 0 : 1]) }}">{{ (int) $value->is_live === 1 ? 'Remove from Live' : 'Move to Live' }}</a>
                                        <a class="dropdown-item"
                                            href="{{ route('user.dashboard.article.show', $value->article_id) }}">Show</a>
                                        <a class="dropdown-item"
                                            href="{{ route('user.dashboard.article.edit', $value->article_id) }}">Edit</a>
                                        <a class="dropdown-item" href="javascript:"
                                            onclick="event.preventDefault(); document.getElementById('delete-form-{{ $value->article_id }}').submit();">Delete</a>
                                        <form id="delete-form-{{ $value->article_id }}"
                                            action="{{ route('user.dashboard.article.destroy', $value->article_id) }}"
                                            method="POST" style="display: none;">
                                            @method('DELETE')
                                            @csrf
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="post-body">
                                <h5>{{ $value->article_title }}</h5>
                                <p>{{ $value->content }}</p>
                                @if ($value->navigation_link)
                                    <p>Check it out at: <a
                                            href="{{ $value->navigation_link }}">{{ $value->navigation_link }}</a></p>
                                @endif
                                @if ((int) $value->article_format === 2)
                                    @if ($value->media->count() === 1)
                                        <div class="post-img">
                                            @foreach ($value->media as $key => $media)
                                                <img src="{{ \App\Services\ImageUploadService::resolveUrl($media->media_path) }}"
                                                    alt="{{ $value->article_title }}">
                                            @endforeach
                                        </div>
                                    @else
                                        <ul class="post-img-list">
                                            @foreach ($value->media as $key => $media)
                                                <li>
                                                    <a href="{{ \App\Services\ImageUploadService::resolveUrl($media->media_path) }}" target="_blank">
                                                        @if ((int) $media->media_type === 1)
                                                            <img src="{{ \App\Services\ImageUploadService::resolveUrl($media->media_path) }}"
                                                                alt="{{ $value->article_title }}">
                                                        @endif
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                @endif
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
                                            <li><a href="#" class="color-twitter"><i
                                                        class="icofont-twitter"></i></a>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    @endforeach
                    @if ($articles->nextPageUrl())
                        <div class="block-box load-more-btn">
                            <a href="{{ $articles->nextPageUrl() }}" class="item-btn"><i
                                    class="icofont-refresh"></i>Load More Posts</a>
                        </div>
                    @endif
                    @if ($articles->total() === 0)
                        <div class="block-box load-more-btn">
                            <a href="javascript:" class="item-btn"><i class="icofont-refresh"></i>No Articles Found.</a>
                        </div>
                    @endif
                </div>
                <div class="col-lg-4 widget-block widget-break-lg">
                    @include('user.dashboard.profile.widget', ['user' => auth()->guard('web')->user()])
                    {{-- <div class="widget widget-gallery">
                        <div class="widget-heading">
                            <h3 class="widget-title">Photo Gallery</h3>
                            <div class="dropdown">
                                <button class="dropdown-toggle" type="button" data-toggle="dropdown"
                                    aria-expanded="false">
                                    ...
                                </button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="#">Close</a>
                                    <a class="dropdown-item" href="#">Edit</a>
                                    <a class="dropdown-item" href="#">Delete</a>
                                </div>
                            </div>
                        </div>
                        <ul class="photo-list">
                            <li><a href="#"><img src="{{ asset('assets/user/media/figure/widget_gallery1.jpg') }}"
                                        alt="Gallery"></a></li>
                            <li><a href="#"><img src="{{ asset('assets/user/media/figure/widget_gallery2.jpg') }}"
                                        alt="Gallery"></a></li>
                            <li><a href="#"><img src="{{ asset('assets/user/media/figure/widget_gallery3.jpg') }}"
                                        alt="Gallery"></a></li>
                            <li><a href="#"><img src="{{ asset('assets/user/media/figure/widget_gallery4.jpg') }}"
                                        alt="Gallery"></a></li>
                            <li><a href="#"><img src="{{ asset('assets/user/media/figure/widget_gallery5.jpg') }}"
                                        alt="Gallery"></a></li>
                            <li><a href="#"><img src="{{ asset('assets/user/media/figure/widget_gallery6.jpg') }}"
                                        alt="Gallery"></a></li>
                            <li><a href="#"><img src="{{ asset('assets/user/media/figure/widget_gallery2.jpg') }}"
                                        alt="Gallery"></a></li>
                            <li><a href="#"><img src="{{ asset('assets/user/media/figure/widget_gallery4.jpg') }}"
                                        alt="Gallery"></a></li>
                            <li><a href="#" data-photo="20+"><img
                                        src="{{ asset('assets/user/media/figure/widget_gallery1.jpg') }}"
                                        alt="Gallery"></a></li>
                        </ul>
                    </div> --}}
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
