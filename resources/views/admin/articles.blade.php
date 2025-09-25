<div class="d-flex justify-content-end mb-3">
    <button type="button" class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#articleFormModal">
        <i class="fas fa-plus-circle me-2"></i>Tambah Artikel Baru
    </button>
</div>

<h2 class="mb-3 text-dark">Daftar Artikel Tersedia</h2>

@if ($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function() {
        @if(!isset($articleToEdit))
        // Mode Tambah Gagal
        var modal = new bootstrap.Modal(document.getElementById('articleFormModal'));
        modal.show();
        @else
        // Mode Edit Gagal
        var modal = new bootstrap.Modal(document.getElementById('articleEditModal-{{ $articleToEdit->id }}'));
        modal.show();
        @endif
    });

</script>
@endif

<div class="modal fade" id="articleFormModal" tabindex="-1" aria-labelledby="articleFormModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-primary" id="articleFormModalLabel">
                    Tambah Artikel Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.storeArticle') }}" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    @csrf
                    <div class="mb-3">
                        <label for="title_add" class="form-label">Judul Artikel</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title_add" name="title" value="{{ old('title') }}" required placeholder="Cth: Menguasai Integrasi IoT">
                        @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="category_add" class="form-label">Kategori</label>
                        <select class="form-select @error('category') is-invalid @enderror" id="category_add" name="category">
                            @foreach(['IoT Technology', 'Industry 4.0', 'Smart City', 'Case Study', 'Agritech'] as $category)
                            <option value="{{ $category }}" @selected(old('category')==$category)>{{ $category }}</option>
                            @endforeach
                        </select>
                        @error('category')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="content_add" class="form-label">Isi Artikel</label>
                        <textarea class="form-control @error('content') is-invalid @enderror" id="content_add" name="content" rows="10" required placeholder="Tuliskan konten artikel Anda di sini...">{{ old('content') }}</textarea>
                        @error('content')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="image_add" class="form-label">Gambar Utama</label>
                        <input class="form-control @error('image') is-invalid @enderror" type="file" id="image_add" name="image" required>
                        @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Hanya terima file gambar. Wajib diisi saat menambah artikel baru.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-custom"><i class="fas fa-plus-circle me-2"></i>Simpan Artikel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="card p-4">
    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger">
        <strong>Gagal!</strong> Terdapat kesalahan pada input Anda. Silakan cek formulir di modal.
    </div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Dibuat Pada</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($articles as $article)
                <tr>
                    <td>{{ $article->id }}</td>
                    <td>{{ $article->title }}</td>
                    <td>{{ $article->category }}</td>
                    <td>{{ $article->created_at->format('d M Y') }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.showArticle', $article->id) }}" class="btn btn-sm btn-outline-secondary me-1" target="_blank" title="Lihat"><i class="fas fa-eye"></i></a>

                        <button type="button" class="btn btn-sm btn-outline-info me-1" data-bs-toggle="modal" data-bs-target="#articleEditModal-{{ $article->id }}" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>

                        <form action="{{ route('admin.destroyArticle', $article->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus artikel ini?');" title="Hapus"><i class="fas fa-trash-alt"></i></button>
                        </form>
                    </td>
                </tr>

                <div class="modal fade" id="articleEditModal-{{ $article->id }}" tabindex="-1" aria-labelledby="articleEditModalLabel-{{ $article->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title text-primary" id="articleEditModalLabel-{{ $article->id }}">
                                    Edit Artikel: {{ $article->title }}
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="{{ route('admin.updateArticle', $article->id) }}" method="POST" enctype="multipart/form-data">
                                <div class="modal-body">
                                    @csrf
                                    @method('PUT')

                                    <div class="mb-3">
                                        <label for="title_{{ $article->id }}" class="form-label">Judul Artikel</label>
                                        <input type="text" class="form-control @if(isset($articleToEdit) && $articleToEdit->id == $article->id) @error('title') is-invalid @enderror @endif" id="title_{{ $article->id }}" name="title" value="{{ (isset($articleToEdit) && $articleToEdit->id == $article->id) ? old('title', $article->title) : $article->title }}" required placeholder="Cth: Menguasai Integrasi IoT">
                                        @if(isset($articleToEdit) && $articleToEdit->id == $article->id)
                                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        @endif
                                    </div>
                                    <div class="mb-3">
                                        <label for="category_{{ $article->id }}" class="form-label">Kategori</label>
                                        <select class="form-select @if(isset($articleToEdit) && $articleToEdit->id == $article->id) @error('category') is-invalid @enderror @endif" id="category_{{ $article->id }}" name="category">
                                            @foreach(['IoT Technology', 'Industry 4.0', 'Smart City', 'Case Study', 'Agritech'] as $category)
                                            <option value="{{ $category }}" @selected(((isset($articleToEdit) && $articleToEdit->id == $article->id) ? old('category') : $article->category) == $category)>{{ $category }}</option>
                                            @endforeach
                                        </select>
                                        @if(isset($articleToEdit) && $articleToEdit->id == $article->id)
                                        @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        @endif
                                    </div>
                                    <div class="mb-3">
                                        <label for="content_{{ $article->id }}" class="form-label">Isi Artikel</label>
                                        <textarea class="form-control @if(isset($articleToEdit) && $articleToEdit->id == $article->id) @error('content') is-invalid @enderror @endif" id="content_{{ $article->id }}" name="content" rows="10" required placeholder="Tuliskan konten artikel Anda di sini...">{{ (isset($articleToEdit) && $articleToEdit->id == $article->id) ? old('content', $article->content) : $article->content }}</textarea>
                                        @if(isset($articleToEdit) && $articleToEdit->id == $article->id)
                                        @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        @endif
                                    </div>
                                    <div class="mb-3">
                                        <label for="image_{{ $article->id }}" class="form-label">Gambar Utama (Biarkan kosong jika tidak ingin mengubah)</label>
                                        <input class="form-control @if(isset($articleToEdit) && $articleToEdit->id == $article->id) @error('image') is-invalid @enderror @endif" type="file" id="image_{{ $article->id }}" name="image">
                                        @if(isset($articleToEdit) && $articleToEdit->id == $article->id)
                                        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        @endif

                                        @if($article->image_url)
                                        <small class="form-text text-muted mt-2">Gambar saat ini:</small>
                                        <img src="{{ asset($article->image_url) }}" alt="{{ $article->title }}" class="img-thumbnail mt-2" style="max-height: 150px;">
                                        @endif
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary-custom"><i class="fas fa-save me-2"></i>Perbarui Artikel</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada artikel yang tersedia.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $articles->links() }}
</div>
