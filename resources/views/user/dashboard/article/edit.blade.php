@extends('user.layouts.layout', ['visible' => true])
@section('content')
    <div class="page-content">
        <div class="container">
            @include('user.dashboard.includes.nav-header', ['user' => auth()->guard('web')->user()])
            <div class="row">
                <div class="col-lg-8">
                    <div class="block-box post-input-tab post-form">
                        <div class="widget-block widget-break-lg">
                            {{ Form::open(['route' => [USER_ROUTE_NAME_PREFIX . '.dashboard.article.update', $model->article_id], 'method' => 'PUT', 'id' => 'post-form', 'files' => true]) }}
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
                                @if ((int) $model->article_format === 1)
                                    <li class="nav-item" role="presentation" data-toggle="tooltip" data-placement="top"
                                        title="Article">
                                        <a class="nav-link {{ (int) $model->article_format === 1 ? 'active' : '' }}"
                                            data-toggle="tab" href="#post-article" data-article_format="1" role="tab"
                                            aria-selected="true"><i class="icofont-copy"></i>Article</a>
                                    </li>
                                @endif
                                @if ((int) $model->article_format === 2)
                                    <li class="nav-item" role="presentation" data-toggle="tooltip" data-placement="top"
                                        title="Media">
                                        <a class="nav-link {{ (int) $model->article_format === 2 ? 'active' : '' }}"
                                            data-toggle="tab" href="#post-media" data-article_format="2" role="tab"
                                            aria-selected="false"><i class="icofont-image"></i>Photo / Video
                                            Album</a>
                                    </li>
                                @endif
                                @if ((int) $model->article_format === 3)
                                    <li class="nav-item" role="presentation" data-toggle="tooltip" data-placement="top"
                                        title="Media URL">
                                        <a class="nav-link {{ (int) $model->article_format === 3 ? 'active' : '' }}"
                                            data-toggle="tab" href="#post-media-link" data-article_format="3" role="tab"
                                            aria-selected="false"><i class="icofont-youtube-play"></i>Media
                                            URL</a>
                                    </li>
                                @endif
                            </ul>
                            <div class="tab-content px-3 my-3">
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        {{ Form::label('article_type', 'Article Type') }}
                                        {{ Form::select('article_type', articleTypes(), $model->article_type, ['class' => 'custom-select', 'placeholder' => '--Select Article Type--']) }}
                                    </div>
                                    <div class="form-group col-md-6">
                                        {{ Form::label('navigation_link', 'Navigation Link') }}
                                        {{ Form::text('navigation_link', $model->navigation_link, ['class' => 'form-control', 'placeholder' => 'Navigation Link']) }}
                                    </div>
                                    <div class="form-group col-md-6">
                                        {{ Form::label('article_title', 'Article Title') }}
                                        {{ Form::text('article_title', $model->article_title, ['class' => 'form-control', 'placeholder' => 'Article Title']) }}
                                    </div>
                                    <div class="form-group col-md-12">
                                        {{ Form::label('content', 'Article Content') }}
                                        {{ Form::textarea('content', $model->content, ['class' => 'form-control', 'placeholder' => 'Share what are you thinking . . .', 'rows' => 5]) }}
                                    </div>
                                </div>
                                <div class="tab-pane fade my-3 {{ (int) $model->article_format === 1 ? 'show active' : '' }}"
                                    id="post-article" role="tabpanel">

                                </div>
                                <div class="tab-pane fade my-3 {{ (int) $model->article_format === 2 ? 'show active' : '' }}"
                                    id="post-media" role="tabpanel">
                                    <div class="form-group">
                                        {{ Form::file('media[]', ['class' => 'dropify', 'multiple' => 'true', 'accept' => 'image/png, image/gif, image/jpeg, video/*']) }}
                                        <div class="block-box post-view mt-3">
                                            <div class="post-body p-0">
                                                @if ((int) $model->article_format === 2)
                                                    <ul class="post-img-list">
                                                        @foreach ($model->media as $key => $value)
                                                            <li>
                                                                @if ((int) $value->media_type === 1)
                                                                    <img src="{{ \App\Services\ImageUploadService::resolveUrl($value->media_path) }}"
                                                                        alt="{{ $model->article_title }}">
                                                                @endif
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade my-3 {{ (int) $model->article_format === 3 ? 'show active' : '' }}"
                                    id="post-media-link" role="tabpanel">
                                    @include('user.dashboard.article.media-link', [
                                        'hideRemove' => true,
                                        'hideAdd' => false,
                                    ])
                                </div>
                                <div class="form-row">
                                    {{ Form::hidden('article_format', $model->article_format, ['id' => 'article_format']) }}
                                    <div class="form-group col-md-6">
                                        {!! HTML::decode(Form::label('tags', 'Tags (#) <sub class="text-danger">180 Char allowed</sub>')) !!}
                                        {{ Form::text('tags', $model->tags, ['class' => 'form-control tags_input', 'placeholder' => 'Tags (#)', "data-role" => "tagsinput"]) }}
                                    </div>
                                    <div class="form-group col-md-6">
                                        {!! HTML::decode(Form::label('keywords', 'Search Keywords <sub class="text-danger">180 Char allowed</sub>')) !!}
                                        {{ Form::text('keywords', $model->keywords, ['class' => 'form-control keyword_input', 'placeholder' => 'Search Keywords', "data-role" => "tagsinput"]) }}
                                    </div>
                                    <div class="form-group col-md-12">
                                        {!! HTML::decode(Form::label('target_location', 'Targeted Zones <sub class="text-danger">Max 20 Locations</sub>')) !!}
                                        {{ Form::select('target_location[]', $zones, $model->target_location, ['class' => 'select2', 'multiple' => true]) }}
                                    </div>
                                </div>
                            </div>
                            <div class="post-footer">
                                <div class="insert-btn">
                                    <a href="javascript:"><i class="icofont-photobucket"></i></a>
                                    <a href="javascript:"><i class="icofont-tags"></i></a>
                                    <a href="javascript:"><i class="icofont-location-pin"></i></a>
                                </div>
                                <div class="submit-btn">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </div>
                            {{ Form::close() }}
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 widget-block widget-break-lg">
                    @include('user.dashboard.profile.widget', ['user' => auth()->guard('web')->user()])
                    {{-- <div class="widget widget-user-about">
                        <div class="widget-heading">
                            <h3 class="widget-title">About Me</h3>
                            <div class="dropdown">
                                <button class="dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">
                                    ...
                                </button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="#">Close</a>
                                    <a class="dropdown-item" href="#">Edit</a>
                                    <a class="dropdown-item" href="#">Delete</a>
                                </div>
                            </div>
                        </div>
                        <div class="user-info">
                            <p>Hi! My name is Rebeca Powel but some people may know me asserty GamePagla! I have a Newbike
                                channel where I stream.</p>
                            <ul class="info-list">
                                <li><span>Joined:</span>24/12/2020</li>
                                <li><span>E-mail:</span>info@gmail.com</li>
                                <li><span>Address:</span>59 Street Neworkcity</li>
                                <li><span>Phone:</span>+123 9856836</li>
                                <li><span>Country:</span>USA</li>
                                <li><span>Web:</span><a href="#">www.rebeca.com</a></li>
                                <li class="social-share"><span>Social:</span>
                                    <div class="social-icon">
                                        <a href="#"><i class="icofont-facebook"></i></a>
                                        <a href="#"><i class="icofont-twitter"></i></a>
                                        <a href="#"><i class="icofont-dribbble"></i></a>
                                        <a href="#"><i class="icofont-whatsapp"></i></a>
                                        <a href="#"><i class="icofont-instagram"></i></a>
                                    </div>
                                </li>
                            </ul>
                        </div>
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
    @push('script')
        <script>
            let mediaRow = `{{ view('user.dashboard.article.media-link', ['hideAdd' => true, 'hideRemove' => false]) }}`;
            $(document).ready(function() {
                $('#article-tab a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
                    var target = $(e.target).data("article_format") // activated tab
                    $('#article_format').val(target);
                });
                $('body').on('click', '.add_row', function() {
                    $('#post-media-link').append(mediaRow)
                });

                $('body').on('click', '.remove_row', function() {
                    let rowLength = $('#post-media-link .form-row').length;
                    if (rowLength >= 2) {
                        $(this).closest('.form-row').remove();
                    }
                });
            });
            $(".tags_input").tagsinput({
                confirmKeys: [13, 32, 44],
            })
            $('.keyword_input').tagsinput('refresh');
        </script>
        {!! JsValidator::formRequest('App\Http\Requests\User\ArticleRequest', '#post-form') !!}
    @endpush
@endsection
