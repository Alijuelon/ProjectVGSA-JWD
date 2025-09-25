@extends('layouts.guest')
@section('content')
<section class="section-padding" style="margin-top: 80px;">
    <div class="container">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <div class="card shadow-lg rounded-3">
                    <div class="row g-0">
                        <div class="col-md-5">
                            @if($product->image_url)
                            <img src="{{ asset($product->image_url) }}" alt="{{ $product->name }}" class="img-fluid rounded-start" style="height: 100%; object-fit: cover;">
                            @else
                            <div class="product-image rounded-start d-flex align-items-center justify-content-center text-white" style="height: 100%;">
                                <i class="fas fa-box-open fa-5x"></i>
                            </div>
                            @endif
                        </div>
                        <div class="col-md-7">
                            <div class="card-body p-4">
                                <!-- Judul Produk -->
                                <h1 class="card-title fw-bold text-primary">{{ $product->name }}</h1>

                                <p class="card-text text-muted">Diterbitkan: {{ \Carbon\Carbon::parse($product->created_at)->format('d F Y') }}</p>

                                <hr class="my-4">

                                <!-- Deskripsi Produk -->
                                <div class="product-description fs-5 text-muted">
                                    <p>{{ $product->description }}</p>
                                </div>

                                <hr class="my-4">

                                <!-- Tombol Kembali -->
                                <div class="text-center">
                                    <a href="{{ route('f.products') }}" class="btn btn-outline-primary">
                                        <i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar Produk
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
