@extends('layouts.guest')
@section('content')

<section class="section-padding" style="margin-top: 80px;">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h2 class="section-title">Artikel & Berita Teknologi</h2>
                <p class="lead text-muted mb-5">Temukan wawasan terbaru tentang IoT, Industri 4.0, dan Transformasi Digital.</p>
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-md-6 mb-3 mb-md-0">
                <div class="dropdown">
                    <button class="btn btn-outline-primary dropdown-toggle w-100" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-filter me-2"></i>Filter Kategori
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#" data-category="all">Semua Artikel</a></li>
                        <li><a class="dropdown-item" href="#" data-category="iot-technology">IoT Technology</a></li>
                        <li><a class="dropdown-item" href="#" data-category="industry-4">Industry 4.0</a></li>
                        <li><a class="dropdown-item" href="#" data-category="smart-city">Smart City</a></li>
                        <li><a class="dropdown-item" href="#" data-category="case-study">Case Study</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="input-group">
                    <input type="text" class="form-control" id="article-search" placeholder="Cari artikel...">
                    <button class="btn btn-outline-primary" type="button">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </div>
        <div class="row" id="article-list">
            @forelse ($articles as $article)
            <div class="col-lg-6 mb-4" data-category="{{ Str::slug($article->category) }}" data-title="{{ Str::slug($article->title) }}">
                <div class="article-card">
                    <img src="{{ asset($article->image_url) }}" alt="{{ $article->title }}" class="img-fluid" style="object-fit: cover; height: 250px;">
                    <div class="p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-primary">{{ $article->category }}</span>
                            <small class="text-muted">{{ $article->created_at->format('d M Y') }}</small>
                        </div>
                        <h5>{{ $article->title }}</h5>
                        <p class="text-muted">{{ Str::limit($article->content, 100) }}</p>
                        <a href="{{ route('f.articles.show', $article) }}" class="btn btn-outline-primary btn-sm">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <p>Tidak ada artikel yang tersedia saat ini.</p>
            </div>
            @endforelse
        </div>
        <div class="text-center mt-4">
            <nav>
                <ul class="pagination justify-content-center">
                    <li class="page-item disabled">
                        <a class="page-link" href="#" tabindex="-1">Previous</a>
                    </li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item"><a class="page-link" href="#">Next</a></li>
                </ul>
            </nav>
        </div>
    </div>
</section>
@endsection
