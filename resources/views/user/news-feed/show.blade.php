@extends('user.layouts.layout', ['visible' => true])

@section('title', $article->article_title)
@section('meta_description', Str::limit(strip_tags($article->content), 160))

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <div class="card article-detail-card">
                <div class="card-body">
                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('user.news-feed') }}">News Feed</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('user.brand-profile', ['company_id' => $article->company_id]) }}">{{ $article->company_name }}</a></li>
                            <li class="breadcrumb-item active">{{ Str::limit($article->article_title, 50) }}</li>
                        </ol>
                    </nav>

                    <!-- Article Header -->
                    <div class="article-header mb-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="company-avatar me-3">
                                <img src="{{ asset('assets/user/media/figure/company_placeholder.png') }}" 
                                     alt="{{ $article->company_name }}" 
                                     class="rounded-circle" 
                                     width="50" 
                                     height="50">
                            </div>
                            <div>
                                <h5 class="mb-1">
                                    <a href="{{ route('user.brand-profile', ['company_id' => $article->company_id]) }}" 
                                       class="text-decoration-none">
                                        {{ $article->company_name }}
                                    </a>
                                </h5>
                               
                            </div>
                        </div>

                        <h1 class="article-title display-6">{{ $article->article_title }}</h1>
                        
                        @if($article->keywords)
                        <div class="article-tags mt-3">
                            @php
                                $tags = explode(',', $article->keywords);
                            @endphp
                            @foreach ($tags as $tag)
                                <span class="badge bg-light text-dark me-1">#{{ trim($tag) }}</span>
                            @endforeach
                        </div>
                        @endif
                    </div>

                    <!-- Article Media -->
                    @if ((int) $article->article_format === 2 && $article->media->count() > 0)
                        <div class="article-media mb-4">
                            @if ($article->media->count() === 1)
                                <div class="single-media">
                                    @foreach ($article->media as $media)
                                        @if ((int) $media->media_type === 1)
                                            <img src="{{ \App\Services\ImageUploadService::resolveUrl($media->media_path) }}" 
                                                 alt="{{ $article->article_title }}" 
                                                 class="img-fluid rounded w-100">
                                        @elseif ((int) $media->media_type === 2)
                                            <video src="{{ \App\Services\ImageUploadService::resolveUrl($media->media_path) }}" 
                                                   controls 
                                                   class="img-fluid rounded w-100">
                                                Your browser does not support the video tag.
                                            </video>
                                        @endif
                                    @endforeach
                                </div>
                            @else
                                <div class="row">
                                    @foreach ($article->media as $media)
                                        <div class="col-md-6 mb-3">
                                            @if ((int) $media->media_type === 1)
                                                <a href="{{ \App\Services\ImageUploadService::resolveUrl($media->media_path) }}" 
                                                   data-lightbox="article-gallery">
                                                    <img src="{{ \App\Services\ImageUploadService::resolveUrl($media->media_path) }}" 
                                                         alt="{{ $article->article_title }}" 
                                                         class="img-fluid rounded">
                                                </a>
                                            @elseif ((int) $media->media_type === 2)
                                                <video src="{{ \App\Services\ImageUploadService::resolveUrl($media->media_path) }}" 
                                                       controls 
                                                       class="img-fluid rounded">
                                                    Your browser does not support the video tag.
                                                </video>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Article Content -->
                    <div class="article-content mb-4">
                        <div class="content-text">
                            {!! nl2br(e($article->content)) !!}
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="contact-info mb-4">
                        @if($article->navigation_link)
                            @php 
                                $displayLink = $article->navigation_link;
                                $prefix = 'www.';
                                if (substr($displayLink, 0, strlen($prefix)) == $prefix) {
                                    $displayLink = substr($displayLink, strlen($prefix));
                                }
                                $fullLink = (strpos($article->navigation_link, 'http') === 0) 
                                    ? $article->navigation_link 
                                    : 'https://' . $article->navigation_link;
                            @endphp
                            <div class="contact-item mb-2">
                                <strong><i class="icofont-globe"></i> Website:</strong>
                                <a href="{{ $fullLink }}" target="_blank" class="ms-2">{{ $displayLink }}</a>
                            </div>
                        @endif

                        @if($article->enquiry_number)
                            <div class="contact-item mb-2">
                                <strong><i class="icofont-phone"></i> Contact:</strong>
                                <a href="tel:{{ $article->enquiry_number }}" class="ms-2">{{ $article->enquiry_number }}</a>
                            </div>
                        @endif
                    </div>

                    <!-- Social Sharing -->
                    <div class="social-sharing mb-4">
                        <h6>Share this article:</h6>
                        <div class="share-buttons">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}&quote={{ urlencode($article->article_title) }}" 
                               target="_blank" 
                               class="btn btn-sm btn-outline-primary me-2">
                                <i class="icofont-facebook"></i> Facebook
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($article->article_title) }}" 
                               target="_blank" 
                               class="btn btn-sm btn-outline-info me-2">
                                <i class="icofont-twitter"></i> Twitter
                            </a>
                            <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(url()->current()) }}&title={{ urlencode($article->article_title) }}&summary={{ urlencode(Str::limit(strip_tags($article->content), 100)) }}" 
                               target="_blank" 
                               class="btn btn-sm btn-outline-primary me-2">
                                <i class="icofont-linkedin"></i> LinkedIn
                            </a>
                            <a href="whatsapp://send?text={{ urlencode($article->article_title . ' - ' . url()->current()) }}" 
                               class="btn btn-sm btn-outline-success">
                                <i class="icofont-brand-whatsapp"></i> WhatsApp
                            </a>
                        </div>
                    </div>

                    <!-- Article Footer -->
                    <div class="article-footer border-top pt-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="article-stats">
                                <span class="text-muted me-3">
                                    <i class="icofont-thumbs-up"></i> 15 Reactions
                                </span>
                                <span class="text-muted me-3">
                                    <i class="icofont-comment"></i> 2 Comments
                                </span>
                                <span class="text-muted">
                                    <i class="icofont-share"></i> 5 Shares
                                </span>
                            </div>
                            <div class="article-actions">
                                <button class="btn btn-sm btn-outline-primary me-2">
                                    <i class="icofont-thumbs-up"></i> Like
                                </button>
                                <button class="btn btn-sm btn-outline-secondary">
                                    <i class="icofont-bookmark"></i> Save
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Comments Section (Optional) -->
            {{-- <div class="card mt-4">
                <div class="card-body">
                    <h5 class="card-title">Comments</h5>
                    <!-- Add comments functionality here -->
                    <div class="text-center text-muted py-4">
                        <i class="icofont-comment display-4"></i>
                        <p class="mt-2">Comments feature coming soon</p>
                    </div>
                </div>
            </div> --}}
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- About Company -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">About {{ $article->company_name }}</h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <img src="{{ asset('assets/user/media/figure/company_placeholder.png') }}" 
                             alt="{{ $article->company_name }}" 
                             class="rounded-circle mb-2" 
                             width="80" 
                             height="80">
                        <h6>{{ $article->company_name }}</h6>
                    </div>
                    <div class="text-center">
                        <a href="{{ route('user.brand-profile', ['company_id' => $article->company_id]) }}" 
                           class="btn btn-primary btn-sm">
                            View Profile
                        </a>
                    </div>
                </div>
            </div>

            <!-- Related Articles -->
            @if($relatedArticles->count() > 0)
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Related Articles</h6>
                    </div>
                    <div class="card-body">
                        @foreach($relatedArticles as $related)
                            <div class="related-article mb-3 pb-3 border-bottom">
                                <h6 class="mb-1">
                                    <a href="{{ route('news-feed.show', ['id' => $article->id, 'slug' => Str::slug($article->article_title)]) }}" 
                                       class="text-decoration-none">
                                        {{ Str::limit($related->article_title, 60) }}
                                    </a>
                                </h6>
                                
                                @if($related->media->first())
                                    <img src="{{ \App\Services\ImageUploadService::resolveUrl($related->media->first()->media_path) }}" 
                                         alt="{{ $related->article_title }}" 
                                         class="img-fluid rounded mt-2" 
                                         style="max-height: 80px; object-fit: cover;">
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Quick Actions -->
            {{-- <div class="card mt-4">
                <div class="card-header">
                    <h6 class="mb-0">Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('user.news-feed') }}" class="btn btn-outline-primary">
                            <i class="icofont-newspaper"></i> Back to News Feed
                        </a>
                        <button class="btn btn-outline-success" onclick="window.print()">
                            <i class="icofont-print"></i> Print Article
                        </button>
                        <button class="btn btn-outline-info" id="copy-link">
                            <i class="icofont-copy"></i> Copy Link
                        </button>
                    </div>
                </div>
            </div> --}}
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.article-detail-card {
    border: none;
    box-shadow: 0 2px 20px rgba(0,0,0,0.1);
}

