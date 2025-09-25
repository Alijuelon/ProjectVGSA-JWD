<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Article;
use App\Models\Product;
use App\Models\Event;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Ambil jumlah total data
        $articlesCount = Article::count();
        $productsCount = Product::count();
        $eventsCount = Event::count();
        $clientsCount = User::where('role', 'client')->count();

        // Ambil aktivitas terbaru dari setiap model, beri label tipe, dan gabungkan
        $latestArticles = Article::latest()->take(5)->get()->map(function ($item) {
            $item->type = 'article';
            return $item;
        });

        $latestProducts = Product::latest()->take(5)->get()->map(function ($item) {
            $item->type = 'product';
            return $item;
        });

        $latestEvents = Event::latest()->take(5)->get()->map(function ($item) {
            $item->type = 'event';
            return $item;
        });

        // Gabungkan semua koleksi dan urutkan berdasarkan tanggal terbaru
        $latestActivities = $latestArticles->merge($latestProducts)->merge($latestEvents)->sortByDesc('created_at')->take(10);

        return view('admin.dashboard', compact('articlesCount', 'productsCount', 'eventsCount', 'clientsCount', 'latestActivities'));
    }
}
