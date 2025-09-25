@extends('layouts.guest')

@section('content')

<section class="section-padding" style="margin-top: 80px;">
    <div class="container">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <div class="text-center mb-5">
                    <!-- Judul Artikel -->
                    <h1 class="fw-bold text-primary">{{ $article->title }}</h1>

                    <!-- Meta Info -->
                    <p class="text-muted mt-3">
                        <i class="fas fa-folder me-2"></i>Kategori: **{{ $article->category }}**
                        <span class="mx-3">|</span>
                        <i class="fas fa-calendar-alt me-2"></i>Diterbitkan pada: **{{ \Carbon\Carbon::parse($article->created_at)->format('d F Y') }}**
                    </p>
                </div>

                <!-- Gambar Utama Artikel -->
                <div class="mb-5">
                    <img src="{{ asset($article->image_url) }}" alt="{{ $article->title }}" class="img-fluid rounded shadow-lg" style="width: 100%; height: auto; max-height: 500px; object-fit: cover;">
                </div>

                <!-- Isi Artikel -->
                <div class="article-content fs-5 text-muted">
                    <p>{!! nl2br(e($article->content)) !!}</p>
                </div>

                <hr class="my-5">

                <!-- Tombol Kembali -->
                <div class="text-center">
                    <a href="{{ route('f.articles') }}" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar Artikel
                    </a>
                </div>
            </div>
        </div>
    </div>

</section>
@endsection
