<x-app-layout>
    <div class="container-fluid">
        <h1 class="mb-4 text-dark fw-bold">Kelola Pesan 📥</h1>
        <p class="lead text-muted">Daftar pesan dari pengunjung yang perlu ditindaklanjuti.</p>
        <hr class="mb-5">

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif
        <h2 class="mb-3 text-dark">Kotak Masuk ({{ $contacts->count() }})</h2>
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead>
                            <tr>
                                <th style="width: 20%">Pengirim</th>
                                <th style="width: 20%">Subjek</th>
                                <th style="width: 30%">Pesan Singkat</th>
                                <th style="width: 10%">Status</th>
                                <th style="width: 10%">Dikirim Pada</th>
                                <th style="width: 10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($contacts as $contact)
                            <tr class="{{ $contact->status === 'pending' ? 'table-light fw-bold' : '' }}">
                                <td>
                                    <span class="d-block">{{ $contact->full_name }}</span>
                                    <small class="text-muted"><i class="fas fa-envelope me-1"></i> {{ $contact->email }}</small>
                                </td>
                                <td>{{ $contact->subject }}</td>
                                <td>
                                    <span title="{{ $contact->message }}">
                                        {{ Str::limit($contact->message, 65) }}
                                    </span>
                                </td>
                                <td>
                                    @if ($contact->status === 'pending')
                                    <span class="badge bg-warning text-dark"><i class="fas fa-hourglass-half me-1"></i> Pending</span>
                                    @elseif ($contact->status === 'responded')
                                    <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i> Responded</span>
                                    @endif
                                </td>
                                <td>{{ $contact->created_at->format('d M Y') }}<small class="d-block text-muted">{{ $contact->created_at->format('H:i') }}</small></td>
                                <td>
                                    <a href="{{ route('admin.contacts.show', $contact->id) }}" class="btn btn-sm btn-info text-white me-1" title="Lihat Detail Pesan"><i class="fas fa-eye"></i></a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <i class="fas fa-inbox me-2"></i> Kotak masuk kosong atau tidak ada pesan yang cocok dengan filter.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if(isset($contacts) && method_exists($contacts, 'links'))
            <div class="card-footer bg-white pt-3">
                {{ $contacts->links() }}
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
