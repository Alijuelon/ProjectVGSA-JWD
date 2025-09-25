<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Product;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class KelolaContentController extends Controller
{
    /**
     * Tampilkan halaman kelola konten dengan semua data.
     */
    public function index(Request $request): View
    {
        $articles = Article::latest()->paginate(5);
        $products = Product::latest()->paginate(5);
        $events = Event::latest()->paginate(5);

        $articleToEdit = $request->query('edit_article_id') ? Article::findOrFail($request->query('edit_article_id')) : null;
        $productToEdit = $request->query('edit_product_id') ? Product::findOrFail($request->query('edit_product_id')) : null;
        $eventToEdit = $request->query('edit_event_id') ? Event::findOrFail($request->query('edit_event_id')) : null;

        return view('admin.kelola-konten', compact('articles', 'products', 'events', 'articleToEdit', 'productToEdit', 'eventToEdit'));
    }

    /**
     * Store a new article.
     */
    public function storeArticle(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $imagePath = $request->file('image')->store('articles', 'public');
        $validated['image_url'] = Storage::url($imagePath);

        Article::create($validated);
        return redirect()->route('admin.kelola-konten', ['tab' => 'artikel'])->with('success', 'Artikel berhasil ditambahkan.');
    }

    /**
     * Show a single article detail page.
     */
    public function showArticle(Article $article): View
    {
        return view('admin.article-show', compact('article'));
    }

    /**
     * Update an existing article.
     */
    public function updateArticle(Request $request, Article $article): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($article->image_url && Storage::disk('public')->exists(str_replace('/storage/', '', $article->image_url))) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $article->image_url));
            }

            $imagePath = $request->file('image')->store('articles', 'public');
            $validated['image_url'] = Storage::url($imagePath);
        }

        $article->update($validated);
        return redirect()->route('admin.kelola-konten', ['tab' => 'artikel'])->with('success', 'Artikel berhasil diperbarui.');
    }

    /**
     * Delete an article.
     */
    public function destroyArticle(Article $article): RedirectResponse
    {
        if ($article->image_url && Storage::disk('public')->exists(str_replace('/storage/', '', $article->image_url))) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $article->image_url));
        }
        $article->delete();
        return redirect()->route('admin.kelola-konten', ['tab' => 'artikel'])->with('success', 'Artikel berhasil dihapus.');
    }

    /**
     * Store a new product.
     */
    public function storeProduct(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $imagePath = $request->file('image')->store('products', 'public');
        $validated['image_url'] = Storage::url($imagePath);

        Product::create($validated);
        return redirect()->route('admin.kelola-konten', ['tab' => 'produk'])->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Show a single product detail page.
     */
    public function showProduct(Product $product): View
    {
        return view('admin.product-show', compact('product'));
    }

    /**
     * Update an existing product.
     */
    public function updateProduct(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image_url && Storage::disk('public')->exists(str_replace('/storage/', '', $product->image_url))) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $product->image_url));
            }

            $imagePath = $request->file('image')->store('products', 'public');
            $validated['image_url'] = Storage::url($imagePath);
        }

        $product->update($validated);
        return redirect()->route('admin.kelola-konten', ['tab' => 'produk'])->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Delete a product.
     */
    public function destroyProduct(Product $product): RedirectResponse
    {
        if ($product->image_url && Storage::disk('public')->exists(str_replace('/storage/', '', $product->image_url))) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $product->image_url));
        }
        $product->delete();
        return redirect()->route('admin.kelola-konten', ['tab' => 'produk'])->with('success', 'Produk berhasil dihapus.');
    }

    /**
     * Store a new event.
     */
    public function storeEvent(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'event_date' => 'required|date',
            'location' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        Event::create($validated);
        return redirect()->route('admin.kelola-konten', ['tab' => 'event'])->with('success', 'Event berhasil ditambahkan.');
    }

    /**
     * Show a single event detail page.
     */
    public function showEvent(Event $event): View
    {
        return view('admin.events.show', compact('event'));
    }

    /**
     * Update an existing event.
     */
    public function updateEvent(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'event_date' => 'required|date',
            'location' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $event->update($validated);
        return redirect()->route('admin.kelola-konten', ['tab' => 'event'])->with('success', 'Event berhasil diperbarui.');
    }

    /**
     * Delete an event.
     */
    public function destroyEvent(Event $event): RedirectResponse
    {
        $event->delete();
        return redirect()->route('admin.kelola-konten', ['tab' => 'event'])->with('success', 'Event berhasil dihapus.');
    }
}
