@extends('layouts.app')

@section('content')
@php
    $storeAddress = \App\Models\Setting::get('company_address');
    $storeHours = \App\Models\Setting::get('company_operating_hours');
    $storePhone = \App\Models\Setting::get('company_phone');
    $storeLogo = \App\Helpers\BrandHelper::logoUrl();
    $storeName = \App\Helpers\SettingHelper::getCompanyName();
    $collage = $heroImages->take(3)->values();
@endphp

{{-- Hero: judul besar di kiri. Kanan: kolase foto dari Galeri (Hero), atau kartu toko berisi data asli dari Pengaturan bila belum ada foto. --}}
<section class="home-hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h1 class="home-hero__title" data-enter style="--enter-delay: 80ms">{{ \App\Helpers\SettingHelper::getCompanyTagline() }}</h1>
                <p class="home-hero__desc" data-enter style="--enter-delay: 200ms">{{ \App\Helpers\SettingHelper::getCompanyDescription() }}</p>
                <div class="d-flex flex-wrap gap-2" data-enter style="--enter-delay: 320ms">
                    <a href="{{ route('products.index') }}" class="home-btn home-btn--primary">{{ __('common.view_products') }} <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i></a>
                    <button type="button" class="home-btn home-btn--ghost" data-bs-toggle="modal" data-bs-target="#orderManualModal">
                        <i class="bi bi-whatsapp me-2" aria-hidden="true"></i>{{ __('common.shop_now') }}
                    </button>
                </div>
            </div>
            <div class="col-lg-6" data-enter style="--enter-delay: 420ms">
                @if($collage->count() > 0)
                    <div class="hero-collage {{ $collage->count() === 1 ? 'hero-collage--single' : '' }}">
                        @foreach($collage as $index => $image)
                            <figure class="hero-collage__item hero-collage__item--{{ $index + 1 }}" data-parallax="{{ [0, -0.06, 0.05][$index] }}">
                                <img src="{{ $image->image_url }}" alt="{{ $image->title }}"
                                     width="800" height="600"
                                     fetchpriority="{{ $index === 0 ? 'high' : 'low' }}"
                                     loading="{{ $index === 0 ? 'eager' : 'lazy' }}">
                            </figure>
                        @endforeach
                    </div>
                @else
                    <div class="store-card ms-lg-4">
                        <div class="store-card__logo">
                            @if($storeLogo)
                                <img src="{{ $storeLogo }}" alt="" width="52" height="52">
                            @else
                                <strong class="text-dark-brown fs-3">{{ mb_substr($storeName, 0, 1) }}</strong>
                            @endif
                        </div>
                        <p class="store-card__name">{{ $storeName }}</p>
                        <ul class="store-card__list">
                            @if($storeAddress)
                                <li><i class="bi bi-geo-alt" aria-hidden="true"></i><span><strong>{{ __('common.address') }}</strong>{{ $storeAddress }}</span></li>
                            @endif
                            @if($storeHours)
                                <li><i class="bi bi-clock" aria-hidden="true"></i><span><strong>{{ __('common.operating_hours') }}</strong>{{ $storeHours }}<span class="store-status store-status--dark mt-1" data-store-status hidden></span></span></li>
                            @endif
                            @if($storePhone)
                                <li><i class="bi bi-telephone" aria-hidden="true"></i><span><strong>{{ __('common.phone') }}</strong>{{ $storePhone }}</span></li>
                            @endif
                        </ul>
                        <div class="d-flex flex-wrap gap-2">
                            @if($directionsUrl = \App\Helpers\StoreLocation::directionsUrl())
                                <a href="{{ $directionsUrl }}" target="_blank" rel="noopener" class="home-btn home-btn--accent">
                                    <i class="bi bi-sign-turn-right me-2" aria-hidden="true"></i>{{ __('common.directions') }}
                                </a>
                            @endif
                            <a href="{{ route('contact') }}" class="home-btn home-btn--on-dark">{{ __('common.contact_us') }}</a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- Kategori: grid di layar lebar, rak geser di ponsel --}}
@if($categories->count() > 0)
<section class="home-section homepage-categories-section">
    <div class="container">
        <div class="home-head" data-reveal="up">
            <div>
                <h2 class="home-head__title"><span class="hl">{{ __('common.product_categories') }}</span></h2>
                <p class="home-head__sub">{{ __('common.category_tagline') }}</p>
            </div>
            <a href="{{ route('products.index') }}" class="home-head__link">{{ __('common.view_all_categories') }}</a>
        </div>
        <div class="row g-3 cat-rail">
            @foreach($categories as $category)
                <div class="col-12 col-sm-6 col-lg-4">
                    @include('partials.category-tile', ['category' => $category])
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Terakhir Anda lihat: diisi browser dari riwayat lokal pengunjung; tetap tersembunyi bila kosong --}}
<section class="home-section home-recent" id="recentlyViewed" hidden aria-labelledby="recentlyViewedTitle">
    <div class="container">
        <div class="home-head">
            <div>
                <h2 class="home-head__title" id="recentlyViewedTitle"><span class="hl">{{ __('common.recently_viewed') }}</span></h2>
                <p class="home-head__sub">{{ __('common.recently_viewed_sub') }}</p>
            </div>
            <button type="button" class="home-head__link border-0 bg-transparent p-0" data-recent-clear>{{ __('common.recently_viewed_clear') }}</button>
        </div>
        <ul class="recent-list list-unstyled mb-0" data-recent-list></ul>
    </div>
