<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * Indeks kecil untuk pencarian instan (tombol Cari / tombol "/" / Ctrl+K).
 * Seluruh produk & kategori aktif dikirim sekali (di-cache 10 menit), lalu disaring di browser
 * supaya hasil muncul seketika saat mengetik tanpa permintaan ke server per huruf.
 */
class SearchController extends Controller
{
    public function index(Request $request)
    {
        $locale = $request->get('locale', app()->getLocale());
        if (!in_array($locale, ['en', 'id'], true)) {
            $locale = 'id';
        }

        $data = Cache::remember('search_index_' . $locale, 600, function () use ($locale) {
            $en = $locale === 'en';

            $categories = Category::active()->ordered()->withCount(['products' => fn ($q) => $q->active()])->get()
                ->map(fn ($c) => [
                    'type' => 'category',
                    'name' => $en && $c->name_en ? $c->name_en : $c->name,
                    'meta' => $c->products_count,
                    'url' => route('products.category', $c),
                    'image' => $c->image ? $c->image_url : null,
                ]);

            $products = Product::active()->with('category')->orderBySortOrder()->get()
                ->map(fn ($p) => [
                    'type' => 'product',
                    'name' => $en && $p->name_en ? $p->name_en : $p->name,
                    'meta' => $p->category ? ($en && $p->category->name_en ? $p->category->name_en : $p->category->name) : '',
                    'url' => route('products.show', $p),
                    'image' => $p->display_image_url,
                ]);

            return $categories->concat($products)->values();
        });

        return response()->json($data)->header('Cache-Control', 'public, max-age=300');
    }
}
