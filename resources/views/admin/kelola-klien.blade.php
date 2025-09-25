<x-app-layout>
    <div class="container-fluid">
        <h1 class="mb-4 text-dark">Kelola Klien 🤝</h1>
        <p class="lead text-muted">Daftar klien yang bekerja sama dengan perusahaan Anda.</p>
        <hr>

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            Terdapat kesalahan validasi. Silakan periksa formulir klien di modal.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('admin.clients.index', ['action' => 'create']) }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i> Tambah Klien Baru
            </a>
        </div>

        <h2 class="mb-3 text-dark">Daftar Klien</h2>
        <div class="card p-4 shadow-sm">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Logo</th>
                            <th>Nama Klien</th>
                            <th>Email</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($clients as $client)
                        <tr>
                            <td>
                                @if($client->profile_photo_path)
                                <img src="{{ asset('storage/' . $client->profile_photo_path) }}" alt="{{ $client->name }}" class="img-thumbnail rounded-circle" style="width: 50px; height: 50px; object-fit: cover;">
                                @else
                                <i class="fas fa-building me-2 text-muted fs-4"></i>
                                @endif
                            </td>
                            <td>{{ $client->name }}</td>
                            <td>{{ $client->email }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.clients.index', ['edit_client_id' => $client->id]) }}" class="btn btn-sm btn-outline-info me-2"><i class="fas fa-edit"></i> Edit</a>

                                <form action="{{ route('admin.clients.destroy', $client->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus klien {{ $client->name }}?');"><i class="fas fa-trash-alt"></i> Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center">Tidak ada klien yang terdaftar.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $clients->links() }}
            </div>
        </div>
    </div>

    @php
    // Tentukan mode: EDIT jika $clientToEdit ada, CREATE jika query string 'action'='create'
    $isEditMode = isset($clientToEdit);
    $isCreateMode = request('action') == 'create';

    // Tentukan apakah modal harus dibuka (tanpa JS)
    $shouldShowModal = $isEditMode || $isCreateMode || $errors->any();

    // Tentukan Klien yang akan diisi (jika mode edit atau validasi gagal)
    $client = $clientToEdit ?? new \stdClass(); // Gunakan objek dummy jika create mode
    @endphp

    <div class="modal fade {{ $shouldShowModal ? 'show' : '' }}" id="clientModal" tabindex="-1" aria-labelledby="clientModalLabel" aria-hidden="true" {{ $shouldShowModal ? 'style=display:block;' : '' }}>

        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="clientModalLabel">
                        {{ $isEditMode ? 'Edit Klien: ' . ($clientToEdit->name ?? '') : 'Tambah Klien Baru' }}
                    </h5>
                    <a href="{{ route('admin.clients.index') }}" class="btn-close btn-close-white" aria-label="Close"></a>
                </div>

                <form id="clientForm" action="{{ $isEditMode ? route('admin.clients.update', $client->id) : route('admin.clients.store') }}" method="POST" enctype="multipart/form-data">

                    <div class="modal-body">
                        @csrf
                        @if($isEditMode)
                        @method('PUT')
                        @endif

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Perusahaan Klien</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $client->name ?? '') }}" required placeholder="Cth: PT Solusi Digital Nusantara">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Klien</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $client->email ?? '') }}" required placeholder="Cth: admin@klien.com">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        @if(!$isEditMode || $errors->has('password'))
                        <hr>
                        <h6 class="text-muted">Atur Kata Sandi ({{ $isEditMode ? 'Kosongkan jika tidak ingin diubah' : 'Wajib diisi' }})</h6>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" {{ $isEditMode ? '' : 'required' }}>
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" {{ $isEditMode ? '' : 'required' }}>
                        </div>
                        @endif

                        <div class="mb-3">
                            <label for="logo" class="form-label">Logo Klien (opsional)</label>
                            <input class="form-control @error('logo') is-invalid @enderror" type="file" id="logo" name="logo">
                            @if($isEditMode && $client->profile_photo_path)
                            <small class="d-block mt-2">Logo saat ini:</small>
                            <img src="{{ asset('storage/' . $client->profile_photo_path) }}" alt="{{ $client->name }}" class="img-thumbnail mt-2" style="max-height: 80px;">
                            @endif
                            @error('logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="modal-footer">
                        <a href="{{ route('admin.clients.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-{{ $isEditMode ? 'save' : 'plus-circle' }} me-2"></i>
                            {{ $isEditMode ? 'Perbarui Klien' : 'Tambah Klien' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if ($shouldShowModal)
    <div class="modal-backdrop fade show"></div>
    @endif

</x-app-layout>