</section>

{{-- Produk unggulan --}}
@if($featuredProducts->count() > 0)
<section class="home-section home-section--soft homepage-products-section">
    <div class="container">
        <div class="home-head" data-reveal="up">
            <div>
                <h2 class="home-head__title"><span class="hl">{{ __('common.featured_products') }}</span></h2>
                <p class="home-head__sub">{{ __('common.featured_products_sub') }}</p>
            </div>
            <a href="{{ route('products.index') }}" class="home-head__link">{{ __('common.view_all') }} {{ __('common.products') }}</a>
        </div>
        <div class="row g-4">
            @foreach($featuredProducts->take(3) as $product)
                <div class="col-md-6 col-lg-4">
                    @include('partials.product-card', ['product' => $product, 'variant' => 'home'])
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Cara pesan: tiga langkah ini sama persis dengan tiga bagian di jendela pesanan --}}
<section class="home-order">
    <div class="container">
        <div class="row g-4 align-items-end">
            <div class="col-lg-4" data-reveal="left">
                <h2 class="home-order__title">{{ __('common.cta_ready_title') }}</h2>
                <p class="home-order__sub">{{ __('common.cta_ready_sub') }}</p>
            </div>
            <div class="col-lg-8">
                <ol class="home-order__steps">
                    <li class="home-order__step" data-reveal="up">
                        <h3>{{ __('common.order_step_items') }}</h3>
                        <p>{{ __('common.order_step_items_sub') }}</p>
                    </li>
                    <li class="home-order__step" data-reveal="up" style="--reveal-delay: 120ms">
                        <h3>{{ __('common.order_step_data') }}</h3>
                        <p>{{ __('common.order_step_data_sub') }}</p>
                    </li>
                    <li class="home-order__step" data-reveal="up" style="--reveal-delay: 240ms">
                        <h3>{{ __('common.order_step_send') }}</h3>
                        <p>{{ __('common.order_step_send_sub') }}</p>
                    </li>
                </ol>
            </div>
        </div>
        <div class="home-order__cta" data-reveal="up">
            <button type="button" class="home-btn home-btn--accent" data-bs-toggle="modal" data-bs-target="#orderManualModal">
                <i class="bi bi-whatsapp me-2" aria-hidden="true"></i>{{ __('common.shop_now') }}
            </button>
            <a href="{{ route('products.index') }}" class="home-btn home-btn--on-dark">{{ __('common.view_catalog') }}</a>
        </div>
    </div>
</section>

{{-- Event: judul di kolom kiri, daftar jadwal di kanan --}}
@if($upcomingEvents->count() > 0)
<section class="home-section homepage-events-section">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="home-events__intro" data-reveal="left">
                    <h2 class="home-head__title"><span class="hl">{{ __('common.upcoming_events') }}</span></h2>
                    <p class="home-head__sub">{{ __('common.upcoming_events_sub') }}</p>
                    <a href="{{ route('events.index') }}" class="home-head__link">{{ __('common.all_events') }}</a>
                </div>
            </div>
            <div class="col-lg-8">
                <ul class="home-events list-unstyled mb-0">
                    @foreach($upcomingEvents->take(3) as $event)
                        <li>
                            <a href="{{ route('events.show', $event) }}" class="home-event">
                                <span class="home-event__date" aria-hidden="true">
                                    <strong>{{ $event->start_date->format('d') }}</strong>
                                    <span>{{ $event->start_date->translatedFormat('M Y') }}</span>
                                </span>
                                <span class="home-event__body">
                                    <span class="home-event__title">{{ $event->localized_title }}</span>
                                    <span class="home-event__meta">
                                        <span><i class="bi bi-calendar3" aria-hidden="true"></i> {{ $event->start_date->translatedFormat('d M Y, H:i') }}</span>
                                        <span><i class="bi bi-geo-alt" aria-hidden="true"></i> {{ $event->localized_location ?: __('common.location_tba') }}</span>
                                    </span>
                                    <span class="home-event__desc">{{ Str::limit($event->localized_short_description ?: strip_tags($event->localized_description), 110) }}</span>
                                </span>
                                @if($event->image)
                                    <img src="{{ $event->image_url }}" alt="" class="home-event__img" width="160" height="120" loading="lazy" decoding="async">
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>
@endif

{{-- Artikel: artikel pertama besar, sisanya bertumpuk di kanan --}}
@if($featuredArticles->count() > 0)
@php $articleCount = min($featuredArticles->count(), 3); @endphp
<section class="home-section home-section--soft homepage-articles-section">
    <div class="container">
        <div class="home-head" data-reveal="up">
            <div>
                <h2 class="home-head__title"><span class="hl">{{ __('common.latest_articles') }}</span></h2>
                <p class="home-head__sub">{{ __('common.articles_sub') }}</p>
            </div>
            <a href="{{ route('articles.index') }}" class="home-head__link">{{ __('common.view_all_articles') }}</a>
        </div>
        <div class="home-articles {{ $articleCount === 1 ? 'home-articles--single' : 'home-articles--many' }}">
            @foreach($featuredArticles->take(3) as $article)
                <div>
                    @include('partials.article-card', ['article' => $article, 'featured' => (bool) $article->is_featured])
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
