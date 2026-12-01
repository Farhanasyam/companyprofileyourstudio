/**
 * Fitur tambahan situs publik:
 *  1. Badge jumlah barang di keranjang (dari localStorage 'ys_order_cart' milik site.js)
 *  2. Status toko "Buka sekarang / Tutup" dari jam operasional di Pengaturan
 *  3. Pencarian instan produk & kategori (tombol Cari, "/" atau Ctrl+K)
 *  4. "Terakhir Anda lihat": riwayat produk yang dibuka, hanya disimpan di perangkat pengunjung
 */
(function () {
    'use strict';

    var cfg = window.ysConfig || {};
    var t = cfg.t || {};

    function esc(str) {
        return String(str == null ? '' : str).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }
    function fmt(tpl, vars) {
        return String(tpl || '').replace(/:(\w+)/g, function (m, k) { return vars[k] != null ? vars[k] : m; });
    }
    function readJson(key, fallback) {
        try { var v = JSON.parse(localStorage.getItem(key) || 'null'); return v == null ? fallback : v; } catch (e) { return fallback; }
    }

    /* ---------------- 1. Badge keranjang ---------------- */
    var CART_KEY = 'ys_order_cart';

    function renderCartCount(items) {
        var list = Array.isArray(items) ? items : readJson(CART_KEY, []);
        var total = 0;
        list.forEach(function (it) { total += parseInt(it.qty, 10) || 0; });
        document.querySelectorAll('[data-cart-count]').forEach(function (badge) {
            badge.textContent = total > 99 ? '99+' : String(total);
            badge.hidden = total === 0;
            var btn = badge.closest('button');
            if (!btn) return;
            if (!btn.dataset.baseLabel) btn.dataset.baseLabel = btn.getAttribute('aria-label') || '';
            btn.setAttribute('aria-label', total ? btn.dataset.baseLabel + ' (' + total + ')' : btn.dataset.baseLabel);
        });
    }

    document.addEventListener('ys:cart-change', function (e) {
        renderCartCount(e.detail && e.detail.items);
        document.querySelectorAll('[data-cart-count]:not([hidden])').forEach(function (b) {
            b.classList.remove('is-bump');
            void b.offsetWidth; // ulangi animasi "bump" saat jumlah berubah
            b.classList.add('is-bump');
        });
    });
    window.addEventListener('storage', function (e) { if (e.key === CART_KEY) renderCartCount(); });

    /* ---------------- 2. Status toko ---------------- */
    function nowInStore() {
        var tz = cfg.timeZone || 'Asia/Jakarta';
        try {
            var parts = new Intl.DateTimeFormat('en-US', { timeZone: tz, weekday: 'short', hour: '2-digit', minute: '2-digit', hourCycle: 'h23' }).formatToParts(new Date());
            var map = {};
            parts.forEach(function (p) { map[p.type] = p.value; });
            var day = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'].indexOf(map.weekday);
            return { day: day, minutes: parseInt(map.hour, 10) * 60 + parseInt(map.minute, 10) };
        } catch (e) {
            var d = new Date();
            return { day: d.getDay(), minutes: d.getHours() * 60 + d.getMinutes() };
        }
    }
    function toMinutes(hhmm) { var p = hhmm.split(':'); return parseInt(p[0], 10) * 60 + parseInt(p[1], 10); }

    function storeStatus() {
        var schedule = cfg.schedule;
        if (!schedule) return null;
        var now = nowInStore();
        var today = schedule[now.day];
        if (today && now.minutes >= toMinutes(today.open) && now.minutes < toMinutes(today.close)) {
            return { open: true, text: t.open_now, detail: fmt(t.open_until, { time: today.close }) };
        }
        if (today && now.minutes < toMinutes(today.open)) {
            return { open: false, text: t.closed_now, detail: fmt(t.opens_at, { time: today.open }) };
        }
        for (var i = 1; i <= 7; i++) {
            var d = (now.day + i) % 7;
            if (schedule[d]) {
                var days = t.days || [];
                return { open: false, text: t.closed_now, detail: fmt(t.opens_day, { day: days[d] || '', time: schedule[d].open }) };
            }
        }
        return null;
    }

    function renderStoreStatus() {
        var st = storeStatus();
        document.querySelectorAll('[data-store-status]').forEach(function (el) {
            if (!st) { el.hidden = true; return; }
            el.hidden = false;
            el.classList.toggle('is-open', st.open);
            el.classList.toggle('is-closed', !st.open);
            el.innerHTML = '<span class="store-status__dot" aria-hidden="true"></span><strong>' + esc(st.text) + '</strong><span aria-hidden="true">&middot;</span><span>' + esc(st.detail) + '</span>';
        });
    }

    /* ---------------- 3. Pencarian instan ---------------- */
    var dialog = document.getElementById('siteSearch');
    var input = document.getElementById('siteSearchInput');
    var resultsEl = document.getElementById('siteSearchResults');
    var statusEl = document.getElementById('siteSearchStatus');
    var hintText = statusEl ? statusEl.textContent : '';
    var index = null, loading = null, results = [], active = -1;

    function normalize(s) {
        return String(s || '').toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '');
    }

    function loadIndex() {
        if (index) return Promise.resolve(index);
        if (loading) return loading;
        if (statusEl) statusEl.textContent = t.search_loading || '';
        loading = fetch(cfg.searchUrl, { headers: { 'Accept': 'application/json' } })
            .then(function (r) { if (!r.ok) throw new Error(r.status); return r.json(); })
            .then(function (data) {
                index = data.map(function (item) {
                    item._name = normalize(item.name);
                    item._hay = item._name + ' ' + normalize(item.meta);
                    return item;
                });
                return index;
            })
            .catch(function (err) { loading = null; throw err; });
        return loading;
    }

    function score(item, q, tokens) {
        for (var i = 0; i < tokens.length; i++) if (item._hay.indexOf(tokens[i]) === -1) return -1;
        var s = 0;
        if (item._name.indexOf(q) === 0) s += 100;
        else if ((' ' + item._name).indexOf(' ' + tokens[0]) !== -1) s += 50;
        if (item.type === 'category') s += 30;
        return s - item._name.length / 100;
    }

    function highlight(name, tokens) {
        var safe = esc(name);
        tokens.forEach(function (tok) {
            if (tok.length < 2) return;
            var re = new RegExp('(' + tok.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + ')', 'ig');
            safe = safe.replace(re, '<mark>$1</mark>');
        });
        return safe;
    }

    function setActive(i) {
        var items = resultsEl.querySelectorAll('[role="option"]');
        if (!items.length) { active = -1; input.removeAttribute('aria-activedescendant'); return; }
        active = (i + items.length) % items.length;
        items.forEach(function (el, n) { el.setAttribute('aria-selected', n === active ? 'true' : 'false'); });
        input.setAttribute('aria-activedescendant', items[active].id);
        items[active].scrollIntoView({ block: 'nearest' });
    }

    function render(q) {
        var query = normalize(q).trim();
        resultsEl.innerHTML = '';
        active = -1;
        if (query.length < 2) {
            input.setAttribute('aria-expanded', 'false');
            statusEl.textContent = hintText;
            return;
        }
        var tokens = query.split(/\s+/);
        results = index
            .map(function (item) { return { item: item, s: score(item, query, tokens) }; })
            .filter(function (r) { return r.s >= 0; })
            .sort(function (a, b) { return b.s - a.s; })
            .slice(0, 8)
            .map(function (r) { return r.item; });

        if (!results.length) {
            input.setAttribute('aria-expanded', 'false');
            statusEl.textContent = t.search_empty || '';
            return;
        }
        resultsEl.innerHTML = results.map(function (item, n) {
            var thumb = item.image
                ? '<img src="' + esc(item.image) + '" alt="" width="44" height="44" loading="lazy">'
                : '<i class="bi ' + (item.type === 'category' ? 'bi-grid' : 'bi-box-seam') + '" aria-hidden="true"></i>';
            var meta = item.type === 'category'
                ? esc(t.category) + ' &middot; ' + esc(item.meta) + ' ' + esc(t.products_count)
                : esc(item.meta);
            return '<li id="ss-opt-' + n + '" role="option" aria-selected="false">' +
                '<a href="' + esc(item.url) + '" tabindex="-1" class="site-search__item">' +
                '<span class="site-search__thumb">' + thumb + '</span>' +
                '<span class="site-search__text"><span class="site-search__name">' + highlight(item.name, tokens) + '</span>' +
                '<span class="site-search__meta">' + meta + '</span></span></a></li>';
        }).join('');
        input.setAttribute('aria-expanded', 'true');
        statusEl.textContent = fmt(t.search_count, { count: results.length });
        setActive(0);
    }

    function openSearch() {
        if (!dialog || dialog.open) return;
        if (typeof dialog.showModal === 'function') dialog.showModal(); else dialog.setAttribute('open', '');
        document.documentElement.classList.add('search-open');
        input.value = '';
        render('');
        input.focus();
        loadIndex().then(function () { if (statusEl.textContent === (t.search_loading || '')) statusEl.textContent = hintText; render(input.value); })
            .catch(function () { statusEl.textContent = t.search_error || ''; });
    }
    function closeSearch() {
        if (dialog && dialog.open) dialog.close();
    }

    if (dialog && input) {
        document.querySelectorAll('[data-search-open]').forEach(function (b) {
            b.addEventListener('click', openSearch);
        });
        dialog.querySelectorAll('[data-search-close]').forEach(function (b) { b.addEventListener('click', closeSearch); });
        dialog.addEventListener('close', function () { document.documentElement.classList.remove('search-open'); });
        // Klik di luar kotak (di latar gelap) menutup dialog
        dialog.addEventListener('click', function (e) { if (e.target === dialog) closeSearch(); });

        input.addEventListener('input', function () { if (index) render(input.value); });
        input.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowDown') { e.preventDefault(); setActive(active + 1); }
            else if (e.key === 'ArrowUp') { e.preventDefault(); setActive(active - 1); }
            else if (e.key === 'Enter' && active >= 0 && results[active]) {
                e.preventDefault();
                window.location.href = results[active].url;
            }
        });
        resultsEl.addEventListener('mousemove', function (e) {
            var li = e.target.closest('[role="option"]');
            if (!li) return;
            var n = Array.prototype.indexOf.call(resultsEl.children, li);
            if (n !== active) setActive(n);
        });

        document.addEventListener('keydown', function (e) {
            var tag = (e.target.tagName || '').toLowerCase();
            var typing = tag === 'input' || tag === 'textarea' || tag === 'select' || e.target.isContentEditable;
            if ((e.key === 'k' || e.key === 'K') && (e.ctrlKey || e.metaKey)) { e.preventDefault(); openSearch(); }
            else if (e.key === '/' && !typing && !document.querySelector('.modal.show')) { e.preventDefault(); openSearch(); }
        });
    }

    /* ---------------- 4. Terakhir Anda lihat ---------------- */
    var RECENT_KEY = 'ys_recent_products';
    var RECENT_MAX = 8;

    function recordViewed() {
        var el = document.querySelector('[data-viewed-product]');
        if (!el) return;
        var item = { name: el.dataset.name, url: el.dataset.url, image: el.dataset.image || '', category: el.dataset.category || '', icon: el.dataset.icon || 'bi-box-seam' };
        if (!item.url) return;
        var list = readJson(RECENT_KEY, []).filter(function (x) { return x && x.url !== item.url; });
        list.unshift(item);
        try { localStorage.setItem(RECENT_KEY, JSON.stringify(list.slice(0, RECENT_MAX))); } catch (e) {}
    }

    function renderRecent() {
        var section = document.getElementById('recentlyViewed');
        if (!section) return;
        var list = readJson(RECENT_KEY, []).filter(function (x) { return x && x.url && x.name; }).slice(0, 6);
        if (!list.length) { section.hidden = true; return; }
        section.querySelector('[data-recent-list]').innerHTML = list.map(function (it) {
            var thumb = it.image
                ? '<img src="' + esc(it.image) + '" alt="" width="64" height="64" loading="lazy">'
                : '<i class="bi ' + esc(it.icon) + '" aria-hidden="true"></i>';
            return '<li><a class="recent-item" href="' + esc(it.url) + '">' +
                '<span class="recent-item__thumb">' + thumb + '</span>' +
                '<span class="recent-item__text"><span class="recent-item__name">' + esc(it.name) + '</span>' +
                (it.category ? '<span class="recent-item__cat">' + esc(it.category) + '</span>' : '') +
                '</span></a></li>';
        }).join('');
        section.hidden = false;
        var clear = section.querySelector('[data-recent-clear]');
        if (clear && !clear.dataset.bound) {
            clear.dataset.bound = '1';
            clear.addEventListener('click', function () {
                try { localStorage.removeItem(RECENT_KEY); } catch (e) {}
                section.hidden = true;
            });
        }
    }

    /* ---------------- 5. Bagikan produk ---------------- */
    // Ponsel: menu bagikan bawaan (WhatsApp, Instagram, dll.). Desktop/tanpa dukungan: salin link.
    function bindShare() {
        document.querySelectorAll('[data-share]').forEach(function (btn) {
            var label = btn.querySelector('[data-share-label]');
            var original = label ? label.textContent : '';
            function flash(text, ok) {
                if (!label) return;
                var cls = ok ? 'is-done' : 'is-failed';
                label.textContent = text;
                btn.classList.add(cls);
                window.setTimeout(function () { label.textContent = original; btn.classList.remove(cls); }, ok ? 2200 : 4000);
            }
            function copy(url) {
                if (navigator.clipboard && window.isSecureContext) {
                    // Bila izin clipboard ditolak, coba cara cadangan sebelum menyerah
                    return navigator.clipboard.writeText(url).catch(function () { return copyFallback(url); });
                }
                return copyFallback(url);
            }
            // Cadangan untuk http atau browser tanpa Clipboard API
            function copyFallback(url) {
                return new Promise(function (resolve, reject) {
                    var ta = document.createElement('textarea');
                    ta.value = url;
                    ta.setAttribute('readonly', '');
                    ta.style.position = 'fixed';
                    ta.style.opacity = '0';
                    document.body.appendChild(ta);
                    ta.select();
                    var ok = false;
                    try { ok = document.execCommand('copy'); } catch (e) {}
                    document.body.removeChild(ta);
                    ok ? resolve() : reject();
                });
            }
            btn.addEventListener('click', function () {
                var data = { title: btn.dataset.shareTitle, text: btn.dataset.shareText, url: btn.dataset.shareUrl };
                var touch = window.matchMedia && window.matchMedia('(pointer: coarse)').matches;
                if (navigator.share && touch) {
                    navigator.share(data).catch(function () { /* dibatalkan pengguna */ });
                    return;
                }
                copy(data.url).then(function () { flash(t.share_copied, true); }, function () { flash(t.share_failed, false); });
            });
        });
    }

    function init() {
        bindShare();
        renderCartCount();
        renderStoreStatus();
        window.setInterval(renderStoreStatus, 60000); // status berganti tepat saat jam buka/tutup
        recordViewed();
        renderRecent();
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();
