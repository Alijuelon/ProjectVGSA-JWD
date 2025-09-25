@extends('layouts.guest')
@section('content')
<section class="section-padding" style="margin-top: 80px;">
    <div class="container client-dashboard-hero">
        <h1 class="welcome-title">Selamat Datang, {{ Auth::user()->name }}!</h1>
        <p class="lead mt-3 mb-0">
            Kami sangat senang Anda menjadi bagian dari keluarga besar kami.
        </p>
        <div class="partnership-status">
            <i class="fas fa-handshake me-2"></i> Kerja Sama Aktif dengan Xtend Integrasi Indonesia
        </div>
    </div>

    <div class="row justify-content-center mt-5">
        <div class="col-lg-6">
            <div class="card info-card p-4 text-center">
                <div class="card-body">
                    <div class="profile-image mb-4">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0a1930&color=fff" alt="Avatar Pengguna" class="rounded-circle shadow" width="120">
                    </div>
                    <h4 class="fw-bold text-primary">{{ Auth::user()->name }}</h4>
                    <p class="text-muted">{{ Auth::user()->email }}</p>
                    <p class="text-muted">Bergabung sejak: {{ Auth::user()->created_at->format('d F Y') }}</p>
                </div>
            </div>
        </div>
    </div>

    ---
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <h3 class="mb-4 text-center">Riwayat Pesan Anda 💬</h3>

                @if($contacts->isEmpty())
                <div class="alert alert-info text-center" role="alert">
                    Anda belum pernah mengirim pesan kontak.
                </div>
                @else
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Subjek</th>
                                <th scope="col">Status</th>
                                <th scope="col">Tanggal Kirim</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($contacts as $contact)
                            <tr>
                                <th scope="row">{{ $loop->iteration }}</th>
                                <td>{{ $contact->subject ?? 'Tidak Ada Subjek' }}</td>
                                <td>
                                    @if($contact->status === 'responded')
                                    <span class="badge bg-success">Sudah Dibalas</span>
                                    @else
                                    <span class="badge bg-warning text-dark">Menunggu Balasan</span>
                                    @endif
                                </td>
                                <td>{{ $contact->created_at->format('d M Y H:i') }}</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#contactModal-{{ $contact->id }}">
                                        Lihat Detail
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @foreach($contacts as $contact)
                <div class="modal fade" id="contactModal-{{ $contact->id }}" tabindex="-1" aria-labelledby="contactModalLabel-{{ $contact->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title" id="contactModalLabel-{{ $contact->id }}">Detail Pesan: {{ $contact->subject ?? 'Tidak Ada Subjek' }}</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">

                                <p><strong>Pesan Anda:</strong></p>
                                <div class="p-3 bg-light border rounded mb-4">
                                    <em>{{ $contact->message }}</em>
                                    <p class="text-end text-muted mt-2 mb-0" style="font-size: 0.85em;">Dikirim pada: {{ $contact->created_at->format('d F Y H:i') }}</p>
                                </div>

                                <p><strong>Status Balasan:</strong>
                                    @if($contact->status === 'responded')
                                    <span class="badge bg-success">Sudah Dibalas</span>
                                    @else
                                    <span class="badge bg-warning text-dark">Menunggu Balasan</span>
                                    @endif
                                </p>

                                <p class="mt-3"><strong>Balasan dari Xtend Integrasi Indonesia:</strong></p>
                                <div class="p-3 bg-light border rounded">
                                    @if($contact->response)
                                    <p>{{ $contact->response }}</p>
                                    @else
                                    <p class="text-muted">Belum ada balasan dari tim kami.</p>
                                    @endif
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
