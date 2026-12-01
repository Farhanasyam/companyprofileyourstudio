<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    {!! app('seo')->renderMetaTags() !!}
    
    <!-- Favicon: logo toko di semua halaman (lihat FaviconHelper) -->
    {!! \App\Helpers\FaviconHelper::renderFaviconTags() !!}
    
    <!-- Critical CSS + main styles (path relatif agar tetap jalan di hosting) -->
    <link href="/css/critical.css?v=4" rel="stylesheet">
    
    <!-- CSS: vendor + main -->
    {{-- Bootstrap memuat grid/layout: harus render-blocking agar tidak ada layout loncat (CLS) saat loader hilang.
         Ikon boleh menyusul (async). --}}
    <link href="/vendor/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link href="/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet" media="print" onload="this.media='all'">
    <link href="/css/modern-styles.css?v=33" rel="stylesheet">
    <link href="/css/countdown.css?v=2" rel="stylesheet">
    <link rel="preload" href="/fonts/fraunces-latin-wght.woff2" as="font" type="font/woff2" crossorigin>
    <link href="/css/studio.css?v=10" rel="stylesheet">
    <script>
        // Aktifkan animasi hanya bila pengguna tidak memilih "kurangi gerakan".
        // Jika motion.js gagal dimuat dalam 3 detik, kelas dicabut agar konten tidak tetap tersembunyi.
        (function () {
            if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            var r = document.documentElement;
            r.classList.add('js-motion');
            setTimeout(function () { if (!window.studioMotion) r.classList.remove('js-motion'); }, 3000);
        })();
    </script>
    <noscript>
        <link href="/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    </noscript>
    
    @stack('styles')
    
    <!-- JSON-LD Structured Data -->
    {!! app('seo')->renderJsonLd() !!}

    {{-- Gambar konten yang gagal dimuat (file hilang/terhapus) diganti placeholder bertema,
         bukan ikon rusak + teks alt. Dipasang di <head> agar menangkap error sejak awal. --}}
    <script>
        (function () {
            var ph = 'data:image/svg+xml,' + encodeURIComponent('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 300"><rect width="400" height="300" fill="#f7efe3"/><g fill="none" stroke="#d39f69" stroke-width="10" stroke-linejoin="round" opacity=".75"><rect x="150" y="105" width="100" height="80" rx="12"/><path d="M155 175l30-30 25 22 15-12 20 20"/></g><circle cx="225" cy="128" r="8" fill="#d39f69" opacity=".75"/></svg>');
            document.addEventListener('error', function (e) {
                var img = e.target;
                if (!img || img.tagName !== 'IMG' || img.dataset.fallback || img.closest('.site-loader, .order-modal, .navbar-modern')) return;
                img.dataset.fallback = '1';
                img.removeAttribute('srcset');
                img.src = ph;
                img.classList.add('img-fallback');
            }, true);
        })();
    </script>
