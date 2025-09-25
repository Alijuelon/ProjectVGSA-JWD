@extends('layouts.guest')
@section('content')
<section class="section-padding" style="margin-top: 80px;">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h2 class="section-title">Event & Acara Mendatang</h2>
                <p class="lead text-muted mb-5">Bergabunglah dengan seminar dan workshop kami untuk mendapatkan pengetahuan mendalam tentang teknologi IoT.</p>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-8 mx-auto">
                @forelse($events as $event)
                <div class="event-card">
                    <div class="d-flex align-items-start">
                        <div class="me-4 flex-shrink-0">
                            <div class="bg-primary text-white rounded p-3 text-center" style="min-width: 80px;">
                                <div class="fw-bold fs-3">{{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('d') }}</div>
                                <div class="small">{{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('M Y') }}</div>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="mb-2 fw-bold">{{ $event->name }}</h5>
                            <p class="text-muted mb-2">
                                <i class="fas fa-calendar-alt me-2 text-warning"></i>Tanggal: {{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('d F Y') }}
                                <i class="fas fa-map-marker-alt me-2 ms-3 text-danger"></i>Lokasi: {{ $event->location }}
                            </p>
                            <p class="mb-2">{{ Str::limit($event->description, 150) }}</p>
                            <a href="{{ route('f.events.show', $event) }}" class="btn btn-outline-primary btn-sm">Informasi Selengkapnya</a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center">
                    <p class="text-muted">Tidak ada event yang dijadwalkan saat ini.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</section>
@endsection
