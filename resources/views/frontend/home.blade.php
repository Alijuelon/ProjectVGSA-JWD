@extends('layouts.guest')

@section('content')

<section class="hero-section">
    <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="4000">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="{{ asset('bg/3.jpg') }}" class="d-block w-100 hero-bg-img" alt="Background 1">
                <div class="carousel-overlay"></div>
            </div>
            <div class="carousel-item">
                <img src="{{ asset('bg/2.jpg') }}" class="d-block w-100 hero-bg-img" alt="Background 2">
                <div class="carousel-overlay"></div>
            </div>
            <div class="carousel-item">
                <img src="{{ asset('bg/1.jpg') }}" class="d-block w-100 hero-bg-img" alt="Background 3">
                <div class="carousel-overlay"></div>
            </div>
        </div>

        <!-- Carousel indicators (optional) -->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>

        <div class="container hero-content-container">
            <div class="row align-items-center">
                <div class="col-lg-8 hero-content">
                    <h1 class="hero-title">Solusi IoT Terdepan untuk Masa Depan Digital</h1>
                    <p class="hero-subtitle">Xtend Integrasi Indonesia menyediakan solusi Internet of Things yang
                        inovatif untuk mengoptimalkan operasi bisnis Anda dengan teknologi cerdas dan terintegrasi.
                    </p>
                    <a href="{{ route('f.products') }}" class="btn btn-primary-custom btn-lg">
                        Jelajahi Produk <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
                <div class="col-lg-4 d-none d-lg-block text-center">
                    <i class="fas fa-robot fa-6x hero-icon"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-padding bg-white">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h2 class="section-title">Mengapa Memilih Kami?</h2>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="feature-card text-center">
                    <div class="feature-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h4>Inovasi Terdepan</h4>
                    <p>Kami selalu mengadopsi teknologi terbaru dan terdepan untuk memberikan solusi IoT yang revolusioner.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="feature-card text-center">
                    <div class="feature-icon">
                        <i class="fas fa-cogs"></i>
                    </div>
                    <h4>Integrasi Seamless</h4>
                    <p>Sistem kami dirancang agar mudah diimplementasikan, kompatibel, dan terintegrasi dengan infrastruktur Anda.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="feature-card text-center">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h4>Keamanan Data</h4>
                    <p>Kami memprioritaskan keamanan data klien dengan protokol enkripsi dan sistem pengawasan 24/7 yang handal.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="stats-section section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="stat-item">
                    <span class="stat-number">{{ $articlesCount }}+</span>
                    <p>Artikel</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-item">
                    <span class="stat-number">{{ $productsCount }}+</span>
                    <p>Produk</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-item">
                    <span class="stat-number">{{ $clientsCount }}+</span>
                    <p>Klien</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-item">
                    <span class="stat-number">{{ $eventsCount }}+</span>
                    <p>Event</p>
                </div>
            </div>
        </div>
    </div>
</section>



@endsection
