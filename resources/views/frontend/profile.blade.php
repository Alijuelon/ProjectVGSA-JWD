@extends('layouts.guest')
@section('content')

<section class="section-padding" style="margin-top: 80px;">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="section-title text-primary display-4 fw-bold">Profil Perusahaan</h2>
                <p class="lead text-muted">Mengenal lebih dekat visi, misi, dan keunggulan yang memandu setiap langkah kami dalam dunia Internet of Things.</p>
            </div>
        </div>

        <div class="row mb-5 align-items-center">
            <div class="col-lg-6 order-lg-2">
                <div class="p-3 bg-light rounded-4 shadow-lg text-center position-relative overflow-hidden" style="border: 1px solid #e9ecef;">
                    <img src="{{ asset('images/1.jpg') }}" class="img-fluid rounded-3" alt="Penandatanganan Kerjasama Xtend Integrasi" style="object-fit: cover; max-height: 450px; width: 100%;">
                </div>
            </div>

            <div class="col-lg-6 order-lg-1 mt-4 mt-lg-0">
                <span class="text-uppercase fw-bold text-muted small">INTEGRASI TEKNOLOGI</span>
                <h3 class="text-primary mb-3 mt-1">Tentang Xtend Integrasi Indonesia</h3>
                <p class="lead">Xtend adalah perusahaan penyedia solusi di bidang teknologi informasi dan komunikasi. Xtend menghadirkan produk dan layanan berbasis teknologi informasi dan komunikasi dengan sistem otomatis, fisik-komputer, dan Internet of Things (IoT) untuk keandalan dan kenyamanan hidup dan bisnis Anda.</p>
            </div>
        </div>

        <div class="row g-4 pt-4">
            <div class="col-md-6 mb-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                    <div class="card-body">
                        <h4 class="text-primary mb-3">
                            <i class="fas fa-eye me-2"></i>Visi
                        </h4>
                        <p>{{ $visimisi['visi'] }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                    <div class="card-body">
                        <h4 class="text-primary mb-3">
                            <i class="fas fa-bullseye me-2"></i>Misi
                        </h4>
                        <ul class="list-unstyled">
                            @foreach ($visimisi['misi'] as $misi)
                            <li class="d-flex align-items-start mb-2">
                                <i class="fas fa-check-square text-success me-2 mt-1"></i>
                                <p class="mb-0">{{ $misi }}</p>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-5 pt-4">
            <div class="col-12">
                <h3 class="text-primary mb-4 text-center">Mengapa Memilih Kami?</h3>
                <p class="lead text-muted text-center mb-5">Kami menjamin solusi yang tidak hanya inovatif, tetapi juga didukung oleh keahlian dan komitmen layanan terbaik.</p>
                <div class="row justify-content-center">
                    @foreach ($keunggulan as $item)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="p-3 bg-white rounded-3 border-start border-5 border-primary h-100 d-flex align-items-center shadow-sm">
                            <i class="fas fa-check-circle text-primary me-3 fs-4"></i>
                            <span class="fw-medium">{{ $item }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

<style>
    .card {
        transition: transform 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1) !important;
    }

    ul.list-unstyled li p {
        color: #555;
    }

</style>
