<x-app-layout>
    <div class="container-fluid">
        <h1 class="mb-4 text-dark">Dashboard Analitik 📊</h1>
        <p class="lead text-muted">Ringkasan cepat dari aktivitas situs web Anda.</p>
        <hr>
        <div class="row g-4">
            {{-- Statistik Artikel --}}
            <div class="col-xl-3 col-md-6">
                <div class="card bg-primary text-white text-center p-3 stat-card-body">
                    <i class="fas fa-newspaper fs-1 mb-2"></i>
                    <h4 class="card-title">{{ $articlesCount }} Artikel</h4>
                    <p class="card-text">Total Artikel Terpublikasi</p>
                    <a href="{{ route('admin.kelola-konten', ['tab' => 'artikel']) }}" class="btn btn-sm btn-outline-light mt-2">Lihat Detail</a>
                </div>
            </div>
            {{-- Statistik Produk --}}
            <div class="col-xl-3 col-md-6">
                <div class="card bg-success text-white text-center p-3 stat-card-body">
                    <i class="fas fa-box-open fs-1 mb-2"></i>
                    <h4 class="card-title">{{ $productsCount }} Produk</h4>
                    <p class="card-text">Total Produk & Jasa</p>
                    <a href="{{ route('admin.kelola-konten', ['tab' => 'produk']) }}" class="btn btn-sm btn-outline-light mt-2">Kelola Produk</a>
                </div>
            </div>
            {{-- Statistik Klien --}}
            <div class="col-xl-3 col-md-6">
                <div class="card bg-warning text-white text-center p-3 stat-card-body">
                    <i class="fas fa-users fs-1 mb-2"></i>
                    <h4 class="card-title">{{ $clientsCount }} Klien</h4>
                    <p class="card-text">Total Klien Terdaftar</p>
                    <a href="{{ route('admin.clients.index') }}" class="btn btn-sm btn-outline-light mt-2">Lihat Klien</a>
                </div>
            </div>
            {{-- Statistik Event --}}
            <div class="col-xl-3 col-md-6">
                <div class="card bg-info text-white text-center p-3 stat-card-body">
                    <i class="fas fa-calendar-alt fs-1 mb-2"></i>
                    <h4 class="card-title">{{ $eventsCount }} Event</h4>
                    <p class="card-text">Acara Mendatang</p>
                    <a href="{{ route('admin.kelola-konten', ['tab' => 'event']) }}" class="btn btn-sm btn-outline-light mt-2">Kelola Event</a>
                </div>
            </div>
        </div>

        <hr class="mt-5">

        <div class="row g-4">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">Aktivitas Terkini</div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            @forelse ($latestActivities as $activity)
                            <li class="list-group-item d-flex align-items-center">
                                @if ($activity->type == 'article')
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <span>Artikel **"{{ $activity->title }}"** berhasil dipublikasikan.</span>
                                @elseif ($activity->type == 'product')
                                <i class="fas fa-box-open text-primary me-2"></i>
                                <span>Produk baru **"{{ $activity->name }}"** ditambahkan.</span>
                                @elseif ($activity->type == 'event')
                                <i class="fas fa-calendar-check text-info me-2"></i>
                                <span>Event baru **"{{ $activity->name }}"** telah dijadwalkan.</span>
                                @endif
                                <small class="text-muted ms-auto">{{ $activity->created_at->diffForHumans() }}</small>
                            </li>
                            @empty
                            <li class="list-group-item text-center text-muted">Belum ada aktivitas terbaru.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
