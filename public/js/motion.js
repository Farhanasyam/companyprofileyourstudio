/**
 * Gerak situs publik (MOTION 2): elemen muncul saat masuk layar, stabilo judul
 * tergambar, dan parallax ringan pada kolase hero.
 *
 * Kelas .js-motion dipasang di <html> oleh skrip kecil di <head> hanya bila
 * pengguna tidak memilih "kurangi gerakan". Tanpa kelas itu semua konten tampil
 * normal, jadi gagal memuat skrip ini tidak menyembunyikan apa pun.
 */
(function () {
    'use strict';

    var root = document.documentElement;
    if (!root.classList.contains('js-motion')) return;
    window.studioMotion = true;

    // Kartu yang tersebar di banyak halaman ditandai otomatis, berurutan per baris.
    var AUTO = '.prod-card, .art-card, .cat-tile, .ev-card, .home-event, .gallery-item, .about-page .card';

    function tagAuto() {
        var groups = new Map();
        document.querySelectorAll(AUTO).forEach(function (el) {
            if (el.closest('.modal') || el.hasAttribute('data-reveal')) return;
            var cell = el.closest('[class*="col"]') || el;
            var parent = cell.parentElement;
            var i = groups.get(parent) || 0;
            groups.set(parent, i + 1);
            el.setAttribute('data-reveal', 'up');
            // Jeda bertingkat 80ms, dibatasi agar baris panjang tidak menunggu lama
            el.style.setProperty('--reveal-delay', Math.min(i, 5) * 80 + 'ms');
        });
    }

    function observe() {
        var targets = document.querySelectorAll('[data-reveal], .hl, .home-order__steps');
        if (!('IntersectionObserver' in window)) {
            targets.forEach(function (el) { el.classList.add('is-visible', 'is-drawn'); });
            return;
        }
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-visible', 'is-drawn');
                io.unobserve(entry.target);
            });
        }, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 });
        targets.forEach(function (el) { io.observe(el); });
    }

    // Parallax kolase hero: foto bergeser pelan berbeda kecepatan saat menggulir (hanya layar lebar)
    function parallax() {
        var items = document.querySelectorAll('[data-parallax]');
        if (!items.length || !window.matchMedia('(min-width: 992px)').matches) return;
        var ticking = false;
        function update() {
            var y = window.scrollY;
            items.forEach(function (el) {
                var speed = parseFloat(el.getAttribute('data-parallax')) || 0;
                el.style.translate = '0 ' + (y * speed).toFixed(1) + 'px';
            });
            ticking = false;
        }
        window.addEventListener('scroll', function () {
            if (!ticking) { window.requestAnimationFrame(update); ticking = true; }
        }, { passive: true });
    }

    function init() {
        tagAuto();
        observe();
        parallax();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
