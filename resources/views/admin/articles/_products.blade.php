{{--
    Pilihan "Produk di artikel ini" (maks. 6). Props: $productOptions, $selected (array id produk terpilih)
    Produk terpilih tampil di akhir artikel publik dengan tombol pesan.
--}}
@php
    $selected = array_map('intval', (array) old('product_ids', $selected ?? []));
@endphp
<div class="card mb-3 article-products" data-article-products data-max="6">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Produk di artikel ini</h6>
        <span class="badge bg-warning" data-article-products-count aria-live="polite">{{ count($selected) }}/6</span>
    </div>
    <div class="card-body">
        <p class="small text-muted mb-2">Pilih produk yang dibahas artikel. Produk ini tampil di akhir artikel agar pembaca bisa langsung memesan.</p>
        <label for="articleProductFilter" class="visually-hidden">Cari produk</label>
        <input type="search" id="articleProductFilter" class="form-control form-control-sm mb-2" placeholder="Cari nama produk atau kategori" autocomplete="off" data-article-products-filter>
        @error('product_ids')
            <div class="text-danger small mb-2">{{ $message }}</div>
        @enderror
        <div class="article-products__list" role="group" aria-label="Daftar produk">
            @forelse($productOptions as $p)
                <div class="form-check" data-article-product data-search="{{ mb_strtolower($p->name . ' ' . ($p->category->name ?? '')) }}">
                    <input class="form-check-input" type="checkbox" name="product_ids[]" value="{{ $p->id }}" id="ap{{ $p->id }}"
                           {{ in_array($p->id, $selected, true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="ap{{ $p->id }}">
                        {{ $p->name }}
                        @if($p->category)<small class="text-muted">· {{ $p->category->name }}</small>@endif
                    </label>
                </div>
            @empty
                <p class="small text-muted mb-0">Belum ada produk aktif.</p>
            @endforelse
            <p class="small text-muted mb-0 d-none" data-article-products-empty>Tidak ada produk yang cocok.</p>
        </div>
    </div>
</div>

@once
<style>
    .article-products__list { max-height: 260px; overflow-y: auto; padding-right: .25rem; }
    .article-products__list .form-check { padding-top: .2rem; padding-bottom: .2rem; }
    .article-products__list .form-check-input:disabled + .form-check-label { color: #8a7f72; cursor: not-allowed; }
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-article-products]').forEach(function (box) {
        var max = parseInt(box.dataset.max, 10) || 6;
        var counter = box.querySelector('[data-article-products-count]');
        var filter = box.querySelector('[data-article-products-filter]');
        var empty = box.querySelector('[data-article-products-empty]');
        var rows = Array.prototype.slice.call(box.querySelectorAll('[data-article-product]'));
        var boxes = rows.map(function (r) { return r.querySelector('input'); });

        // Batas 6: setelah penuh, produk lain dinonaktifkan sampai ada yang dilepas
        function update() {
            var n = boxes.filter(function (b) { return b.checked; }).length;
            counter.textContent = n + '/' + max;
            boxes.forEach(function (b) { b.disabled = !b.checked && n >= max; });
        }
        boxes.forEach(function (b) { b.addEventListener('change', update); });
        update();

        filter.addEventListener('input', function () {
            var q = filter.value.trim().toLowerCase();
            var shown = 0;
            rows.forEach(function (r) {
                var ok = !q || r.dataset.search.indexOf(q) !== -1 || r.querySelector('input').checked;
                r.classList.toggle('d-none', !ok);
                if (ok) shown++;
            });
            empty.classList.toggle('d-none', shown > 0);
        });
    });
});
</script>
@endonce
