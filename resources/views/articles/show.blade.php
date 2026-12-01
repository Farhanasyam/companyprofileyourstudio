@extends('layouts.app')


@section('content')
<!-- Article Header -->
<section class="py-5 article-detail-page">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="modern-breadcrumb">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{ route('home') }}">
                                    <i class="bi bi-house-door"></i>{{ __('common.home') }}
                                </a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('articles.index') }}">
                                    <i class="bi bi-newspaper"></i>{{ __('common.articles') }}
                                </a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">
                                <i class="bi bi-file-text"></i>{{ $article->localized_title ?? $article->title }}
                            </li>
                        </ol>
                    </nav>
                </div>
                
                <h1 class="display-5 fw-bold mb-3">{{ $article->localized_title ?? $article->title }}</h1>
                
                <div class="d-flex align-items-center text-muted mb-4">
                    <i class="bi bi-calendar me-2"></i>
                    <span class="me-3">{{ $article->published_at ? $article->published_at->format('d M Y') : '-' }}</span>
                    <i class="bi bi-eye me-2"></i>
                    <span>{{ __('common.seen_count', ['count' => $article->views]) }}</span>
                </div>
                
                @if($article->tags)
                    <div class="mb-4">
                        @foreach($article->tags as $tag)
                            <span class="badge bg-primary me-2">{{ $tag }}</span>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Article Content -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                @if($article->featured_image)
                    <div class="mb-4">
                        <img src="{{ $article->featured_image_url }}" 
                             class="img-fluid rounded shadow" 
                             alt="{{ $article->localized_title ?? $article->title }}"
                             style="max-height: 400px; width: 100%; object-fit: cover;">
                    </div>
                @endif
                
                @if($article->localized_excerpt ?? $article->excerpt)
                    <div class="alert alert-info article-summary-box">
                        <h5>{{ __('common.summary') }}</h5>
                        <div class="mb-0 article-html">{!! $article->excerpt_html !!}</div>
                    </div>
                @endif
                
                <div class="article-content article-html">
                    <div class="article-content-inner">
                        {!! $article->content_html !!}
                    </div>
                </div>
                
                <!-- Article Meta -->
                <div class="mt-5 pt-4 border-top">
                    <div class="row">
                        <div class="col-md-12">
                            <h6>{{ __('common.article_info') }}</h6>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-calendar me-2"></i>{{ __('common.published') }}: {{ $article->published_at ? $article->published_at->format('d M Y H:i') : '-' }}</li>
                                <li><i class="bi bi-eye me-2"></i>{{ __('common.seen_count', ['count' => $article->views]) }}</li>
                                <li><i class="bi bi-clock me-2"></i>{{ __('common.reading_time_min', ['min' => $article->reading_time]) }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Produk di artikel ini: pembaca bisa langsung melihat & memesan barang yang dibahas --}}
@if($articleProducts->isNotEmpty())
<section class="home-section home-section--soft article-products-section" aria-labelledby="articleProductsTitle">
    <div class="container">
        <div class="home-head">
            <div>
                <h2 class="home-head__title" id="articleProductsTitle"><span class="hl">{{ __('common.products_in_article') }}</span></h2>
                <p class="home-head__sub">{{ __('common.products_in_article_sub') }}</p>
            </div>
        </div>
        <div class="row g-4">
            @foreach($articleProducts as $product)
                <div class="col-sm-6 col-lg-4">
                    @include('partials.product-card', ['product' => $product, 'variant' => 'catalog'])
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Related Articles -->
@if($relatedArticles->count() > 0)
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <h3 class="fw-bold mb-4">{{ __('common.related_articles') }}</h3>
                <div class="row g-3">
                    @foreach($relatedArticles as $relatedArticle)
                        <div class="col-md-4">
                            <div class="art-card">
                                <a href="{{ route('articles.show', $relatedArticle) }}" class="art-card__img-wrap">
                                    @if($relatedArticle->featured_image)
                                        <img src="{{ $relatedArticle->featured_image_url }}"
                                             class="art-card__img"
                                             alt="{{ $relatedArticle->localized_title ?? $relatedArticle->title }}"
                                             loading="lazy">
                                    @else
                                        <span class="art-card__noimg"><i class="bi bi-newspaper"></i></span>
                                    @endif
                                </a>
                                <div class="art-card__body">
                                    <h3 class="art-card__title">
                                        <a href="{{ route('articles.show', $relatedArticle) }}">{{ $relatedArticle->localized_title ?? $relatedArticle->title }}</a>
                                    </h3>
                                    <p class="art-card__excerpt">{{ Str::limit(strip_tags($relatedArticle->excerpt_html ?: $relatedArticle->content_html), 80) }}</p>
                                    <div class="art-card__actions">
                                        <a href="{{ route('articles.show', $relatedArticle) }}" class="art-card__read-btn">
                                            <i class="bi bi-arrow-right-circle"></i> {{ __('common.read_article') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<!-- CTA Section -->
{{-- Pita penutup: sebelumnya teks putih di atas kuning (kontras sekitar 1.3:1), kini memakai pita cokelat tua yang sama dengan beranda --}}
<section class="home-order">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="home-order__title">{{ __('common.article_cta_title') }}</h2>
                <p class="home-order__sub mx-auto mb-4">{{ __('common.article_cta_sub') }}</p>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <a href="{{ route('products.index') }}" class="home-btn home-btn--accent">
                        {{ __('common.view_products') }}
                    </a>
                    <a href="{{ route('articles.index') }}" class="home-btn home-btn--on-dark">
                        {{ __('common.other_articles') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
.article-content {
    font-size: 1.1rem;
    line-height: 1.8;
}

.article-content h1,
.article-content h2,
.article-content h3,
.article-content h4,
.article-content h5,
.article-content h6 {
    margin-top: 2rem;
    margin-bottom: 1rem;
    font-weight: 600;
}

.article-content p {
    margin-bottom: 1.5rem;
}

.article-content img {
    max-width: 100%;
    height: auto;
    border-radius: 0.5rem;
    margin: 1.5rem 0;
}

.article-content blockquote {
    border-left: 4px solid #007bff;
    padding-left: 1rem;
    margin: 1.5rem 0;
    font-style: italic;
    color: #6c757d;
}

.article-content ul,
.article-content ol {
    margin-bottom: 1.5rem;
    padding-left: 2rem;
}

.article-content li {
    margin-bottom: 0.5rem;
}
</style>
@endpush
