<x-app-layout>
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <!-- Tombol Kembali ke Halaman Kelola Artikel -->
            <a href="{{ route('admin.kelola-konten', ['tab' => 'artikel']) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Kelola Artikel
            </a>
            <!-- Tombol Aksi Edit dan Hapus -->
            <div class="d-flex">
                <a href="{{ route('admin.kelola-konten', ['tab' => 'artikel', 'edit_article_id' => $article->id]) }}" class="btn btn-info text-white me-2">
                    <i class="fas fa-edit me-2"></i>Edit
                </a>
                <form action="{{ route('admin.destroyArticle', $article->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus artikel ini?');">
                        <i class="fas fa-trash-alt me-2"></i>Hapus
                    </button>
                </form>
            </div>
        </div>

        <!-- Kartu Utama untuk Menampilkan Detail Artikel -->
        <div class="card p-lg-5 p-3 shadow-lg border-0 rounded-3">
            <!-- Judul dan Meta Artikel -->
            <div class="card-header bg-white border-0 px-0 pt-0 pb-3">
                <h1 class="card-title text-primary fw-bold mb-1">{{ $article->title }}</h1>
                <p class="card-subtitle text-muted">
                    <small>Kategori: **{{ $article->category }}** | Diterbitkan: {{ $article->created_at->format('d M Y') }}</small>
                </p>
            </div>

            <!-- Gambar Artikel -->
            @if($article->image_url)
            <div class="text-center mb-4">
                <img src="{{ asset($article->image_url) }}" class="img-fluid rounded-3 shadow-sm" alt="{{ $article->title }}" style="max-height: 400px; object-fit: cover; width: 100%;">
            </div>
            @endif

            <!-- Isi Konten Artikel -->
            <div class="card-text fs-5" style="line-height: 1.8;">
                {!! nl2br(e($article->content)) !!}
            </div>
        </div>
    </div>

</x-app-layout>
