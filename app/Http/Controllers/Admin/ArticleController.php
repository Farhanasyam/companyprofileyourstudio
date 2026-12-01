<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Helpers\ImageHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articles = Article::with('user')->latest()->paginate(10);
        return view('admin.articles.index', compact('articles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.articles.create', ['productOptions' => $this->productOptions()]);
    }

    /** Daftar produk aktif untuk pilihan "Produk di artikel ini" */
    private function productOptions()
    {
        return \App\Models\Product::active()->with('category:id,name')->orderBy('name')->get(['id', 'name', 'category_id']);
    }

    /** Simpan pilihan produk (maks. 6) sesuai urutan dipilih */
    private function syncProducts(Article $article, Request $request): void
    {
        $ids = array_values(array_unique(array_map('intval', (array) $request->input('product_ids', []))));
        $sync = [];
        foreach (array_slice($ids, 0, 6) as $i => $id) {
            $sync[$id] = ['sort_order' => $i];
        }
        $article->products()->sync($sync);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Debug logging
        \Log::info('Article Store Request', [
            'user_id' => auth()->id(),
        ]);

        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'excerpt' => 'nullable|string',
                'content' => 'required|string',
                'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'status' => 'required|in:draft,published',
                'is_featured' => 'nullable|in:on,off,1,0,true,false',
                'meta_title' => 'nullable|string|max:255',
                'meta_description' => 'nullable|string',
                'tags' => 'nullable|string',
                'published_at' => 'nullable|date',
                'product_ids' => 'nullable|array|max:6',
                'product_ids.*' => 'integer|exists:products,id',
            ]);

        $data = $request->all();
        
        // Generate unique slug
        $baseSlug = Str::slug($request->title);
        $slug = $baseSlug;
        $counter = 1;
        while (Article::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }
                $data = $request->only(['title', 'excerpt', 'content', 'status', 'meta_title', 'meta_description', 'tags', 'published_at']);
        // Slug dipasang setelah $data dibentuk (sebelumnya tertimpa sehingga artikel baru tersimpan tanpa slug)
        $data['slug'] = $slug;
        $data['user_id'] = auth()->id();
        $data['is_featured'] = $request->has('is_featured');

        if ($request->has('tags')) {
            $data['tags'] = array_map('trim', explode(',', $request->tags));
        }

        if ($request->status === 'published') {
            $data['published_at'] = $request->filled('published_at')
                ? \Carbon\Carbon::parse($request->published_at)
                : now();
        }

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = ImageHelper::upload($request->file('featured_image'), ImageHelper::getFolder('article'));
        }

            $article = Article::create($data);
            $this->syncProducts($article, $request);

            if (($data['status'] ?? '') === 'published') {
                $this->clearArticleCaches();
            }

            \Log::info('Article Created Successfully', [
                'user_id' => auth()->id(),
            ]);

            return redirect()->route('admin.articles.index')
                ->with('success', 'Artikel berhasil ditambahkan!');
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Article Store Validation Error', [
                'errors' => $e->errors(),
            ]);
            throw $e; // Re-throw validation exception
        } catch (\Exception $e) {
            \Log::error('Article Store Error', [
                'error' => $e->getMessage(),
            ]);
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menambahkan artikel. Silakan periksa data lalu coba lagi.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Article $article)
    {
        return view('admin.articles.show', compact('article'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Article $article)
    {
        $article->load('products:id');
        $productOptions = $this->productOptions();

        return view('admin.articles.edit', compact('article', 'productOptions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Article $article)
    {
        // Debug logging
        \Log::info('Article Update Request', [
            'article_id' => $article->id,
            'user_id' => auth()->id(),
        ]);

        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'excerpt' => 'nullable|string',
                'content' => 'required|string',
                'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'status' => 'required|in:draft,published',
                'is_featured' => 'nullable|in:on,off,1,0,true,false',
                'meta_title' => 'nullable|string|max:255',
                'meta_description' => 'nullable|string',
                'tags' => 'nullable|string',
                'published_at' => 'nullable|date',
                'product_ids' => 'nullable|array|max:6',
                'product_ids.*' => 'integer|exists:products,id',
            ]);

                $data = $request->only(['title', 'excerpt', 'content', 'status', 'meta_title', 'meta_description', 'tags', 'published_at']);
        
        // Generate unique slug (only if title changed)
        if ($request->title !== $article->title) {
            $baseSlug = Str::slug($request->title);
            $slug = $baseSlug;
            $counter = 1;
            while (Article::where('slug', $slug)->where('id', '!=', $article->id)->exists()) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }
            $data['slug'] = $slug;
        }
        
        $data['is_featured'] = $request->has('is_featured');

        if ($request->has('tags')) {
            $data['tags'] = array_map('trim', explode(',', $request->tags));
        }

        if ($request->status === 'published' && !$article->published_at) {
            $data['published_at'] = $request->filled('published_at')
                ? \Carbon\Carbon::parse($request->published_at)
                : now();
        }

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = ImageHelper::upload($request->file('featured_image'), ImageHelper::getFolder('article'), $article->featured_image);
        }

            $article->update($data);
            $this->syncProducts($article, $request);

            if (($data['status'] ?? '') === 'published') {
                $this->clearArticleCaches();
            }

            \Log::info('Article Updated Successfully', [
                'article_id' => $article->id,
            ]);

            return redirect()->route('admin.articles.index')
                ->with('success', 'Artikel berhasil diperbarui!');
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Article Update Validation Error', [
                'article_id' => $article->id,
                'errors' => $e->errors(),
            ]);
            throw $e; // Re-throw validation exception
        } catch (\Exception $e) {
            \Log::error('Article Update Error', [
                'article_id' => $article->id,
                'error' => $e->getMessage(),
            ]);
            
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Terjadi kesalahan saat memperbarui artikel. Silakan periksa data lalu coba lagi.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Article $article)
    {
        // Delete image if exists
        if ($article->featured_image) {
            ImageHelper::delete($article->featured_image);
        }

        $article->delete();
        $this->clearArticleCaches();

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil dihapus!');
    }

    /** Bersihkan cache artikel agar halaman publik langsung menampilkan data terbaru */
    private function clearArticleCaches(): void
    {
        foreach ([3, 6, 9] as $limit) {
            Cache::forget("latest_articles_{$limit}");
            Cache::forget("featured_articles_{$limit}");
        }
    }
}
