@extends('admin.layout')

@section('title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h1 class="h2 mb-1">Dashboard</h1>
        <p class="text-muted mb-0 small">Selamat datang, <strong>{{ auth()->user()->name }}</strong>. Order dan pesan terbaru ada di bawah.</p>
    </div>
</div>

{{-- Ringkasan isi website. Tiap kartu membuka daftarnya; hanya pesan belum dibaca yang diberi aksen karena butuh tindakan. --}}
@php
    $summary = [
        ['label' => 'Order', 'value' => $stats['orders'], 'icon' => 'cart-check', 'route' => 'admin.orders.index'],
        ['label' => 'Pesan kontak', 'value' => $stats['contacts'], 'icon' => 'envelope', 'route' => 'admin.contacts.index', 'alert' => $stats['unread_contacts'] > 0],
        ['label' => 'Produk', 'value' => $stats['products'], 'icon' => 'box', 'route' => 'admin.products.index'],
        ['label' => 'Kategori', 'value' => $stats['categories'], 'icon' => 'tags', 'route' => 'admin.categories.index'],
        ['label' => 'Artikel', 'value' => $stats['articles'], 'icon' => 'newspaper', 'route' => 'admin.articles.index'],
        ['label' => 'Event', 'value' => $stats['events'], 'icon' => 'calendar-event', 'route' => 'admin.events.index'],
        ['label' => 'Galeri', 'value' => $stats['galleries'], 'icon' => 'images', 'route' => 'admin.galleries.index'],
    ];
@endphp
<div class="dash-summary mb-4">
    @foreach($summary as $item)
        <div>
            <a href="{{ route($item['route']) }}" class="stats-card {{ !empty($item['alert']) ? 'stats-card--alert' : '' }}">
                <span class="stats-card__label"><i class="bi bi-{{ $item['icon'] }}" aria-hidden="true"></i>{{ $item['label'] }}</span>
                <span class="stats-card__value">{{ $item['value'] }}</span>
                @if(!empty($item['alert']))
                    <span class="badge bg-danger">{{ $stats['unread_contacts'] }} belum dibaca</span>
                @endif
            </a>
        </div>
    @endforeach
</div>

<div class="row g-3">
    <!-- Order terbaru: hal pertama yang perlu ditindaklanjuti -->
    <div class="col-lg-7">
        <section class="card h-100" aria-labelledby="dashOrders">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h2 class="h5 mb-0" id="dashOrders">Order terbaru</h2>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-primary">Semua order</a>
            </div>
            <div class="card-body">
                @forelse($recent_orders as $order)
                    <a href="{{ route('admin.orders.show', $order) }}" class="d-flex justify-content-between align-items-start gap-3 py-2 border-bottom text-decoration-none text-reset dash-row">
                        <div class="min-w-0">
                            <strong>{{ $order->nama_pemesan }}</strong>
                            <small class="d-block text-muted text-truncate">
                                {{ collect($order->items ?? [])->map(fn ($i) => ($i['product_name'] ?? '-') . ' × ' . ($i['qty'] ?? 0))->implode(', ') }}
                            </small>
                        </div>
                        <div class="text-end flex-shrink-0">
                            <small class="d-block">{{ $order->metode_pengiriman === 'ambil' ? 'Ambil di toko' : 'Dikirim' }}</small>
                            <small class="text-muted">{{ $order->created_at->diffForHumans() }}</small>
                        </div>
                    </a>
                @empty
                    <p class="text-muted mb-0">Belum ada order. Order yang dikirim pengunjung lewat tombol Pesan di website akan muncul di sini.</p>
                @endforelse
            </div>
        </section>
    </div>

    <!-- Pesan kontak terbaru -->
    <div class="col-lg-5">
        <section class="card h-100" aria-labelledby="dashContacts">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h2 class="h5 mb-0" id="dashContacts">Pesan kontak terbaru</h2>
                <a href="{{ route('admin.contacts.index') }}" class="btn btn-sm btn-outline-primary">Semua pesan</a>
            </div>
            <div class="card-body">
                @forelse($recent_contacts as $contact)
                    <a href="{{ route('admin.contacts.show', $contact) }}" class="d-flex justify-content-between align-items-start gap-3 py-2 border-bottom text-decoration-none text-reset dash-row">
                        <div class="min-w-0">
                            <strong>{{ $contact->name }}</strong>
                            <small class="d-block text-muted text-truncate">{{ $contact->subject }}</small>
                        </div>
                        <div class="text-end flex-shrink-0">
                            <span class="badge {{ $contact->status_badge }}">{{ $contact->status_text }}</span>
                            <small class="d-block text-muted">{{ $contact->created_at->diffForHumans() }}</small>
                        </div>
                    </a>
                @empty
                    <p class="text-muted mb-0">Belum ada pesan. Pesan dari formulir di halaman Kontak akan muncul di sini.</p>
                @endforelse
            </div>
        </section>
    </div>

    <!-- Artikel terbaru -->
    <div class="col-lg-7">
        <section class="card h-100" aria-labelledby="dashArticles">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h2 class="h5 mb-0" id="dashArticles">Artikel terbaru</h2>
                <a href="{{ route('admin.articles.index') }}" class="btn btn-sm btn-outline-primary">Semua artikel</a>
            </div>
            <div class="card-body">
                @forelse($recent_articles as $article)
                    <a href="{{ route('admin.articles.edit', $article) }}" class="d-flex justify-content-between align-items-start gap-3 py-2 border-bottom text-decoration-none text-reset dash-row">
                        <div class="min-w-0">
                            <strong class="d-block text-truncate">{{ $article->title }}</strong>
                            <small class="text-muted">Oleh {{ $article->user->name ?? '-' }}</small>
                        </div>
                        <div class="text-end flex-shrink-0">
                            <span class="badge {{ $article->status === 'published' ? 'bg-success' : 'bg-warning' }}">
                                {{ $article->status === 'published' ? 'Terbit' : 'Draft' }}
                            </span>
                            <small class="d-block text-muted">{{ $article->created_at->diffForHumans() }}</small>
                        </div>
                    </a>
                @empty
                    <p class="text-muted mb-0">Belum ada artikel. <a href="{{ route('admin.articles.create') }}">Tulis artikel pertama</a>.</p>
                @endforelse
            </div>
        </section>
    </div>

    <!-- Tambah konten -->
    <div class="col-lg-5">
        <section class="card h-100" aria-labelledby="dashCreate">
            <div class="card-header">
                <h2 class="h5 mb-0" id="dashCreate">Tambah konten</h2>
            </div>
            <div class="card-body d-grid gap-2">
                <a href="{{ route('admin.products.create') }}" class="btn btn-primary text-start"><i class="bi bi-box me-2" aria-hidden="true"></i>Tambah produk</a>
                <a href="{{ route('admin.articles.create') }}" class="btn btn-outline-primary text-start"><i class="bi bi-newspaper me-2" aria-hidden="true"></i>Tulis artikel</a>
                <a href="{{ route('admin.events.create') }}" class="btn btn-outline-primary text-start"><i class="bi bi-calendar-event me-2" aria-hidden="true"></i>Buat event</a>
                <a href="{{ route('admin.galleries.create') }}" class="btn btn-outline-primary text-start"><i class="bi bi-images me-2" aria-hidden="true"></i>Unggah ke galeri</a>
            </div>
        </section>
    </div>
</div>

@endsection
