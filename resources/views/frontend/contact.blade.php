@extends('layouts.guest')
@section('content')

<section class="section-padding" style="margin-top: 80px;">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h2 class="section-title">Hubungi Kami</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="feature-card">
                    <h4 class="text-primary mb-4 text-center">Kirim Pertanyaan Bisnis Anda</h4>

                    @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif

                    <form action="{{ route('f.contact.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="full_name" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="full_name" name="full_name" value="{{ old('full_name', Auth::user()->name ?? '') }}" required placeholder="Nama Anda">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email', Auth::user()->email ?? '') }}" required placeholder="Email aktif">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="company" class="form-label">Perusahaan</label>
                                <input type="text" class="form-control" id="company" name="company" value="{{ old('company') }}" placeholder="Nama Perusahaan">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Telepon</label>
                                <input type="tel" class="form-control" id="phone" name="phone" value="{{ old('phone') }}" placeholder="Nomor Telepon">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subjek</label>
                            <select class="form-select" id="subject" name="subject">
                                <option>Konsultasi Produk</option>
                                <option>Request Demo</option>
                                <option>Partnership</option>
                                <option>Support Teknis</option>
                                <option>Lainnya</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="message" class="form-label">Pesan</label>
                            <textarea class="form-control" id="message" name="message" rows="5" required placeholder="Jelaskan kebutuhan atau pertanyaan Anda...">{{ old('message') }}</textarea>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary-custom">
                                <i class="fas fa-paper-plane me-2"></i>Kirim Pesan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="row mt-5">
            <div class="col-12">
                <div class="feature-card p-4">
                    <h5 class="text-center mb-4 text-primary">Informasi Kontak Lainnya</h5>
                    <div class="row text-center">
                        <div class="col-md-4 mb-4">
                            <div class="feature-icon" style="width: 60px; height: 60px; margin: 0 auto 10px; background: var(--orange-accent);">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <h6>Alamat Kantor</h6>
                            <p class="text-muted">Jl. Teknologi Raya No. 123<br>Jakarta Selatan, Indonesia 12345</p>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="feature-icon" style="width: 60px; height: 60px; margin: 0 auto 10px; background: var(--orange-accent);">
                                <i class="fas fa-phone"></i>
                            </div>
                            <h6>Telepon & Fax</h6>
                            <p class="text-muted">Phone: **+62 21 1234 5678**<br>Fax: +62 21 1234 5679</p>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="feature-icon" style="width: 60px; height: 60px; margin: 0 auto 10px; background: var(--orange-accent);">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <h6>Email</h6>
                            <p class="text-muted">info@xtendintegrasi.co.id</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>
@endsection
