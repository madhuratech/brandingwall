@if($articles->total() === 0)
<div class="block-box load-more-btn">
    <a href="javascript:" class="item-btn"><i class="icofont-refresh"></i>No Articles Found.</a>
</div>
@endif

@foreach ($articles as $key => $article)
       
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="block-box post-view">
            <div class="post-header">
                <div class="media">
                    <div class="media-body">
                        <div class="user-title">
                            <a href="{{ route('user.brand-profile', ['company_id' => $article->company_id]) }}">
                                <i class="icofont-check"></i> posted by 
                                <a href="{{ route('user.brand-profile', ['company_id' => $article->company_id]) }}">
                                    {{ $article->company_name }}
                                </a>
                            </a>
                        </div>
                        <ul class="entry-meta">
                            <li class="meta-privacy"><i class="icofont-world"></i> Public</li>
                            <li class="meta-time"><i class="icofont-calendar"></i> {{ $article->created_date }}</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="post-body">
                <h5>{{ $article->article_title }}</h5>
                <p>{{ $article->content }}</p>
                @if($article->navigation_link)
                @php 
                $prefix = 'www.';
                $str = $article->navigation_link;
                if (substr($str, 0, strlen($prefix)) == $prefix) {
                    $str = substr($str, strlen($prefix));
                } 
                @endphp
                <p>Check it out at: <a href="{{ $str }}" target="_blank">{{$article->navigation_link}}</a></p>
                @endif
                @if($article->enquiry_number)
                <p>Call Us: <a href="tel:{{$article->enquiry_number}}" target="_blank">{{$article->enquiry_number}}</a></p>
                @endif
                @if ((int) $article->article_format === 2)
                    @if ($article->media->count() <= 1)
                        <div class="post-img">
                            @foreach ($article->media as $key => $media)
                                <img src="{{ url('storage/' . $media->media_path) }}" alt="{{ $article->article_title }}"/>
                            @endforeach
                        </div>
                    @else
                        <ul class="post-img-list">
                            @foreach ($article->media as $key => $media)
                                <li>
                                    <a href="{{ url('storage/' . $media->media_path) }}" target="_blank">
                                        @if ((int) $media->media_type === 1)
                                            <img src="{{ url('storage/' . $media->media_path) }}"
                                                alt="{{ $article->article_title }}" />
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                @endif
                {{-- @php
                    $tags = explode(',', $article->tags);
                @endphp
                <div class="block-box user-blog">
                    <div class="blog-content p-0">
                        <div class="blog-category">
                            @foreach ($tags as $item)
                            <a href="javascript:">#{{$item}}</a>
                            @endforeach                        
                        </div>
                    </div>
                </div> --}}
                <div class="post-meta-wrap">
                    <div class="post-meta">
                        <div class="post-reaction">
                            <div class="reaction-icon">
                                <img src="{{ asset('assets/user/media/figure/reaction_1.png') }}" alt="icon">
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
                    </li>
                    <li><a href="#"><i class="icofont-comment"></i>Comment</a></li>
                    <li class="post-share">
                        <a href="javascript:void(0);" class="share-btn"><i class="icofont-share"></i>Share</a>
                        <ul class="share-list">
                            <li><a href="https://www.facebook.com/sharer/sharer.php?u={{ route('user.news-feed', ['article_title' => $article->article_title]) }}" class="color-fb"><i class="icofont-facebook"></i></a>
                            </li>
                            <li><a href="https://www.linkedin.com/shareArticle?mini=true&url={{ route('user.news-feed', ['article_title' => $article->article_title]) }}" class="color-linkedin"><i class="icofont-linkedin"></i></a>
                            </li>
                            {{-- <li><a href="#" class="color-instagram"><i class="icofont-instagram"></i></a></li> --}}
                            <li><a href="whatsapp://send?text={{$article->article_title.', '.$article->content}}" data-action="share/whatsapp/share" class="color-whatsapp"><i class="icofont-brand-whatsapp"></i></a></li>
                            <li><a href="https://twitter.com/intent/tweet?url={{ route('user.news-feed', ['article_title' => $article->article_title]) }}&text={{$article->article_title.', '.$article->content}}" class="color-twitter"><i class="icofont-twitter"></i></a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="block-box post-view">
            <div class="post-header">
                <div class="media">
                    <div class="media-body">
                        <div class="user-title">
                            <a href="{{ route('user.brand-profile', ['company_id' => $article->company_id]) }}">
                                <i class="icofont-check"></i> posted by 
                                <a href="{{ route('user.brand-profile', ['company_id' => $article->company_id]) }}">
                                    {{ $article->company_name }}
                                </a>
                            </a>
                        </div>
                        <ul class="entry-meta">
                            <li class="meta-privacy"><i class="icofont-world"></i> Public</li>
                            <li class="meta-time"><i class="icofont-calendar"></i> {{ $article->created_date }}</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="post-body">
                <h5>{{ $article->article_title }}</h5>
                <p>{{ $article->content }}</p>
                @if($article->navigation_link)
                @php 
                $prefix = 'www.';
                $str = $article->navigation_link;
                if (substr($str, 0, strlen($prefix)) == $prefix) {
                    $str = substr($str, strlen($prefix));
                } 
                @endphp
                <p>Check it out at: <a href="{{ $str }}" target="_blank">{{$article->navigation_link}}</a></p>
                @endif
                @if($article->enquiry_number)
                <p>Call Us: <a href="tel:{{$article->enquiry_number}}" target="_blank">{{$article->enquiry_number}}</a></p>
                @endif
                @if ((int) $article->article_format === 2)
                    @if ($article->media->count() <= 1)
                        <div class="post-img">
                            @foreach ($article->media as $key => $media)
                                <img src="{{ url('storage/' . $media->media_path) }}" alt="{{ $article->article_title }}"/>
                            @endforeach
                        </div>
                    @else
                        <ul class="post-img-list">
                            @foreach ($article->media as $key => $media)
                                <li>
                                    <a href="{{ url('storage/' . $media->media_path) }}" target="_blank">
                                        @if ((int) $media->media_type === 1)
                                            <img src="{{ url('storage/' . $media->media_path) }}"
                                                alt="{{ $article->article_title }}" />
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                @endif
                {{-- @php
                    $tags = explode(',', $article->tags);
                @endphp
                <div class="block-box user-blog">
                    <div class="blog-content p-0">
                        <div class="blog-category">
                            @foreach ($tags as $item)
                            <a href="javascript:">#{{$item}}</a>
                            @endforeach                        
                        </div>
                    </div>
                </div> --}}
                <div class="post-meta-wrap">
                    <div class="post-meta">
                        <div class="post-reaction">
                            <div class="reaction-icon">
                                <img src="{{ asset('assets/user/media/figure/reaction_1.png') }}" alt="icon">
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
                    </li>
                    <li><a href="#"><i class="icofont-comment"></i>Comment</a></li>
                    <li class="post-share">
                        <a href="javascript:void(0);" class="share-btn"><i class="icofont-share"></i>Share</a>
                        <ul class="share-list">
                            <li><a href="https://www.facebook.com/sharer/sharer.php?u={{ route('user.news-feed', ['article_title' => $article->article_title]) }}" class="color-fb"><i class="icofont-facebook"></i></a>
                            </li>
                            <li><a href="https://www.linkedin.com/shareArticle?mini=true&url={{ route('user.news-feed', ['article_title' => $article->article_title]) }}" class="color-linkedin"><i class="icofont-linkedin"></i></a>
                            </li>
                            {{-- <li><a href="#" class="color-instagram"><i class="icofont-instagram"></i></a></li> --}}
                            <li><a href="whatsapp://send?text={{$article->article_title.', '.$article->content}}" data-action="share/whatsapp/share" class="color-whatsapp"><i class="icofont-brand-whatsapp"></i></a></li>
                            <li><a href="https://twitter.com/intent/tweet?url={{ route('user.news-feed', ['article_title' => $article->article_title]) }}&text={{$article->article_title.', '.$article->content}}" class="color-twitter"><i class="icofont-twitter"></i></a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6 mb-4">
        <div class="block-box post-view">
            <div class="post-header">
                <div class="media">
                    <div class="media-body">
                        <div class="user-title">
                            <a href="{{ route('user.brand-profile', ['company_id' => $article->company_id]) }}">
                                <i class="icofont-check"></i> posted by 
                                <a href="{{ route('user.brand-profile', ['company_id' => $article->company_id]) }}">
                                    {{ $article->company_name }}
                                </a>
                            </a>
                        </div>
                        <ul class="entry-meta">
                            <li class="meta-privacy"><i class="icofont-world"></i> Public</li>
                            <li class="meta-time"><i class="icofont-calendar"></i> {{ $article->created_date }}</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="post-body">
                <h5>{{ $article->article_title }}</h5>
                <p>{{ $article->content }}</p>
                @if($article->navigation_link)
                @php 
                $prefix = 'www.';
                $str = $article->navigation_link;
                if (substr($str, 0, strlen($prefix)) == $prefix) {
                    $str = substr($str, strlen($prefix));
                } 
                @endphp
                <p>Check it out at: <a href="{{ $str }}" target="_blank">{{$article->navigation_link}}</a></p>
                @endif
                @if($article->enquiry_number)
                <p>Call Us: <a href="tel:{{$article->enquiry_number}}" target="_blank">{{$article->enquiry_number}}</a></p>
                @endif
                @if ((int) $article->article_format === 2)
                    @if ($article->media->count() <= 1)
                        <div class="post-img">
                            @foreach ($article->media as $key => $media)
                                <img src="{{ url('storage/' . $media->media_path) }}" alt="{{ $article->article_title }}"/>
                            @endforeach
                        </div>
                    @else
                        <ul class="post-img-list">
                            @foreach ($article->media as $key => $media)
                                <li>
                                    <a href="{{ url('storage/' . $media->media_path) }}" target="_blank">
                                        @if ((int) $media->media_type === 1)
                                            <img src="{{ url('storage/' . $media->media_path) }}"
                                                alt="{{ $article->article_title }}" />
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                @endif
                {{-- @php
                    $tags = explode(',', $article->tags);
                @endphp
                <div class="block-box user-blog">
                    <div class="blog-content p-0">
                        <div class="blog-category">
                            @foreach ($tags as $item)
                            <a href="javascript:">#{{$item}}</a>
                            @endforeach                        
                        </div>
                    </div>
                </div> --}}
                <div class="post-meta-wrap">
                    <div class="post-meta">
                        <div class="post-reaction">
                            <div class="reaction-icon">
                                <img src="{{ asset('assets/user/media/figure/reaction_1.png') }}" alt="icon">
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
                    </li>
                    <li><a href="#"><i class="icofont-comment"></i>Comment</a></li>
                    <li class="post-share">
                        <a href="javascript:void(0);" class="share-btn"><i class="icofont-share"></i>Share</a>
                        <ul class="share-list">
                            <li><a href="https://www.facebook.com/sharer/sharer.php?u={{ route('user.news-feed', ['article_title' => $article->article_title]) }}" class="color-fb"><i class="icofont-facebook"></i></a>
                            </li>
                            <li><a href="https://www.linkedin.com/shareArticle?mini=true&url={{ route('user.news-feed', ['article_title' => $article->article_title]) }}" class="color-linkedin"><i class="icofont-linkedin"></i></a>
                            </li>
                            {{-- <li><a href="#" class="color-instagram"><i class="icofont-instagram"></i></a></li> --}}
                            <li><a href="whatsapp://send?text={{$article->article_title.', '.$article->content}}" data-action="share/whatsapp/share" class="color-whatsapp"><i class="icofont-brand-whatsapp"></i></a></li>
                            <li><a href="https://twitter.com/intent/tweet?url={{ route('user.news-feed', ['article_title' => $article->article_title]) }}&text={{$article->article_title.', '.$article->content}}" class="color-twitter"><i class="icofont-twitter"></i></a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    
@endforeach
@if ($articles->nextPageUrl())
    <div class="block-box load-more-btn">
        <a href="{{ $articles->nextPageUrl() }}" class="item-btn"><i
                class="icofont-refresh"></i>Load More Posts</a>
    </div>
@endif
