@extends('layouts.guest')
@section('content')

<section class="section-padding" style="margin-top: 80px;">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h2 class="section-title">Klien Kami</h2>
                <p class="lead text-muted mb-5">Kami bangga telah dipercaya oleh perusahaan-perusahaan terkemuka di Indonesia.</p>
            </div>
        </div>
        <div class="row g-4 mb-5">
            @forelse ($clients as $client)
            <div class="col-lg-3 col-md-4 col-6">
                <div class="client-logo text-center">

                    {{-- NAMA PERUSAHAAN/KLIEN DITEMPATKAN DI SINI (Tepat di atas logo/inisial) --}}
                    <p class="mb-2 fw-semibold m-2 p-2 text-bold">{{ $client->name }}</p>

                    @if ($client->profile_photo_path)
                    {{-- Tampilkan FOTO jika ada --}}
                    <img src="{{ Storage::url($client->profile_photo_path) }}" alt="{{ $client->name }}" class="img-fluid rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">
                    @else
                    {{-- Tampilkan INISIAL jika foto tidak ada --}}
                    <div class="d-flex align-items-center justify-content-center bg-light text-primary fw-bold rounded-circle mx-auto" style="width: 80px; height: 80px; font-size: 1.5rem;">
                        {{ Str::upper(substr($client->name, 0, 2)) }}
                    </div>
                    @endif
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <p>Belum ada klien yang terdaftar.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
