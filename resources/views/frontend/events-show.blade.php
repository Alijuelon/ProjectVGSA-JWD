@extends('layouts.guest')

@section('content')
<section class="section-padding" style="margin-top: 80px;">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="event-detail-card card shadow-lg rounded-3 p-4">
                    <div class="card-body">
                        <div class="text-center">
                            <div class="bg-primary text-white rounded-pill d-inline-block px-4 py-2 mb-4">
                                <span class="fw-bold fs-4">{{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('d') }}</span>
                                <span class="d-block small">{{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('M Y') }}</span>
                            </div>
                            <h1 class="fw-bold text-primary mb-3">{{ $event->name }}</h1>
                            <p class="lead text-muted">{{ $event->location }}</p>
                            <hr class="my-4">
                        </div>

                        <div class="d-flex align-items-center justify-content-center mb-4">
                            <p class="text-muted me-4 mb-0"><i class="fas fa-clock me-2 text-warning"></i>Waktu: 09:00 - 17:00 WIB</p>
                            <p class="text-muted mb-0"><i class="fas fa-map-marker-alt me-2 text-danger"></i>Lokasi: {{ $event->location }}</p>
                        </div>

                        <div class="event-description">
                            <h4 class="fw-bold text-primary mb-3">Deskripsi Event</h4>
                            <p class="text-muted">{{ $event->description }}</p>
                        </div>

                        <div class="text-center mt-5">
                            <a href="#" class="btn btn-primary-custom btn-lg">Daftar Sekarang</a>
                        </div>

                        <div class="text-center mt-4">
                            <a href="{{ route('f.events') }}" class="text-primary text-decoration-none">
                                <i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar Event
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