.article-title {
    color: #2c3e50;
    line-height: 1.3;
}

.article-content {
    font-size: 1.1rem;
    line-height: 1.7;
    color: #555;
}

.contact-item {
    padding: 8px 0;
    border-bottom: 1px solid #f0f0f0;
}

.contact-item:last-child {
    border-bottom: none;
}

.share-buttons .btn {
    border-radius: 20px;
}

.related-article:last-child {
    border-bottom: none !important;
    margin-bottom: 0 !important;
    padding-bottom: 0 !important;
}

@media (max-width: 768px) {
    .article-title {
        font-size: 1.5rem;
    }
    
    .share-buttons .btn {
        margin-bottom: 8px;
    }
}
</style>
@endpush

@push('scripts')
<script>
// Copy link functionality
document.getElementById('copy-link').addEventListener('click', function() {
    const url = window.location.href;
    navigator.clipboard.writeText(url).then(function() {
        const originalText = this.innerHTML;
        this.innerHTML = '<i class="icofont-check"></i> Link Copied!';
        setTimeout(() => {
            this.innerHTML = originalText;
        }, 2000);
    }.bind(this));
});

// Add lightbox functionality if needed
if (typeof lightbox !== 'undefined') {
    lightbox.option({
        'resizeDuration': 200,
        'wrapAround': true,
        'imageFadeDuration': 300
    });
}
</script>
@endpush