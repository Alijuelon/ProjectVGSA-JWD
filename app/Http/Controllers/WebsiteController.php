<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use App\Models\Article;
use App\Models\Product;
use App\Models\Event;
use App\Models\User;

class WebsiteController extends Controller
{
    /**
     * Menampilkan halaman beranda.
     */
    public function home(): View
    {
        $articlesCount = Article::count();
        $productsCount = Product::count();
        $clientsCount = User::where('role', 'client')->count();
        $eventsCount = Event::count();

        return view('frontend.home', compact('articlesCount', 'productsCount', 'clientsCount', 'eventsCount'));
    }
    /**
     * Menampilkan halaman produk.
     */
    public function products(): View
    {
        $products = Product::all();
        return view('frontend.products', compact('products'));
    }
    public function showProduct(Product $product): View
    {
        return view('frontend.product-show', compact('product'));
    }

    /**
     * Menampilkan halaman kontak.
     */
    public function contact(): View
    {
        return view('frontend.contact');
    }

    /**
     * Menampilkan halaman profil perusahaan.
     */
    public function profile(): View
    {
        // Contoh Data yang Disediakan oleh Controller
        $visimisi = [
            'visi' => 'Menjadi perusahaan integrator teknologi terdepan di Indonesia, khususnya dalam solusi Internet of Things (IoT) yang inovatif dan terpercaya.',
            'misi' => [
                'Menyediakan solusi IoT yang end-to-end dan disesuaikan dengan kebutuhan spesifik klien.',
                'Membangun kemitraan strategis dengan penyedia teknologi global untuk menghadirkan produk berkualitas tinggi.',
                'Mengembangkan sumber daya manusia yang kompeten dan berdedikasi dalam bidang teknologi integrasi.',
                'Memberikan layanan purna jual dan dukungan teknis yang superior untuk kepuasan pelanggan.',
            ]
        ];

        $keunggulan = [
            'Tim Ahli Bersertifikasi di Bidang IoT dan Integrasi Sistem',
            'Pengalaman Luas dalam Implementasi Proyek Skala Besar',
            'Kemitraan Eksklusif dengan Vendor Teknologi Global Terkemuka',
            'Dukungan Teknis 24/7 dan Pelayanan Purna Jual yang Responsif',
            'Fokus pada Solusi yang Disesuaikan (Customized Solutions)',
        ];

        return view('frontend.profile', compact('visimisi', 'keunggulan'));
    }


    /**
     * Menampilkan halaman daftar klien.
     */
    public function clients(): View
    {
        $clients = User::where('role', 'client')->get();
        return view('frontend.clients', compact('clients'));
    }

    /**
     * Menampilkan halaman galeri foto.
     */
    public function gallery(): View
    {
        // Mendefinisikan item galeri statis dengan path ke folder public/images/gallery
        $galleryItems = [
            [
                'category' => 'projects',
                'title' => 'Otomatisasi',
                'image_url' => asset('gallery/1.jpg'),
            ],
            [
                'category' => 'projects',
                'title' => 'ATAC',
                'image_url' => asset('gallery/2.png'),
            ],
            [
                'category' => 'events-gallery',
                'title' => 'IoT Control',
                'image_url' => asset('gallery/3.png'),
            ],
            [
                'category' => 'projects',
                'title' => 'Marpokat',
                'image_url' => asset('gallery/4.png'),
            ],
            [
                'category' => 'projects',
                'title' => 'Demo Smart Agriculture',
                'image_url' => asset('gallery/5.png'),
            ],
            [
                'category' => 'office',
                'title' => 'Tim Technical Support',
                'image_url' => asset('gallery/6.png'),
            ],
            [
                'category' => 'events-gallery',
                'title' => 'Sesi Workshop Klien',
                'image_url' => asset('gallery/7.png'),
            ],
            [
                'category' => 'projects',
                'title' => 'Integrasi Sistem Transportasi',
                'image_url' => asset('gallery/8.png'),
            ],
            [
                'category' => 'projects',
                'title' => 'IOT',
                'image_url' => asset('gallery/9.jpg'),
            ],
        ];

        return view('frontend.gallery', compact('galleryItems'));
    }

    /**
     * Menampilkan halaman artikel.
     */
    public function articles(): View
    {
        $articles = Article::latest()->get();
        return view('frontend.articles', compact('articles'));
    }

    /**
     * Menampilkan halaman artikel detail.
     */
    public function showArticle(Article $article): View
    {
        return view('frontend.articles-show', compact('article'));
    }

    /**
     * Menampilkan halaman event.
     */
    public function events(): View
    {
        $events = Event::latest()->get();
        return view('frontend.event', compact('events'));
    }

    /**
     * Menampilkan halaman event detail.
     */
    public function showEvent(Event $event): View
    {
        return view('frontend.events-show', compact('event'));
    }
}
