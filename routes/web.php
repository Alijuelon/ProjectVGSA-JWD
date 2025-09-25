<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\KelolaContentController;
use App\Http\Controllers\WebsiteController;

Route::get('/', function () {
    return view('index');
});

// Rute untuk menyimpan data kontak
Route::post('/contact', [ContactController::class, 'store'])->name('f.contact.store');

Route::controller(WebsiteController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/frontend/products', 'products')->name('f.products');
    Route::get('/frontend/contact', 'contact')->name('f.contact');
    Route::get('/frontend/profile', 'profile')->name('f.profile');
    Route::get('/frontend/clients', 'clients')->name('f.clients');
    Route::get('/frontend/gallery', 'gallery')->name('f.gallery');
    Route::get('/frontend/articles', 'articles')->name('f.articles');
    Route::get('/frontend/events', 'events')->name('f.events');
    Route::get('/frontend/articles/{article}', 'showArticle')->name('f.articles.show');
    Route::get('/frontend/events/{event}', 'showEvent')->name('f.events.show');
    Route::get('/frontend/products/{product}', 'showProduct')->name('f.products.show');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    // CRUD Kelola Kontak Admin
    Route::get('/admin/contacts', [ContactController::class, 'adminIndex'])->name('admin.contacts.index');
    Route::get('/admin/contacts/{contact}', [ContactController::class, 'showResponse'])->name('admin.contacts.show');
    Route::put('/contacts/{contact}', [ContactController::class, 'updateResponse'])->name('admin.contacts.update');

    // Halaman Kelola Konten (menggunakan tampilan tab gabungan)
    Route::get('/kelola-konten', [KelolaContentController::class, 'index'])->name('admin.kelola-konten');

    // Rute CRUD untuk Artikel
    Route::post('/articles', [KelolaContentController::class, 'storeArticle'])->name('admin.storeArticle');
    Route::get('/articles/{article}', [KelolaContentController::class, 'showArticle'])->name('admin.showArticle');
    Route::put('/articles/{article}', [KelolaContentController::class, 'updateArticle'])->name('admin.updateArticle');
    Route::delete('/articles/{article}', [KelolaContentController::class, 'destroyArticle'])->name('admin.destroyArticle');

    // Rute CRUD untuk Produk
    Route::post('/products', [KelolaContentController::class, 'storeProduct'])->name('admin.storeProduct');
    Route::get('/products/{product}', [KelolaContentController::class, 'showProduct'])->name('admin.showProduct');
    Route::put('/products/{product}', [KelolaContentController::class, 'updateProduct'])->name('admin.updateProduct');
    Route::delete('/products/{product}', [KelolaContentController::class, 'destroyProduct'])->name('admin.destroyProduct');

    // Rute CRUD untuk Event
    Route::post('/events', [KelolaContentController::class, 'storeEvent'])->name('admin.storeEvent');
    Route::get('/events/{event}', [KelolaContentController::class, 'showEvent'])->name('admin.showEvent');
    Route::put('/events/{event}', [KelolaContentController::class, 'updateEvent'])->name('admin.updateEvent');
    Route::delete('/events/{event}', [KelolaContentController::class, 'destroyEvent'])->name('admin.destroyEvent');


    Route::get('/clients', [ClientController::class, 'index'])->name('admin.clients.index');
    Route::post('/clients', [ClientController::class, 'store'])->name('admin.clients.store');
    Route::put('/clients/{client}', [ClientController::class, 'update'])->name('admin.clients.update');
    Route::delete('/clients/{client}', [ClientController::class, 'destroy'])->name('admin.clients.destroy');
});

Route::middleware(['auth', 'role:client'])->group(function () {
    Route::get('/frontend/client-dashboard', [ClientController::class, 'dashboard'])->name('client.dashboard');
});
require __DIR__ . '/auth.php';
