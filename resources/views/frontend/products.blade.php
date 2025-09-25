@extends('layouts.guest')
@section('content')

<section class="section-padding" style="margin-top: 80px;">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h2 class="section-title">Produk & Layanan Kami</h2>
                <p class="lead text-muted mb-5">Solusi cerdas yang kami tawarkan untuk mengakselerasi bisnis Anda di era digital.</p>
            </div>
        </div>

        <div class="row g-4">
            @forelse ($products as $product)
            <div class="col-lg-4 col-md-6">
                <div class="product-card">
                    <div class="product-image">
                        <!-- Gambar dinamis dari database -->
                        @if($product->image_url)
                        <img src="{{ asset($product->image_url) }}" alt="{{ $product->name }}" class="img-fluid" style="object-fit: cover; height: 100%; width: 100%;">
                        @else
                        <!-- Ikon placeholder jika tidak ada gambar -->
                        <i class="fas fa-box-open"></i>
                        @endif
                    </div>
                    <div class="p-4">
                        <h5 class="mb-3">{{ $product->name }}</h5>
                        <p class="text-muted">{{ Str::limit($product->description, 100) }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('f.products.show', $product) }}" class="btn btn-outline-primary btn-sm">Detail</a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <p class="text-muted">Tidak ada produk yang tersedia saat ini.</p>
            </div>
            @endforelse
        </div>
    </div>

</section>
@endsection
