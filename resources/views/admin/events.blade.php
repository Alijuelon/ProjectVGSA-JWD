<div class="d-flex justify-content-end mb-3">
    <button type="button" class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#eventFormModal">
        <i class="fas fa-plus-circle me-2"></i>Tambah Event Baru
    </button>
</div>

<h2 class="mb-3 text-dark">Daftar Event Mendatang</h2>

@if ($errors->any() && !isset($eventToEdit))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var modal = new bootstrap.Modal(document.getElementById('eventFormModal'));
        modal.show();
    });

</script>
@endif

@if ($errors->any() && isset($eventToEdit))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var modal = new bootstrap.Modal(document.getElementById('eventEditModal-{{ $eventToEdit->id }}'));
        modal.show();
    });

</script>
@endif


<div class="modal fade" id="eventFormModal" tabindex="-1" aria-labelledby="eventFormModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-primary" id="eventFormModalLabel">
                    Tambah Event Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.storeEvent') }}" method="POST">
                <div class="modal-body">
                    @csrf
                    <div class="mb-3">
                        <label for="name_add" class="form-label">Nama Event</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name_add" name="name" value="{{ old('name') }}" required placeholder="Cth: IoT & Industry Summit 2025">
                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="event_date_add" class="form-label">Tanggal</label>
                            <input type="date" class="form-control @error('event_date') is-invalid @enderror" id="event_date_add" name="event_date" value="{{ old('event_date') }}" required>
                            @error('event_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="location_add" class="form-label">Lokasi</label>
                            <input type="text" class="form-control @error('location') is-invalid @enderror" id="location_add" name="location" value="{{ old('location') }}" required placeholder="Cth: Jakarta Convention Center">
                            @error('location')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="description_add" class="form-label">Deskripsi Event</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description_add" name="description" rows="5" placeholder="Detail agenda dan pembicara...">{{ old('description') }}</textarea>
                        @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-custom"><i class="fas fa-plus-circle me-2"></i>Simpan Event</button>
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
                    <th>Nama Event</th>
                    <th>Tanggal</th>
                    <th>Lokasi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($events as $event)
                <tr>
                    <td>{{ $event->id }}</td>
                    <td>{{ $event->name }}</td>
                    <td>{{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}</td>
                    <td>{{ $event->location }}</td>
                    <td class="text-end">
                        <button type="button" class="btn btn-sm btn-outline-info me-1" data-bs-toggle="modal" data-bs-target="#eventEditModal-{{ $event->id }}" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>

                        <form action="{{ route('admin.destroyEvent', $event->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus event ini?');" title="Hapus"><i class="fas fa-trash-alt"></i></button>
                        </form>
                    </td>
                </tr>

                <div class="modal fade" id="eventEditModal-{{ $event->id }}" tabindex="-1" aria-labelledby="eventEditModalLabel-{{ $event->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title text-primary" id="eventEditModalLabel-{{ $event->id }}">
                                    Edit Event: {{ $event->name }}
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="{{ route('admin.updateEvent', $event->id) }}" method="POST">
                                <div class="modal-body">
                                    @csrf
                                    @method('PUT')

                                    <div class="mb-3">
                                        <label for="name_{{ $event->id }}" class="form-label">Nama Event</label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name_{{ $event->id }}" name="name" value="{{ (isset($eventToEdit) && $eventToEdit->id == $event->id) ? old('name', $event->name) : $event->name }}" required placeholder="Cth: IoT & Industry Summit 2025">
                                        @if(isset($eventToEdit) && $eventToEdit->id == $event->id)
                                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        @endif
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="event_date_{{ $event->id }}" class="form-label">Tanggal</label>
                                            <input type="date" class="form-control @error('event_date') is-invalid @enderror" id="event_date_{{ $event->id }}" name="event_date" value="{{ (isset($eventToEdit) && $eventToEdit->id == $event->id) ? old('event_date', $event->event_date) : $event->event_date }}" required>
                                            @if(isset($eventToEdit) && $eventToEdit->id == $event->id)
                                            @error('event_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                            @endif
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="location_{{ $event->id }}" class="form-label">Lokasi</label>
                                            <input type="text" class="form-control @error('location') is-invalid @enderror" id="location_{{ $event->id }}" name="location" value="{{ (isset($eventToEdit) && $eventToEdit->id == $event->id) ? old('location', $event->location) : $event->location }}" required placeholder="Cth: Jakarta Convention Center">
                                            @if(isset($eventToEdit) && $eventToEdit->id == $event->id)
                                            @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                            @endif
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="description_{{ $event->id }}" class="form-label">Deskripsi Event</label>
                                        <textarea class="form-control @error('description') is-invalid @enderror" id="description_{{ $event->id }}" name="description" rows="5" placeholder="Detail agenda dan pembicara...">{{ (isset($eventToEdit) && $eventToEdit->id == $event->id) ? old('description', $event->description) : $event->description }}</textarea>
                                        @if(isset($eventToEdit) && $eventToEdit->id == $event->id)
                                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        @endif
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary-custom"><i class="fas fa-save me-2"></i>Perbarui Event</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada event yang tersedia.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
