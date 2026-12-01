{{--
    Kepala halaman dalam (katalog, kategori, artikel, galeri, tentang, kontak).
    Props: $title (wajib), $modifier (opsional kelas tambahan), $subtitle (opsional), $crumbs (opsional: [label => url|null]), $image (opsional URL gambar kecil)
    Judul memakai motif stabilo yang tergambar saat halaman dibuka (lihat .hl di studio.css).
--}}
@php
    $crumbs = $crumbs ?? [];
@endphp
<section class="page-hero {{ $modifier ?? '' }}">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="page-hero__crumbs">
                <li><a href="{{ route('home') }}">{{ __('common.home') }}</a></li>
                @foreach($crumbs as $label => $url)
                    @if($url)
                        <li><a href="{{ $url }}">{{ $label }}</a></li>
                    @else
                        <li aria-current="page">{{ $label }}</li>
                    @endif
                @endforeach
            </ol>
        </nav>
        <div class="page-hero__row">
            <div class="page-hero__text">
                <h1 class="page-hero__title" data-reveal="up"><span class="hl">{{ $title }}</span></h1>
                @if(!empty($subtitle))
                    <p class="page-hero__sub" data-reveal="up" style="--reveal-delay: 90ms">{{ $subtitle }}</p>
                @endif
            </div>
            @if(!empty($image))
                <img src="{{ $image }}" alt="" class="page-hero__img" width="120" height="120" data-reveal="pop">
            @endif
        </div>
    </div>
</section>