</head>
<body>
    @php
        // Logo toko: dari Pengaturan, atau logo bawaan public/images/logo.png (lihat BrandHelper)
        $siteLogoUrl = \App\Helpers\BrandHelper::logoUrl();
        $companyName = \App\Models\Setting::get('company_name', 'Your Studio Art Store');
    @endphp
    {{-- Intro bermerek: logo muncul, stabilo tergambar di bawah nama toko, lalu terangkat seperti tirai.
         Tampil di setiap muat halaman: penuh di kunjungan pertama per sesi, versi singkat di halaman berikutnya. --}}
    <div class="site-loader" id="siteLoader" role="status" aria-label="Memuat halaman">
        <div class="site-loader__inner">
            <div class="site-loader__mark">
                @if($siteLogoUrl)
                    <img src="{{ $siteLogoUrl }}" alt="" width="56" height="56">
                @else
                    <span>{{ mb_substr($companyName, 0, 1) }}</span>
                @endif
            </div>
            <p class="site-loader__name"><span>{{ $companyName }}</span></p>
        </div>
    </div>
    <script>
        (function () {
            var seen = false;
            try { seen = sessionStorage.getItem('introSeen') === '1'; sessionStorage.setItem('introSeen', '1'); } catch (e) {}
            // Kunjungan berikutnya dalam sesi yang sama: intro tetap tampil, tapi versi singkat
            if (seen) document.getElementById('siteLoader').classList.add('site-loader--quick');
        })();
    </script>

    <!-- Modern Navigation -->
    <nav class="navbar navbar-expand-lg navbar-modern fixed-top">
        <div class="container">
            <a class="navbar-brand modern-brand" href="{{ url('/') }}">
                @if($siteLogoUrl)
                    <img src="{{ $siteLogoUrl }}" alt="{{ $companyName }}" class="brand-logo">
                @else
                    <span class="brand-fallback"><span class="brand-fallback-mark">Y</span>{{ $companyName }}</span>
                @endif
            </a>
            
            {{-- Ponsel: cari & keranjang tetap terlihat di luar menu lipat --}}
            <div class="nav-quick d-lg-none ms-auto">
                <button type="button" class="nav-quick__btn" data-search-open aria-label="{{ __('common.search_open') }}">
                    <i class="bi bi-search" aria-hidden="true"></i>
                </button>
                <button type="button" class="nav-quick__btn" data-bs-toggle="modal" data-bs-target="#orderManualModal" aria-label="{{ __('common.order_via_wa') }}">
                    <i class="bi bi-cart3" aria-hidden="true"></i>
                    <span class="cart-badge" data-cart-count hidden></span>
                </button>
            </div>
            <button class="navbar-toggler modern-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Buka menu">
                <span class="toggler-line" aria-hidden="true"></span>
                <span class="toggler-line" aria-hidden="true"></span>
                <span class="toggler-line" aria-hidden="true"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto modern-nav">
                    <li class="nav-item">
                        <a class="nav-link modern-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ url('/') }}">
                            {{ __('common.home') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link modern-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                            {{ __('common.products') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link modern-link {{ request()->routeIs('articles.*') ? 'active' : '' }}" href="{{ route('articles.index') }}">
                            {{ __('common.articles') }}
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle modern-link {{ request()->routeIs('events.*') ? 'active' : '' }}" href="#" id="eventsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            {{ __('common.events') }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end modern-dropdown" aria-labelledby="eventsDropdown">
                            <li><a class="dropdown-item {{ request()->routeIs('events.index') ? 'active' : '' }}" href="{{ route('events.index') }}">
                                <i class="bi bi-calendar3 me-2" aria-hidden="true"></i>{{ __('common.events_filter_all') }}
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item {{ request()->routeIs('events.upcoming') ? 'active' : '' }}" href="{{ route('events.upcoming') }}">
                                <i class="bi bi-clock me-2" aria-hidden="true"></i>{{ __('common.events_upcoming_badge') }}
                            </a></li>
                            <li><a class="dropdown-item {{ request()->routeIs('events.completed') ? 'active' : '' }}" href="{{ route('events.completed') }}">
                                <i class="bi bi-check-circle me-2" aria-hidden="true"></i>{{ __('common.events_completed_badge') }}
                            </a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link modern-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
                            {{ __('common.about') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link modern-link {{ request()->routeIs('gallery') ? 'active' : '' }}" href="{{ route('gallery') }}">
                            {{ __('common.gallery') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link modern-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">
                            {{ __('common.contact') }}
                        </a>
                    </li>
                </ul>

                <div class="navbar-nav-wrap navbar-actions order-lg-2">
                    <ul class="navbar-nav navbar-actions__order">
                        <li class="nav-item d-none d-lg-flex align-items-center me-2">
                            <button type="button" class="nav-search-btn" data-search-open>
                                <i class="bi bi-search" aria-hidden="true"></i>
                                <span>{{ __('common.search') }}</span>
                                <kbd aria-hidden="true">/</kbd>
                            </button>
                        </li>
                        <li class="nav-item d-flex align-items-center">
                            <button type="button" class="btn btn-order-wa rounded-pill px-3 py-2 d-inline-flex align-items-center" data-bs-toggle="modal" data-bs-target="#orderManualModal" aria-label="{{ __('common.order_via_wa') }}">
                                <i class="bi bi-cart-plus me-1" aria-hidden="true"></i><span class="d-none d-md-inline">{{ __('common.order') }}</span>
                                <span class="cart-badge" data-cart-count hidden></span>
                            </button>
                        </li>
                    </ul>
                    <ul class="navbar-nav navbar-actions__social modern-social">
                        @if(\App\Models\Setting::get('instagram_url'))
                            <li class="nav-item d-lg-none">
                                <a class="nav-link social-link instagram" href="{{ \App\Models\Setting::get('instagram_url') }}" target="_blank" rel="noopener" title="Instagram" aria-label="Instagram">
                                    <i class="bi bi-instagram" aria-hidden="true"></i>
                                </a>
                            </li>
                        @endif
                        @if(\App\Models\Setting::get('shopee_url'))
                            <li class="nav-item d-lg-none">
                                <a class="nav-link social-link shopee" href="{{ \App\Models\Setting::get('shopee_url') }}" target="_blank" rel="noopener" title="Shopee" aria-label="Shopee">
                                    <i class="bi bi-shop" aria-hidden="true"></i>
                                </a>
                            </li>
                        @endif
                        @if(\App\Models\Setting::get('tiktok_url'))
                            <li class="nav-item d-lg-none">
                                <a class="nav-link social-link tiktok" href="{{ \App\Models\Setting::get('tiktok_url') }}" target="_blank" rel="noopener" title="TikTok" aria-label="TikTok">
                                    <i class="bi bi-tiktok" aria-hidden="true"></i>
                                </a>
                            </li>
                        @endif
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle modern-link social-link language-toggle" href="#" id="languageDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" title="Bahasa" aria-label="Pilih bahasa">
                                <i class="bi bi-translate" aria-hidden="true"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end modern-dropdown" aria-labelledby="languageDropdown">
                                <li><a class="dropdown-item {{ app()->getLocale() == 'id' ? 'active' : '' }}" href="{{ route('lang.switch', 'id') }}" lang="id">Bahasa Indonesia</a></li>
                                <li><a class="dropdown-item {{ app()->getLocale() == 'en' ? 'active' : '' }}" href="{{ route('lang.switch', 'en') }}" lang="en">English</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
    <script>
        // Jarak konten = tinggi navbar sebenarnya (bukan angka tetap 100px yang menyisakan strip di bawah navbar)
        (function () {
            var nav = document.querySelector('.navbar-modern');
            if (!nav) return;
            function setNavHeight() {
                if (nav.querySelector('.navbar-collapse.show')) return; // menu mobile sedang terbuka
                var scrolled = nav.classList.contains('scrolled');
                if (scrolled) nav.classList.remove('scrolled');
                document.documentElement.style.setProperty('--nav-h', nav.offsetHeight + 'px');
                if (scrolled) nav.classList.add('scrolled');
            }
            setNavHeight();
            window.addEventListener('resize', setNavHeight);
            window.addEventListener('load', setNavHeight);
        })();
    </script>

    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Modal Order via WhatsApp - produk diload saat modal dibuka (lazy) agar halaman sangat cepat -->
    <div class="modal fade" id="orderManualModal" tabindex="-1" aria-labelledby="orderManualModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content order-modal">
                <div class="modal-header order-modal__header">
                    <div class="order-modal__heading">
                        <span class="order-modal__icon"><i class="bi bi-bag-heart"></i></span>
                        <div>
                            <h5 class="modal-title" id="orderManualModalLabel">{{ __('common.order_products_modal') }}</h5>
                            <p class="order-modal__subtitle mb-0">Pilih barang, isi data, lalu kirim pesanan via WhatsApp.</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="formOrderManual" data-no-enhance novalidate>
                    <div class="modal-body order-modal__body">
                        <!-- Daftar item (setiap baris = 1 barang) -->
                        <div class="order-section" id="order_items_wrap">
                            <div class="order-section__head">
                                <h6 class="order-section__title"><span class="order-section__step">1</span>Barang pesanan</h6>
                                <div class="order-section__meta">
                                    <button type="button" class="order-clear-btn d-none" id="order_btn_clear_all" title="Kosongkan daftar" aria-label="Kosongkan daftar">
                                        <i class="bi bi-x-circle"></i><span class="order-clear-btn__text ms-1">Kosongkan</span>
                                    </button>
                                    <span class="order-count-badge" id="order_item_count">0 barang</span>
                                </div>
                            </div>
                            <div id="order_items_list" class="order-items-list">
                                <div class="order-item-row" data-row="1">
                                    <div class="order-item-thumb" aria-hidden="true">
                                        <img src="" alt="" class="order-item-thumb__img d-none" onerror="this.classList.add('d-none'); this.nextElementSibling.classList.remove('d-none');">
                                        <i class="bi bi-box-seam order-item-thumb__icon"></i>
                                    </div>
                                    <div class="order-item-main">
                                        <select class="form-select order-select" id="order_select_product" aria-label="Pilih produk">
                                            <option value="">-- Memuat... --</option>
                                        </select>
                                    </div>
                                    <div class="order-item-controls">
                                        <div class="order-row-actions d-none">
                                            <div class="order-qty-group">
                                                <button type="button" class="order-qty-btn order-qty-minus" aria-label="Kurangi"><i class="bi bi-dash-lg"></i></button>
                                                <input type="number" class="order-qty" value="1" min="0" max="999" aria-label="Jumlah">
                                                <button type="button" class="order-qty-btn order-qty-plus" aria-label="Tambah"><i class="bi bi-plus-lg"></i></button>
                                            </div>
                                        </div>
                                        <button type="button" class="order-icon-btn order-btn-detail d-none" aria-label="Detail produk" title="Detail produk"><i class="bi bi-info-circle"></i></button>
                                        <button type="button" class="order-icon-btn order-icon-btn--danger order-row-remove d-none" aria-label="Hapus barang" title="Hapus barang"><i class="bi bi-trash3"></i></button>
                                    </div>
                                </div>
                            </div>
                            <div class="order-items-toolbar">
                                <button type="button" class="order-add-btn" id="order_btn_tambah_item">
                                    <i class="bi bi-plus-circle me-2"></i>Tambah barang lain
                                </button>
                            </div>
                        </div>

                        <div class="order-section">
                            <div class="order-section__head">
                                <h6 class="order-section__title"><span class="order-section__step">2</span>Data pemesan</h6>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="order_nama_pemesan" class="form-label">Nama Pemesan <span class="order-required">*</span></label>
                                    <div class="order-input">
                                        <i class="bi bi-person"></i>
                                        <input type="text" class="form-control" id="order_nama_pemesan" name="nama_pemesan" required placeholder="Nama Anda" autocomplete="name">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="order_no_hp" class="form-label">No. HP / WhatsApp <span class="order-required">*</span></label>
                                    <div class="order-input">
                                        <i class="bi bi-whatsapp"></i>
                                        <input type="tel" class="form-control" id="order_no_hp" name="no_hp" required placeholder="08xxxxxxxxxx" autocomplete="tel" inputmode="tel">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="order-section">
                            <div class="order-section__head">
                                <h6 class="order-section__title"><span class="order-section__step">3</span>Pengiriman</h6>
                            </div>
                            <div class="order-ship-options" role="radiogroup" aria-label="Metode pengiriman">
                                <label class="order-ship-option">
                                    <input type="radio" name="metode_pengiriman" value="kirim" checked>
                                    <span class="order-ship-option__box">
                                        <i class="bi bi-truck"></i>
                                        <span>
                                            <strong>Dikirim ke alamat</strong>
                                            <small>Ongkir dikonfirmasi via WhatsApp</small>
                                        </span>
                                    </span>
                                </label>
                                <label class="order-ship-option">
                                    <input type="radio" name="metode_pengiriman" value="ambil">
                                    <span class="order-ship-option__box">
                                        <i class="bi bi-shop"></i>
                                        <span>
                                            <strong>Ambil di toko</strong>
                                            <small>Tanpa ongkos kirim</small>
                                        </span>
                                    </span>
                                </label>
                            </div>
                            @php
                                $pickupAddress = \App\Models\Setting::get('company_address');
                                $pickupHours = \App\Models\Setting::get('company_operating_hours');
                            @endphp
                            <div class="order-pickup-info d-none" id="order_pickup_info">
                                <i class="bi bi-geo-alt"></i>
                                <div>
                                    <strong>Lokasi pengambilan</strong>
                                    @if($pickupAddress)
                                        <p class="mb-0">{{ $pickupAddress }}</p>
                                    @endif
                                    @if($pickupHours)
                                        <small>{{ $pickupHours }}</small>
                                        <span class="store-status" data-store-status hidden></span>
                                    @endif
                                    @unless($pickupAddress || $pickupHours)
                                        <p class="mb-0">Alamat toko akan dikirim oleh admin via WhatsApp.</p>
                                    @endunless
                                    @if($pickupDirections = \App\Helpers\StoreLocation::directionsUrl())
                                        <a href="{{ $pickupDirections }}" target="_blank" rel="noopener" class="directions-link">
                                            <i class="bi bi-sign-turn-right" aria-hidden="true"></i>{{ __('common.directions') }}
                                        </a>
                                    @endif
                                </div>
                            </div>
                            <div class="row g-3 mt-1" id="order_address_fields">
                                <div class="col-12">
                                    <div class="order-location">
                                        <div class="order-location__head">
                                            <span class="order-location__label"><i class="bi bi-pin-map"></i>Titik lokasi <span class="order-optional">(disarankan)</span></span>
                                            <div class="order-location__actions">
                                                <button type="button" class="order-location-btn" id="order_btn_locate">
                                                    <i class="bi bi-crosshair"></i><span>Gunakan lokasi saya</span>
                                                </button>
                                                <button type="button" class="order-location-btn order-location-btn--ghost" id="order_btn_pick_map">
                                                    <i class="bi bi-map"></i><span>Pilih di peta</span>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="order-location__panel d-none" id="order_location_panel">
                                            <div class="order-location__search">
                                                <i class="bi bi-search"></i>
                                                <input type="search" class="form-control" id="order_location_search" placeholder="Cari jalan, gedung, atau tempat…" autocomplete="off" enterkeyhint="search">
                                                <button type="button" class="order-location-search-btn" id="order_btn_location_search">Cari</button>
                                            </div>
                                            <div class="order-location__results d-none" id="order_location_results" role="listbox"></div>
                                            <div class="order-location__map" id="order_location_map"></div>
                                            <small class="order-location__hint" id="order_location_hint">Perbesar peta, lalu ketuk lokasi Anda atau geser pin untuk menyesuaikan titik.</small>
                                        </div>
                                        <div class="order-location__status d-none" id="order_location_status">
                                            <i class="bi bi-geo-alt-fill"></i>
                                            <div class="order-location__status-text">
                                                <strong>Titik lokasi ditandai</strong>
                                                <small id="order_location_coords"></small>
                                                <small class="order-location__geocode" id="order_location_geocode" aria-live="polite"></small>
                                                <a href="#" id="order_location_link" target="_blank" rel="noopener">Lihat di Google Maps <i class="bi bi-box-arrow-up-right"></i></a>
                                            </div>
                                            <button type="button" class="order-icon-btn order-icon-btn--danger" id="order_btn_location_clear" aria-label="Hapus titik lokasi" title="Hapus titik lokasi"><i class="bi bi-x-lg"></i></button>
                                        </div>
                                        <input type="hidden" name="latitude" id="order_latitude">
                                        <input type="hidden" name="longitude" id="order_longitude">
                                    </div>
                                </div>
                                <div class="col-12 d-none" id="order_autofill_note">
                                    <div class="order-autofill-note">
                                        <i class="bi bi-info-circle" aria-hidden="true"></i>
                                        <span>Wilayah &amp; kode pos bertanda terisi otomatis dari titik lokasi. Periksa dan ubah bila kurang tepat, lalu isi Alamat lengkap (jalan, nomor rumah, RT/RW).</span>
                                    </div>
                                </div>
                                {{-- Wilayah berjenjang: tiap pilihan hanya menampilkan wilayah di bawah pilihan sebelumnya --}}
                                <div class="col-md-6">
                                    <label for="order_provinsi" class="form-label">Provinsi <span class="order-required">*</span></label>
                                    <select class="form-select order-region-select" id="order_provinsi" name="provinsi" required data-placeholder="Pilih provinsi">
                                        <option value="">Memuat provinsi…</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="order_kota" class="form-label">Kota / Kabupaten <span class="order-required">*</span></label>
                                    <select class="form-select order-region-select" id="order_kota" name="kota" required disabled data-placeholder="Pilih kota / kabupaten" data-waiting="Pilih provinsi dulu">
                                        <option value="">Pilih provinsi dulu</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="order_kecamatan" class="form-label">Kecamatan <span class="order-required">*</span></label>
                                    <select class="form-select order-region-select" id="order_kecamatan" name="kecamatan" required disabled data-placeholder="Pilih kecamatan" data-waiting="Pilih kota / kabupaten dulu">
                                        <option value="">Pilih kota / kabupaten dulu</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="order_kelurahan" class="form-label">Kelurahan / Desa <span class="order-required">*</span></label>
                                    <select class="form-select order-region-select" id="order_kelurahan" name="kode_wilayah" required disabled data-placeholder="Pilih kelurahan / desa" data-waiting="Pilih kecamatan dulu">
                                        <option value="">Pilih kecamatan dulu</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="order_kode_pos" class="form-label">Kode pos <span class="order-required">*</span></label>
                                    <input type="text" class="form-control" id="order_kode_pos" name="kode_pos" required placeholder="Terisi otomatis dari kelurahan" inputmode="numeric" maxlength="5" pattern="[0-9]{5}" autocomplete="postal-code">
                                </div>
                                <div class="col-12">
                                    <label for="order_alamat" class="form-label">Alamat lengkap <span class="order-required">*</span></label>
                                    <textarea class="form-control" id="order_alamat" name="alamat" rows="2" required placeholder="Nama jalan, nomor rumah, RT/RW, patokan" autocomplete="street-address"></textarea>
                                </div>
                            </div>
                            <div class="mt-3">
                                <label for="order_catatan" class="form-label">Catatan <span class="order-optional">(opsional)</span></label>
                                <textarea class="form-control" id="order_catatan" name="catatan" rows="2" placeholder="Patokan lokasi, waktu pengiriman, permintaan khusus, dll."></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer order-modal__footer">
                        <button type="button" class="order-cancel-btn" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="order-submit-btn" id="btnKirimOrder">
                            <i class="bi bi-whatsapp me-1"></i>Kirim ke WhatsApp
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Detail Produk (popup dari tombol Detail di keranjang) -->
    <div class="modal fade" id="orderDetailModal" tabindex="-1" aria-labelledby="orderDetailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="orderDetailModalLabel">{{ __('common.product_detail_modal') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="order-detail-image-wrap">
                        <img id="order_detail_img" src="" alt="" class="order-detail-img">
                        <div id="order_detail_noimg" class="order-detail-noimg d-none"><i class="bi bi-image"></i> Tidak ada gambar</div>
                    </div>
                    <div class="p-4">
                        <h6 id="order_detail_name" class="mb-2"></h6>
                        <p id="order_detail_category" class="mb-2 small text-muted" style="display: none;"><strong>{{ __('common.category') }}:</strong> <span id="order_detail_category_value"></span></p>
                        <div class="small"><strong class="text-secondary">{{ __('common.short_description') }}</strong></div>
                        <div id="order_detail_desc" class="text-muted small mt-1"></div>
                        <span id="order_detail_no_desc" class="d-none">{{ __('common.no_short_description') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Pencarian instan: dibuka lewat tombol Cari, tombol "/" atau Ctrl+K. Panah atas/bawah memilih, Enter membuka, Escape menutup. --}}
    <dialog class="site-search" id="siteSearch" aria-labelledby="siteSearchLabel">
        <form class="site-search__form" method="GET" action="{{ route('products.index') }}" role="search">
            <label for="siteSearchInput" id="siteSearchLabel" class="visually-hidden">{{ __('common.search_label') }}</label>
            <i class="bi bi-search site-search__icon" aria-hidden="true"></i>
            <input type="search" id="siteSearchInput" name="search" class="site-search__input" placeholder="{{ __('common.search_placeholder') }}"
                   autocomplete="off" spellcheck="false" role="combobox" aria-expanded="false" aria-controls="siteSearchResults" aria-autocomplete="list">
            <button type="button" class="site-search__close" data-search-close aria-label="{{ __('common.close') }}"><kbd>Esc</kbd></button>
        </form>
        <ul class="site-search__results" id="siteSearchResults" role="listbox" aria-label="{{ __('common.search_results') }}"></ul>
        <p class="site-search__status" id="siteSearchStatus" aria-live="polite">{{ __('common.search_hint') }}</p>
    </dialog>

    <!-- Footer -->
    <footer class="site-footer text-light py-5 mt-0 footer-no-gap">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>{{ \App\Helpers\SettingHelper::getCompanyName() }}</h5>
                    <p>{{ \App\Helpers\SettingHelper::getCompanyDescription() }}</p>
                </div>
                <div class="col-md-4">
                    <h5>{{ __('common.contact') }}</h5>
                    <p>
                        @if(\App\Models\Setting::get('company_address'))
                            <i class="bi bi-geo-alt me-2"></i>{{ \App\Models\Setting::get('company_address') }}<br>
                        @endif
                        @if(\App\Models\Setting::get('company_phone'))
                            <i class="bi bi-telephone me-2"></i>{{ \App\Models\Setting::get('company_phone') }}<br>
                        @endif
                        @if(\App\Models\Setting::get('company_email'))
                            <i class="bi bi-envelope me-2"></i>{{ \App\Models\Setting::get('company_email') }}
                        @endif
                    </p>
                </div>
                <div class="col-md-4">
                    <h5>{{ __('common.operating_hours') }}</h5>
                    <span class="store-status store-status--dark" data-store-status hidden></span>
                    <p>{{ \App\Models\Setting::get('company_operating_hours', __('common.operating_hours_default')) }}</p>
                    
                    <h6 class="mt-3">{{ __('common.follow_us') }}</h6>
                    <div class="d-flex gap-2">
                        @if(\App\Models\Setting::get('instagram_url'))
                            <a href="{{ \App\Models\Setting::get('instagram_url') }}" target="_blank" rel="noopener" class="footer-social" aria-label="Instagram">
                                <i class="bi bi-instagram fs-4" aria-hidden="true"></i>
                            </a>
                        @endif
                        @if(\App\Models\Setting::get('shopee_url'))
                            <a href="{{ \App\Models\Setting::get('shopee_url') }}" target="_blank" rel="noopener" class="footer-social" aria-label="Shopee">
                                <i class="bi bi-shop fs-4" aria-hidden="true"></i>
                            </a>
                        @endif
                        @if(\App\Models\Setting::get('facebook_url'))
                            <a href="{{ \App\Models\Setting::get('facebook_url') }}" target="_blank" rel="noopener" class="footer-social" aria-label="Facebook">
                                <i class="bi bi-facebook fs-4" aria-hidden="true"></i>
                            </a>
                        @endif
                        @if(\App\Models\Setting::get('youtube_url'))
                            <a href="{{ \App\Models\Setting::get('youtube_url') }}" target="_blank" rel="noopener" class="footer-social" aria-label="YouTube">
                                <i class="bi bi-youtube fs-4" aria-hidden="true"></i>
                            </a>
                        @endif
                        @if(\App\Models\Setting::get('tiktok_url'))
                            <a href="{{ \App\Models\Setting::get('tiktok_url') }}" target="_blank" rel="noopener" class="footer-social" aria-label="TikTok">
                                <i class="bi bi-tiktok fs-4" aria-hidden="true"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
            <hr class="my-4">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0 small">&copy; {{ date('Y') }} {{ \App\Models\Setting::get('company_name', 'Your Studio Art Store') }}. {{ __('common.all_rights_reserved') }}.</p>
                </div>
                <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm px-3">
                        <i class="bi bi-box-arrow-in-right me-1"></i>{{ __('common.admin_login') }}
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts (local vendor = no tracking prevention blocked storage) -->
    <script src="/vendor/bootstrap/bootstrap.bundle.min.js"></script>
    <script src="/vendor/sweetalert2/sweetalert2.all.min.js"></script>
    <script src="/js/optimized.js?v=3"></script>
    <script src="/js/countdown.js?v=2"></script>

    <script>
        // Sembunyikan loader saat HTML + CSS siap (bukan menunggu semua gambar selesai di 'load'),
        // supaya konten tidak tertutup lama di koneksi lambat (lebih baik untuk LCP).
        // Intro ditahan minimal 900ms (kunjungan pertama) atau 550ms (versi singkat) agar stabilo sempat
        // tergambar penuh, lalu tirai terangkat dan .is-loaded memicu animasi masuk hero.
        (function () {
            var root = document.documentElement;
            var loaderEl = document.getElementById('siteLoader');
            // Dihitung dari awal navigasi (performance.now() mulai 0 saat halaman dibuka)
            var MIN = loaderEl && loaderEl.classList.contains('site-loader--quick') ? 550 : 900;
            function finish() {
                var loader = document.getElementById('siteLoader');
                if (!loader) { root.classList.add('is-loaded'); return; }
                // Hero mulai masuk bersamaan dengan tirai terangkat, jadi tidak ada jeda layar kosong
                root.classList.add('is-loaded');
                loader.classList.add('site-loader--hidden');
                window.setTimeout(function () { loader.remove(); }, 900);
            }
            function ready() {
                var elapsed = window.performance && performance.now ? performance.now() : MIN;
                window.setTimeout(finish, Math.max(0, MIN - elapsed));
            }
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', ready);
            } else {
                ready();
            }
        })();
    </script>

    <!-- Translation Helper -->
    <script>
        window.trans = {{ \Illuminate\Support\Js::from([
            'days' => __('common.days'),
            'hours' => __('common.hours'),
            'minutes' => __('common.minutes'),
            'seconds' => __('common.seconds'),
            'event_started' => __('common.event_started'),
        ]) }};
    </script>
    
    @stack('scripts')
    
    <!-- Config Order WA + URL API (tanpa query produk di page load = web sangat cepat) -->
    @php
        // Inovasi: pencarian instan, status buka/tutup, produk terakhir dilihat (lihat /js/innovations.js)
        $ysConfig = [
            'searchUrl' => route('search.index', ['locale' => app()->getLocale()]),
            'schedule' => \App\Helpers\StoreHours::parse(\App\Models\Setting::get('company_operating_hours')),
            'timeZone' => \App\Models\Setting::get('company_timezone') ?: 'Asia/Jakarta',
            'locale' => app()->getLocale(),
            't' => [
                'open_now' => __('common.store_open_now'),
                'open_until' => __('common.store_open_until'),
                'closed_now' => __('common.store_closed_now'),
                'opens_at' => __('common.store_opens_at'),
                'opens_day' => __('common.store_opens_day'),
                'days' => __('common.store_days'),
                'search_empty' => __('common.search_empty'),
                'search_error' => __('common.search_error'),
                'search_loading' => __('common.search_loading'),
                'search_count' => __('common.search_count'),
                'share_copied' => __('common.share_copied'),
                'share_failed' => __('common.share_failed'),
                'category' => __('common.category'),
                'products_count' => __('common.products_count'),
            ],
        ];
    @endphp
    <script>
        window.ysConfig = {{ \Illuminate\Support\Js::from($ysConfig) }};
        window.orderWaConfig = {
            number: @json(\App\Models\Setting::get('whatsapp_order_number', '')),
            company_name: @json(\App\Models\Setting::get('company_name', 'Toko')),
            template: @json(\App\Models\Setting::get('whatsapp_order_template') ?: \App\Models\Setting::WHATSAPP_ORDER_TEMPLATE_DEFAULT),
            productsUrl: @json(route('order.products')),
            storeUrl: @json(route('order.store')),
            wilayahUrl: @json(url('/wilayah')),
            wilayahMatchUrl: @json(route('wilayah.match')),
            locale: @json(app()->getLocale()),
            msg_duplicate_product: @json(__('common.product_already_in_cart')),
            msg_choose_variant: @json(__('common.variant_choose_in_cart')),
            // Titik awal peta "Pilih di peta" (dicari dari alamat toko; jika gagal → peta Indonesia)
            store_address: @json(\App\Models\Setting::get('company_address', ''))
        };
    </script>
    
    <!-- Order WA (keranjang + lazy load produk) -->
    <script src="/js/site.js?v=10"></script>
    <script src="/js/motion.js?v=1"></script>
    <script src="/js/innovations.js?v=5"></script>
</body>
</html>
