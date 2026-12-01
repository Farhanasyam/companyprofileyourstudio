<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') | {{ \App\Models\Setting::get('company_name', 'Your Studio Art Store') }} Admin</title>
    {!! \App\Helpers\FaviconHelper::renderFaviconTags() !!}
    <link href="/vendor/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link href="/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link rel="preload" href="/fonts/fraunces-latin-wght.woff2" as="font" type="font/woff2" crossorigin>
    
    <!-- SweetAlert2 -->
    <script src="/vendor/sweetalert2/sweetalert2.all.min.js"></script>
    
    <!-- TinyMCE Configuration -->
    <x-head.tinymce-admin-config />
    <style>
        :root {
            --yellow: #fde781;
            --light-yellow: #fef5ce;
            --dark-brown: #553914;
            --orange: #ef9e46;
            --light-pink: #fec9d3;
            --light-brown: #d39f69;
            --white: #ffffff;
            --light-grey: #f8f8f8;
            --dark-grey: #313131;
        }
        
        /* Warna teks sekunder yang lolos kontras AA di atas putih/krem */
        :root { --accent-deep: #8e6337; --ink: #4c4030; }

        a, button, summary, select, label[for], [role="button"],
        .form-check-input, .form-check-label { cursor: pointer; }
        button:disabled, .btn.disabled, .btn:disabled { cursor: not-allowed; }
        :focus-visible {
            outline: 3px solid var(--accent-deep);
            outline-offset: 2px;
        }
        .sidebar :focus-visible { outline-color: var(--yellow); }

        /* Sidebar: cokelat tua solid agar teks putih selalu terbaca (gradien lama turun ke 2:1 di bagian atas) */
        .sidebar {
            overflow-y: auto;
            background: var(--dark-brown);
            scrollbar-width: thin;
            scrollbar-color: rgba(255,255,255,.35) transparent;
        }
        /* Sticky hanya di layar md ke atas; di ponsel posisi fixed milik offcanvas harus tetap berlaku */
        @media (min-width: 768px) {
            .sidebar {
                position: sticky;
                top: 0;
                height: 100vh;
                min-height: 100vh;
            }
        }
        /* Latar ditaruh di kolom: Bootstrap memaksa .offcanvas-md transparan di layar md ke atas */
        .admin-sidebar-col { background: var(--dark-brown); }
        .sidebar .nav-link {
            display: flex;
            align-items: center;
            min-height: 44px;
            color: rgba(255, 255, 255, 0.88);
            border-radius: 8px;
            margin: 2px 0;
            padding: .55rem .75rem;
            transition: background-color .15s ease, color .15s ease;
            font-weight: 500;
        }
        .sidebar .nav-link:hover {
            color: var(--white);
            background: rgba(255, 255, 255, 0.1);
        }
        .sidebar .nav-link:active { background: rgba(255, 255, 255, 0.18); }
        /* Halaman aktif: kuning brand + teks tebal, ditandai bentuk & bobot, bukan warna saja */
        .sidebar .nav-link.active {
            background: var(--yellow);
            color: var(--dark-brown) !important;
            font-weight: 700;
        }
        .sidebar .nav-link .badge { margin-left: auto; }
        .main-content {
            background: var(--light-grey);
            min-height: 100vh;
            padding: 1.75rem !important;
        }
        .main-content > .d-flex:first-child {
            align-items: flex-start !important;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(85, 57, 20, .1);
        }
        .main-content h1,
        .main-content h2 {
            color: var(--dark-brown);
            font-size: 1.45rem;
            font-weight: 700;
            letter-spacing: 0;
        }
        .main-content > .card,
        .main-content > .row > [class*="col"] > .card {
            overflow: hidden;
        }
        .main-content .table {
            margin-bottom: 0;
            --bs-table-hover-bg: rgba(253, 231, 129, .12);
        }
        .main-content .table thead th {
            background: #fffaf0;
            color: var(--dark-brown);
            border-bottom: 2px solid rgba(211, 159, 105, .35);
            font-size: .82rem;
            font-weight: 700;
            white-space: nowrap;
            padding: .85rem .75rem;
        }
        .main-content .table tbody td {
            color: #4c4030;
            padding: .8rem .75rem;
            vertical-align: middle;
        }
        .main-content .table tbody tr:last-child td { border-bottom: 0; }
        .main-content .table .btn-group { white-space: nowrap; }
        .main-content .table .btn-group .btn {
            min-width: 34px;
            min-height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .main-content .card-header {
            background: #fffdf8;
            border-bottom: 1px solid rgba(211, 159, 105, .22);
            padding: .9rem 1.1rem;
        }
        .main-content .card-header h5,
        .main-content .card-header h2 { color: var(--dark-brown); font-weight: 700; font-size: 1.05rem; }
        .main-content .pagination { margin: 1.25rem 0 0; }
        .main-content .pagination .page-link {
            color: var(--dark-brown);
            border-color: rgba(211, 159, 105, .3);
        }
        .main-content .pagination .active .page-link {
            background: var(--dark-brown);
            border-color: var(--dark-brown);
            color: var(--white);
        }
        .main-content .form-label { color: var(--dark-brown); font-weight: 600; }
        .main-content .form-control,
        .main-content .form-select {
            border-color: #dfd5c5;
            border-radius: 8px;
        }
        .main-content .form-control:focus,
        .main-content .form-select:focus {
            border-color: var(--light-brown);
            box-shadow: 0 0 0 .2rem rgba(211, 159, 105, .2);
        }
        .main-content > .row.mt-4 .card { border-color: rgba(211, 159, 105, .2); box-shadow: none; }
        .main-content > .row.mt-4 .card-header { background: #f7f1e7; }
        /* Kartu rata dengan garis tipis: bayangan dihapus agar halaman admin tidak "melayang" */
        .card {
            border: 1px solid rgba(211, 159, 105, .35);
            border-radius: 12px;
            box-shadow: none;
            background: var(--white);
        }
        /* Ringkasan dashboard: tiap kartu adalah tautan ke daftarnya */
        .stats-card {
            display: block;
            height: 100%;
            padding: .9rem 1rem;
            border: 1px solid rgba(211, 159, 105, .35);
            border-radius: 12px;
            background: var(--white);
            color: var(--ink);
            text-decoration: none;
            transition: border-color .15s ease, background-color .15s ease;
        }
        .stats-card:hover { border-color: var(--accent-deep); background: #fffaf0; color: var(--ink); }
        .stats-card:active { background: var(--light-yellow); }
        .stats-card__label { display: flex; align-items: center; gap: .4rem; font-size: .88rem; color: var(--accent-deep); font-weight: 600; }
        .stats-card__value { display: block; font-size: 1.6rem; font-weight: 700; color: var(--dark-brown); line-height: 1.2; margin-top: .25rem; }
        /* Satu-satunya kartu yang diberi aksen: pesan belum dibaca butuh tindakan */
        .stats-card--alert { border-color: var(--orange); background: #fff6e8; }
        .dash-summary { display: grid; grid-template-columns: repeat(auto-fit, minmax(118px, 1fr)); gap: .5rem; }
        .dash-row { border-radius: 6px; }
        .dash-row:hover { background: #fffaf0; }
        .dash-row:last-child { border-bottom: 0 !important; }
        .min-w-0 { min-width: 0; }
        .sidebar-logo {
            max-height: 80px !important;
            max-width: 160px !important;
        }
        .sidebar-brand-fallback {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            color: var(--white);
            font-size: 1.15rem;
            font-weight: 700;
            max-width: 100%;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .sidebar-brand-fallback__mark {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2rem;
            height: 2rem;
            border-radius: .6rem;
            background: var(--yellow);
            color: var(--dark-brown);
        }
        /* Tombol utama cokelat tua (teks putih 10:1); hover lebih gelap, aktif sedikit turun */
        .btn-primary {
            background: var(--dark-brown);
            border-color: var(--dark-brown);
            color: var(--white);
        }
        .btn-primary:hover,
        .btn-primary:focus-visible {
            background: #3d2910;
            border-color: #3d2910;
            color: var(--white);
        }
        .btn-primary:active { transform: translateY(1px); }
        .btn-outline-primary {
            border-color: var(--accent-deep);
            color: var(--accent-deep);
        }
        .btn-outline-primary:hover {
            background: var(--accent-deep);
            border-color: var(--accent-deep);
            color: var(--white);
        }
        .btn-outline-light {
            border-color: var(--white);
            color: var(--white);
        }
        .btn-outline-light:hover {
            background: var(--white);
            color: var(--dark-brown);
        }
        .alert-success {
            background: var(--light-yellow);
            border-color: var(--light-brown);
            color: var(--dark-brown);
        }
        .alert-danger {
            background: var(--light-pink);
            border-color: var(--orange);
            color: var(--dark-brown);
        }
        .btn-success {
            background: var(--dark-brown);
            border-color: var(--dark-brown);
            color: var(--white);
        }
        .btn-success:hover {
            background: #3d2910;
            border-color: #3d2910;
            color: var(--white);
        }
        .btn-info {
            background: var(--orange);
            border-color: var(--orange);
            color: var(--dark-brown);
        }
        .btn-info:hover {
            background: var(--dark-brown);
            border-color: var(--dark-brown);
            color: var(--white);
        }
        .btn-warning {
            background: var(--yellow);
            border-color: var(--yellow);
            color: var(--dark-brown);
        }
        .btn-warning:hover {
            background: var(--light-brown);
            border-color: var(--light-brown);
            color: var(--white);
        }
        .badge.bg-success {
            background: #e3f1e0 !important;
            color: #24572a !important;
        }
        .badge.bg-warning {
            background: var(--yellow) !important;
            color: var(--dark-brown) !important;
        }
        /* Label grup menu: huruf biasa, bukan kapital berjarak lebar; 0.72 putih = 5.7:1 di cokelat tua */
        .nav-section-header {
            margin: 1.1rem 0 .25rem;
            padding: 0 .75rem;
            font-size: .78rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.72);
        }
        .admin-page-header {
            background: var(--white);
            border-radius: 12px;
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
            border: 1px solid rgba(211, 159, 105, 0.3);
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .admin-breadcrumb {
            font-size: 0.875rem;
            color: var(--dark-brown);
        }
        .admin-breadcrumb a { color: var(--accent-deep); text-decoration: none; }
        .admin-breadcrumb a:hover { text-decoration: underline; }
        .admin-breadcrumb .separator { color: #6f6f6f; margin: 0 0.35rem; }

        .admin-feature-guide {
            border: 1px solid rgba(211, 159, 105, .35);
            border-radius: 12px;
            background: #fffdf8;
            overflow: hidden;
        }
        .admin-feature-guide__header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
            padding: 1rem 1.15rem;
        }
        .admin-feature-guide__icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 2.35rem;
            width: 2.35rem;
            height: 2.35rem;
            border-radius: .7rem;
            background: var(--light-yellow);
            color: var(--dark-brown);
            font-size: 1.2rem;
        }
        .admin-feature-guide h5 { color: var(--dark-brown); font-weight: 700; }
        .admin-feature-guide p { color: #6b5b47; font-size: .9rem; }
        .admin-feature-guide__body {
            padding: 0 1.15rem 1.15rem 4.1rem;
        }
        .admin-feature-guide__steps {
            padding-left: 1.25rem;
            color: #514638;
            font-size: .88rem;
        }
        .admin-feature-guide__steps li { padding: .2rem 0; }
        .admin-feature-guide__tip {
            height: 100%;
            padding: .75rem .9rem;
            border-radius: 8px;
            background: #fff5cf;
            color: #624c28;
            font-size: .84rem;
        }

        /* ── Image / Video Preview Global ── */
        .admin-file-preview { margin-top: 10px; }
        .admin-file-preview__grid { display: flex; flex-wrap: wrap; gap: 10px; }
        .admin-file-preview__item {
            position: relative;
            border: 1.5px solid #dee2e6;
            border-radius: 8px;
            overflow: hidden;
            background: #f8f9fa;
            width: 130px;
            flex-shrink: 0;
        }
        .admin-file-preview__img {
            display: block;
            width: 130px;
            height: 100px;
            object-fit: contain;
            background: #fff;
            padding: 4px;
        }
        .admin-file-preview__video {
            display: block;
            width: 130px;
            height: 100px;
            object-fit: cover;
        }
        .admin-file-preview__info {
            padding: 5px 7px;
            font-size: 0.72rem;
            color: #555;
            border-top: 1px solid #eee;
            background: #f8f9fa;
            word-break: break-all;
            line-height: 1.3;
        }
        .admin-file-preview__info strong { display: block; color: #333; font-size: 0.75rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .admin-file-preview__badge {
            position: absolute;
            top: 5px; left: 5px;
            background: rgba(0,0,0,0.55);
            color: #fff;
            font-size: 0.65rem;
            padding: 1px 5px;
            border-radius: 4px;
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition: none !important; animation: none !important; }
        }
        /* Di ponsel sidebar menjadi panel geser (offcanvas) yang dibuka lewat tombol menu di bilah atas */
        @media (max-width: 767.98px) {
            .sidebar.offcanvas-md {
                --bs-offcanvas-width: 280px;
                background: var(--dark-brown);
                height: 100vh;
                min-height: 0;
            }
            .sidebar .offcanvas-header .btn-close { filter: invert(1); min-width: 44px; min-height: 44px; }
            .main-content { padding: 1rem !important; }
            .main-content > .d-flex:first-child { gap: .75rem; }
            .main-content h1, .main-content h2 { font-size: 1.25rem; }
            .main-content .card-body { padding: .85rem; }
            .main-content .table { min-width: 720px; }
            .main-content .table-responsive { margin: 0 -.85rem; padding: 0 .85rem; }
            .admin-feature-guide__header { flex-direction: column; }
            .admin-feature-guide__toggle { align-self: flex-start; }
            .admin-feature-guide__body { padding: 0 1rem 1rem 1.15rem; }
        }

        /* =================================================================
           Admin v2. Dial: ENERGY 2 / RHYTHM 1 / MOTION 1 (hanya hover & transisi singkat).
           Judul memakai Fraunces seperti situs publik agar panel terasa satu brand;
           isi tetap font sistem karena admin banyak membaca tabel dan form.
           ================================================================= */
        @font-face {
            font-family: 'Fraunces';
            src: url('/fonts/fraunces-latin-wght.woff2') format('woff2');
            font-weight: 300 900;
            font-display: swap;
        }
        body { background: #f6f1e9; color: var(--ink); }
        .main-content { background: transparent; min-height: 0; padding: 1.75rem clamp(1rem, 2.5vw, 2.25rem) 3rem !important; }
        .main-content h1, .main-content h2, .sidebar-brand__text strong {
            font-family: 'Fraunces', Georgia, serif;
            letter-spacing: -0.01em;
        }
        .main-content h1, .main-content h2 { font-size: 1.75rem; font-weight: 800; }
        .main-content .card-header h2, .main-content .card-header h5 { font-family: inherit; font-size: 1.05rem; letter-spacing: 0; }

        /* Sidebar */
        .sidebar { padding: 1.1rem .9rem !important; }
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: .7rem;
            padding: .4rem .5rem 1.1rem;
            margin-bottom: .5rem;
            border-bottom: 1px solid rgba(255, 255, 255, .12);
            color: #fff;
            text-decoration: none;
        }
        .sidebar-brand:hover { color: #fff; }
        .sidebar-brand__logo {
            flex: 0 0 44px;
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: var(--light-yellow);
            color: var(--dark-brown);
            display: grid;
            place-items: center;
            font-weight: 800;
            overflow: hidden;
        }
        .sidebar-brand__logo img { width: 80%; height: 80%; object-fit: contain; }
        .sidebar-brand__text { display: flex; flex-direction: column; min-width: 0; line-height: 1.2; }
        .sidebar-brand__text strong { font-size: 1.05rem; line-height: 1.15; overflow-wrap: anywhere; }
        .sidebar-brand__text small { color: rgba(255, 255, 255, .72); font-size: .78rem; }
        .sidebar .nav-link .bi { width: 1.25rem; text-align: center; }
        .sidebar-user {
            display: flex;
            align-items: center;
            gap: .6rem;
            margin-top: 1.25rem;
            padding: .75rem .5rem 0;
            border-top: 1px solid rgba(255, 255, 255, .12);
            color: #fff;
        }
        .sidebar-user form { margin: 0; }
        .sidebar-user__avatar {
            flex: 0 0 36px;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--orange);
            color: var(--dark-brown);
            display: grid;
            place-items: center;
            font-weight: 800;
        }
        .sidebar-user__name { flex: 1; min-width: 0; font-weight: 600; font-size: .92rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .sidebar-user__logout {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, .3);
            background: transparent;
            color: #fff;
            font-size: 1.1rem;
            transition: background-color .15s ease;
        }
        .sidebar-user__logout:hover { background: rgba(255, 255, 255, .14); }

        /* Bilah atas */
        .admin-topbar {
            position: sticky;
            top: 0;
            z-index: 1020;
            display: flex;
            align-items: center;
            gap: .75rem;
            min-height: 60px;
            padding: .5rem clamp(1rem, 2.5vw, 2.25rem);
            background: #fffdf8;
            border-bottom: 1px solid rgba(142, 99, 55, .16);
        }
        .admin-topbar__crumbs { flex: 1; min-width: 0; }
        .admin-topbar__crumbs .breadcrumb { flex-wrap: nowrap; overflow: hidden; white-space: nowrap; }
        .admin-topbar__toggle {
            min-width: 44px;
            min-height: 44px;
            border: 1px solid rgba(142, 99, 55, .3);
            border-radius: 10px;
            background: #fff;
            color: var(--dark-brown);
            font-size: 1.35rem;
        }
        .admin-topbar__site {
            display: inline-flex;
            align-items: center;
            min-height: 44px;
            padding: 0 .9rem;
            border-radius: 10px;
            border: 1px solid rgba(142, 99, 55, .3);
            color: var(--dark-brown);
            font-weight: 600;
            font-size: .9rem;
            text-decoration: none;
            white-space: nowrap;
            transition: background-color .15s ease;
        }
        .admin-topbar__site:hover { background: var(--light-yellow); color: var(--dark-brown); }

        /* Panduan ringkas */
        .admin-guide {
            background: #fffdf8;
            border: 1px solid rgba(211, 159, 105, .35);
            border-radius: 12px;
        }
        .admin-guide__bar { display: flex; align-items: center; gap: .75rem; padding: .6rem .9rem; }
        .admin-guide__icon {
            flex: 0 0 34px; width: 34px; height: 34px; border-radius: 9px;
            display: grid; place-items: center; background: var(--light-yellow); color: var(--dark-brown);
        }
        .admin-guide__intro { flex: 1; font-size: .9rem; color: #5b4a37; }
        .admin-guide__toggle {
            display: inline-flex; align-items: center; gap: .35rem; min-height: 44px; padding: 0 .75rem;
            border: 0; border-radius: 8px; background: transparent; color: var(--accent-deep); font-weight: 700; font-size: .88rem; white-space: nowrap;
        }
        .admin-guide__toggle:hover { background: var(--light-yellow); }
        .admin-guide__toggle .bi { transition: transform .2s ease; }
        .admin-guide__toggle[aria-expanded="true"] .bi { transform: rotate(180deg); }
        .admin-guide__toggle-hide, .admin-guide__toggle[aria-expanded="true"] .admin-guide__toggle-show { display: none; }
        .admin-guide__toggle[aria-expanded="true"] .admin-guide__toggle-hide { display: inline; }
        .admin-guide__body { padding: 0 1rem 1rem 3.6rem; font-size: .9rem; color: #514638; }
        .admin-guide__steps { padding-left: 1.1rem; margin-bottom: .75rem; }
        .admin-guide__steps li { padding: .15rem 0; }
        .admin-guide__tip { padding: .6rem .8rem; border-radius: 8px; background: #fff5cf; color: #624c28; }

        /* Kepala halaman (judul + tombol aksi di tiap halaman) */
        .admin-guide + .d-flex {
            align-items: center !important;
            padding-bottom: 1.1rem;
            margin-bottom: 1.5rem !important;
            border-bottom: 1px solid rgba(85, 57, 20, .1);
        }

        /* Kartu, tabel, form */
        .card { border-radius: 14px; border-color: rgba(211, 159, 105, .3); }
        .main-content .card-header { background: #fffdf8; }
        .main-content .card-header:first-child { border-radius: 14px 14px 0 0; }
        .main-content .table thead th { background: #fbf6ee; color: #6b5135; font-size: .8rem; border-bottom-width: 1px; }
        .main-content .table tbody tr { transition: background-color .12s ease; }
        .main-content .table tbody td { border-color: rgba(85, 57, 20, .07); }
        .main-content .table img { border-radius: 8px; }
        .main-content .form-control, .main-content .form-select { min-height: 42px; border-radius: 10px; }
        .main-content textarea.form-control { min-height: 0; }
        .btn { border-radius: 10px; font-weight: 600; transition: background-color .15s ease, border-color .15s ease, color .15s ease; }
        .btn-sm { border-radius: 8px; }
        .stats-card__value { font-family: 'Fraunces', Georgia, serif; font-size: 1.9rem; }
        /* Tombol aksi tabel: lihat = cokelat, edit = cokelat tua, hapus = merah. Cyan & kuning bawaan tidak sesuai palet dan kuning di putih tidak terbaca */
        .btn-outline-info { color: var(--accent-deep); border-color: rgba(142, 99, 55, .45); }
        .btn-outline-info:hover, .btn-outline-info:active { background: var(--accent-deep); border-color: var(--accent-deep); color: #fff; }
        .btn-outline-warning { color: var(--dark-brown); border-color: rgba(85, 57, 20, .45); }
        .btn-outline-warning:hover, .btn-outline-warning:active { background: var(--dark-brown); border-color: var(--dark-brown); color: #fff; }
        .btn-outline-danger { color: #b02a37; border-color: rgba(176, 42, 55, .45); }

        @media (max-width: 767.98px) {
            .admin-guide__bar { flex-wrap: wrap; }
            .admin-guide__body { padding-left: 1rem; }
            .main-content h1, .main-content h2 { font-size: 1.4rem; }
        }
    </style>
</head>
<body>
    @php
        $adminCompanyName = \App\Models\Setting::get('company_name', 'Your Studio Art Store');
        $adminLogoUrl = \App\Helpers\BrandHelper::logoUrl();
    @endphp
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0 admin-sidebar-col">
                <aside class="sidebar offcanvas-md offcanvas-start p-3 d-md-flex flex-column" tabindex="-1" id="adminSidebar" aria-label="Menu admin">
                    <div class="offcanvas-header d-md-none p-0 mb-2 justify-content-end">
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar" aria-label="Tutup menu"></button>
                    </div>
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
                        <span class="sidebar-brand__logo">
                            @if($adminLogoUrl)
                                <img src="{{ $adminLogoUrl }}" alt="" width="40" height="40">
                            @else
                                {{ mb_substr($adminCompanyName, 0, 1) }}
                            @endif
                        </span>
                        <span class="sidebar-brand__text">
                            <strong>{{ $adminCompanyName }}</strong>
                            <small>Panel admin</small>
                        </span>
                    </a>

                    <nav class="nav flex-column" aria-label="Navigasi admin">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" 
                           href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-speedometer2 me-2" aria-hidden="true"></i>Dashboard
                        </a>
                        
                        <!-- Beranda Section -->
                        <div class="nav-section-header">Beranda</div>
                        <a class="nav-link {{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}" 
                           href="{{ route('admin.galleries.index') }}">
                            <i class="bi bi-images me-2" aria-hidden="true"></i>Galeri
                        </a>
                        <a class="nav-link {{ request()->routeIs('admin.about-us.*') ? 'active' : '' }}" 
                           href="{{ route('admin.about-us.index') }}">
                            <i class="bi bi-info-circle me-2" aria-hidden="true"></i>Tentang Kami
                        </a>
                        
                        <!-- Produk Section -->
                        <div class="nav-section-header">Produk</div>
                        <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" 
                           href="{{ route('admin.products.index') }}">
                            <i class="bi bi-box me-2" aria-hidden="true"></i>Produk
                        </a>
                        <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" 
                           href="{{ route('admin.categories.index') }}">
                            <i class="bi bi-tags me-2" aria-hidden="true"></i>Kategori
                        </a>
                        
                        <!-- Artikel Section -->
                        <div class="nav-section-header">Artikel</div>
                        <a class="nav-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}" 
                           href="{{ route('admin.articles.index') }}">
                            <i class="bi bi-newspaper me-2" aria-hidden="true"></i>Artikel
                        </a>
                        
                        <!-- Event Section -->
                        <div class="nav-section-header">Event</div>
                        <a class="nav-link {{ request()->routeIs('admin.events.*') ? 'active' : '' }}" 
                           href="{{ route('admin.events.index') }}">
                            <i class="bi bi-calendar-event me-2" aria-hidden="true"></i>Event
                        </a>
                        
                        <!-- Kontak (sesuai halaman Kontak: pesan + peta/lokasi) -->
                        <div class="nav-section-header">Kontak</div>
                        <a class="nav-link {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}" 
                           href="{{ route('admin.contacts.index') }}">
                            <i class="bi bi-envelope me-2" aria-hidden="true"></i>Pesan Kontak
                            @if(isset($stats['unread_contacts']) && $stats['unread_contacts'] > 0)
                                <span class="badge bg-danger ms-2">{{ $stats['unread_contacts'] }}</span>
                            @endif
                        </a>
                        <a class="nav-link {{ request()->routeIs('admin.settings.*') && request()->get('section') == 'contact' ? 'active' : '' }}" 
                           href="{{ route('admin.settings.index', ['section' => 'contact']) }}">
                            <i class="bi bi-geo-alt me-2" aria-hidden="true"></i>Kontak & Lokasi
                        </a>
                        
                        <!-- Pemesanan (sesuai fitur order di website) -->
                        <div class="nav-section-header">Pemesanan</div>
                        <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" 
                           href="{{ route('admin.orders.index') }}">
                            <i class="bi bi-cart-check me-2" aria-hidden="true"></i>Riwayat Order
                        </a>
                        <a class="nav-link {{ request()->routeIs('admin.settings.*') && request()->get('section') == 'order-wa' ? 'active' : '' }}" 
                           href="{{ route('admin.settings.index', ['section' => 'order-wa']) }}">
                            <i class="bi bi-whatsapp me-2" aria-hidden="true"></i>Order via WA
                        </a>
                        
                        <!-- Pengaturan (umum, SEO) -->
                        <div class="nav-section-header">Pengaturan</div>
                        <a class="nav-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}" 
                           href="{{ route('admin.profile.edit') }}">
                            <i class="bi bi-person-gear me-2" aria-hidden="true"></i>Profil Admin
                        </a>
                        <a class="nav-link {{ request()->routeIs('admin.settings.*') && !request()->get('section') ? 'active' : '' }}" 
                           href="{{ route('admin.settings.index') }}">
                            <i class="bi bi-gear me-2" aria-hidden="true"></i>Pengaturan Umum
                        </a>
                        <a class="nav-link {{ request()->routeIs('admin.settings.seo') ? 'active' : '' }}" 
                           href="{{ route('admin.settings.seo') }}">
                            <i class="bi bi-search me-2" aria-hidden="true"></i>SEO
                        </a>
                    </nav>

                    <div class="sidebar-user mt-auto">
                        <span class="sidebar-user__avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
                        <span class="sidebar-user__name">{{ auth()->user()->name ?? 'Admin' }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="sidebar-user__logout" aria-label="Keluar" title="Keluar">
                                <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                            </button>
                        </form>
                    </div>
                </aside>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 px-0">
                {{-- Bilah atas: tombol menu (ponsel), breadcrumb, dan tautan ke website publik --}}
                <header class="admin-topbar">
                    <button class="admin-topbar__toggle d-md-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-label="Buka menu admin">
                        <i class="bi bi-list" aria-hidden="true"></i>
                    </button>
                    <nav aria-label="breadcrumb" class="admin-topbar__crumbs">
                        <ol class="breadcrumb admin-breadcrumb mb-0">
                            @hasSection('breadcrumb')
                                @yield('breadcrumb')
                            @else
                                <li class="breadcrumb-item active" aria-current="page">@yield('title', 'Admin')</li>
                            @endif
                        </ol>
                    </nav>
                    <a href="{{ url('/') }}" target="_blank" rel="noopener" class="admin-topbar__site">
                        <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i><span class="d-none d-sm-inline ms-2">Lihat website</span>
                        <span class="visually-hidden d-sm-none">Lihat website</span>
                    </a>
                </header>
                <main class="main-content">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                        </div>
                    @endif

                    @include('admin.partials.feature-guide')

                    @yield('content')
                </main>
            </div>
        </div>
    </div>

    <script src="/vendor/bootstrap/bootstrap.bundle.min.js"></script>
    
    <script>
        // Panduan per halaman: ingat apakah admin terakhir membukanya (default tertutup)
        (function () {
            var panel = document.getElementById('adminFeatureGuide');
            if (!panel || typeof bootstrap === 'undefined') return;
            var key = 'adminGuideOpen';
            try {
                if (localStorage.getItem(key) === '1') {
                    bootstrap.Collapse.getOrCreateInstance(panel, { toggle: false }).show();
                }
                panel.addEventListener('shown.bs.collapse', function () { localStorage.setItem(key, '1'); });
                panel.addEventListener('hidden.bs.collapse', function () { localStorage.setItem(key, '0'); });
            } catch (e) { /* penyimpanan diblokir: tetap pakai default tertutup */ }
        })();
    </script>

    <!-- SweetAlert2 Configuration -->
    <script>
        // SweetAlert2 Configuration
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        // Success Toast
        function showSuccessToast(message) {
            Toast.fire({
                icon: 'success',
                title: message
            });
        }

        // Error Toast
        function showErrorToast(message) {
            Toast.fire({
                icon: 'error',
                title: message
            });
        }

        // Warning Toast
        function showWarningToast(message) {
            Toast.fire({
                icon: 'warning',
                title: message
            });
        }

        // Info Toast
        function showInfoToast(message) {
            Toast.fire({
                icon: 'info',
                title: message
            });
        }

        // Delete Confirmation
        function confirmDelete(url, title = 'Data', text = 'Apakah Anda yakin ingin menghapus data ini?') {
            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: text,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c5a45',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Create form and submit
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = url;
                    
                    // Add CSRF token
                    const csrfToken = document.createElement('input');
                    csrfToken.type = 'hidden';
                    csrfToken.name = '_token';
                    csrfToken.value = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                                    document.querySelector('input[name="_token"]')?.value;
                    form.appendChild(csrfToken);
                    
                    // Add method override for DELETE
                    const methodField = document.createElement('input');
                    methodField.type = 'hidden';
                    methodField.name = '_method';
                    methodField.value = 'DELETE';
                    form.appendChild(methodField);
                    
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }

        // Form Submit Confirmation
        function confirmSubmit(formId, title = 'Konfirmasi', text = 'Apakah Anda yakin ingin menyimpan data ini?') {
            const form = document.getElementById(formId);
            if (!form) return false;

            let _confirmed = false;

            form.addEventListener('submit', function(e) {
                if (_confirmed) return; // sudah dikonfirmasi, biarkan submit berjalan
                e.preventDefault();

                // Simpan konten TinyMCE ke textarea terlebih dahulu
                if (typeof tinymce !== 'undefined') {
                    tinymce.triggerSave();
                }

                // Validasi field TinyMCE yang data-required="true"
                let emptyRequired = false;
                form.querySelectorAll('textarea[data-required="true"]').forEach(function(ta) {
                    if (!ta.value.trim()) {
                        emptyRequired = true;
                    }
                });
                if (emptyRequired) {
                    showErrorToast('Kolom Konten wajib diisi sebelum menyimpan.');
                    return;
                }

                Swal.fire({
                    title: title,
                    text: text,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#553914',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Simpan!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        _confirmed = true;
                        form.submit();
                    }
                });
            });
        }

        // Form Validation with SweetAlert
        function validateForm(formId) {
            const form = document.getElementById(formId);
            if (!form) return false;

            const requiredFields = form.querySelectorAll('[required]');
            let hasErrors = false;
            let errorMessages = [];

            requiredFields.forEach(function(field) {
                if (!field.value.trim()) {
                    hasErrors = true;
                    const label = form.querySelector(`label[for="${field.id}"]`)?.textContent || field.name;
                    errorMessages.push(`${label} wajib diisi`);
                    
                    // Add visual feedback
                    field.classList.add('is-invalid');
                } else {
                    field.classList.remove('is-invalid');
                }
            });

            if (hasErrors) {
                Swal.fire({
                    title: 'Data Belum Lengkap',
                    html: '<ul style="text-align: left;">' + 
                          errorMessages.map(msg => `<li>${msg}</li>`).join('') + 
                          '</ul>',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
                return false;
            }

            return true;
        }

        // Show success message from session
        @if(session('success'))
            showSuccessToast('{{ session('success') }}');
        @endif

        // Show error message from session
        @if(session('error'))
            showErrorToast('{{ session('error') }}');
        @endif

        // Show validation errors
        @if($errors->any())
            showErrorToast('Terdapat kesalahan dalam form. Silakan periksa kembali.');
        @endif
    </script>

    <!-- ── Global File Preview untuk semua input[type=file] di admin ── -->
    <script>
    (function () {
        function formatSize(bytes) {
            if (bytes >= 1048576) return (bytes / 1048576).toFixed(1) + ' MB';
            if (bytes >= 1024) return Math.round(bytes / 1024) + ' KB';
            return bytes + ' B';
        }

        function escHtml(s) {
            return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
        }

        function getOrCreatePreviewWrap(input) {
            // Cari preview container yang sudah ada (sibling langsung)
            var next = input.parentElement.querySelector('.admin-file-preview');
            if (!next) {
                next = document.createElement('div');
                next.className = 'admin-file-preview';
                input.parentElement.appendChild(next);
            }
            return next;
        }

        function buildItemHtml(file, dataUrl) {
            var isVideo = file.type.startsWith('video/');
            var mediaTag = isVideo
                ? '<video class="admin-file-preview__video" src="' + escHtml(dataUrl) + '" controls muted></video>'
                : '<img class="admin-file-preview__img" src="' + escHtml(dataUrl) + '" alt="' + escHtml(file.name) + '">';
            var badge = isVideo ? '<span class="admin-file-preview__badge"><i class="bi bi-camera-video-fill"></i> Video</span>' : '';
            return '<div class="admin-file-preview__item">' +
                badge + mediaTag +
                '<div class="admin-file-preview__info">' +
                '<strong title="' + escHtml(file.name) + '">' + escHtml(file.name) + '</strong>' +
                formatSize(file.size) +
                '</div></div>';
        }

        function handleFileInput(input) {
            var files = input.files;
            var wrap = getOrCreatePreviewWrap(input);

            if (!files || files.length === 0) {
                wrap.innerHTML = '';
                return;
            }

            // Hanya tampilkan preview untuk gambar dan video
            var mediaFiles = Array.from(files).filter(function(f) {
                return f.type.startsWith('image/') || f.type.startsWith('video/');
            });

            if (mediaFiles.length === 0) { wrap.innerHTML = ''; return; }

            var grid = document.createElement('div');
            grid.className = 'admin-file-preview__grid';
            wrap.innerHTML = '';
            wrap.appendChild(grid);

            var loaded = 0;
            mediaFiles.forEach(function(file) {
                var reader = new FileReader();
                reader.onload = function(ev) {
                    grid.insertAdjacentHTML('beforeend', buildItemHtml(file, ev.target.result));
                };
                reader.readAsDataURL(file);
            });
        }

        // Event delegation: tangkap semua file input di halaman mana pun
        document.addEventListener('change', function(e) {
            var input = e.target;
            if (input.tagName !== 'INPUT' || input.type !== 'file') return;
            handleFileInput(input);
        });

        // Inisialisasi saat halaman dimuat untuk input yang sudah punya value (misal saat validasi gagal)
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('input[type="file"]').forEach(function(input) {
                if (input.files && input.files.length > 0) handleFileInput(input);
            });
        });
    })();
    </script>

    @yield('scripts')
</body>
</html>
