<div class="tab-pane fade show active" id="tab-produk" role="tabpanel" aria-labelledby="produk-tab">

    <div class="d-flex justify-content-end mb-3">
        <button type="button" class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#productFormModal">
            <i class="fas fa-plus-circle me-2"></i>Tambah Produk Baru
        </button>
    </div>

    <h2 class="mb-3 text-dark">Daftar Produk Tersedia</h2>
    @if ($errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if(!isset($productToEdit))
            // Mode Tambah Gagal
            var modal = new bootstrap.Modal(document.getElementById('productFormModal'));
            modal.show();
            @else
            // Mode Edit Gagal
            var modal = new bootstrap.Modal(document.getElementById('productEditModal-{{ $productToEdit->id }}'));
            modal.show();
            @endif
        });

    </script>
    @endif

    <div class="modal fade" id="productFormModal" tabindex="-1" aria-labelledby="productFormModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-primary" id="productFormModalLabel">
                        Tambah Produk Baru
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.storeProduct') }}" method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        @csrf
                        <div class="mb-3">
                            <label for="name_add" class="form-label">Nama Produk</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name_add" name="name" value="{{ old('name') }}" required placeholder="Cth: Xtend Smart Gateway">
                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="description_add" class="form-label">Deskripsi Produk</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description_add" name="description" rows="5" required placeholder="Jelaskan fitur dan manfaat produk...">{{ old('description') }}</textarea>
                            @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="image_add" class="form-label">Gambar Produk</label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" id="image_add" name="image" required>
                            @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Wajib diisi saat menambah produk baru.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary-custom"><i class="fas fa-plus-circle me-2"></i>Simpan Produk</button>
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
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Dibuat Pada</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>
                            @if($product->image_url)
                            <img src="{{ asset($product->image_url) }}" alt="{{ $product->name }}" class="img-thumbnail" style="width: 50px;">
                            @else
                            <i class="fas fa-image fa-2x text-muted"></i>
                            @endif
                        </td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->created_at->format('d M Y') }}</td>
                        <td class="text-end">

                            <button type="button" class="btn btn-sm btn-outline-info me-1" data-bs-toggle="modal" data-bs-target="#productEditModal-{{ $product->id }}" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>

                            <form action="{{ route('admin.destroyProduct', $product->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?');" title="Hapus"><i class="fas fa-trash-alt"></i></button>
                            </form>
                        </td>
                    </tr>

                    <div class="modal fade" id="productEditModal-{{ $product->id }}" tabindex="-1" aria-labelledby="productEditModalLabel-{{ $product->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title text-primary" id="productEditModalLabel-{{ $product->id }}">
                                        Edit Produk: {{ $product->name }}
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="{{ route('admin.updateProduct', $product->id) }}" method="POST" enctype="multipart/form-data">
                                    <div class="modal-body">
                                        @csrf
                                        @method('PUT')

                                        <div class="mb-3">
                                            <label for="name_{{ $product->id }}" class="form-label">Nama Produk</label>
                                            <input type="text" class="form-control @if(isset($productToEdit) && $productToEdit->id == $product->id) @error('name') is-invalid @enderror @endif" id="name_{{ $product->id }}" name="name" value="{{ (isset($productToEdit) && $productToEdit->id == $product->id) ? old('name', $product->name) : $product->name }}" required placeholder="Cth: Xtend Smart Gateway">
                                            @if(isset($productToEdit) && $productToEdit->id == $product->id)
                                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                            @endif
                                        </div>
                                        <div class="mb-3">
                                            <label for="description_{{ $product->id }}" class="form-label">Deskripsi Produk</label>
                                            <textarea class="form-control @if(isset($productToEdit) && $productToEdit->id == $product->id) @error('description') is-invalid @enderror @endif" id="description_{{ $product->id }}" name="description" rows="5" required placeholder="Jelaskan fitur dan manfaat produk...">{{ (isset($productToEdit) && $productToEdit->id == $product->id) ? old('description', $product->description) : $product->description }}</textarea>
                                            @if(isset($productToEdit) && $productToEdit->id == $product->id)
                                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                            @endif
                                        </div>
                                        <div class="mb-3">
                                            <label for="image_{{ $product->id }}" class="form-label">Gambar Produk (Biarkan kosong jika tidak ingin mengubah)</label>
                                            <input type="file" class="form-control @if(isset($productToEdit) && $productToEdit->id == $product->id) @error('image') is-invalid @enderror @endif" id="image_{{ $product->id }}" name="image">
                                            @if(isset($productToEdit) && $productToEdit->id == $product->id)
                                            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                            @endif

                                            @if($product->image_url)
                                            <small class="d-block mt-2">Gambar saat ini:</small>
                                            <img src="{{ asset($product->image_url) }}" alt="{{ $product->name }}" class="img-thumbnail mt-2" style="max-height: 150px;">
                                            @endif
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary-custom"><i class="fas fa-save me-2"></i>Perbarui Produk</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada produk yang tersedia.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
