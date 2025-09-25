<x-app-layout>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Pesan dari {{ $contact->full_name }}</h3>
                    </div>
                    <div class="card-body">
                        <p><strong>Subjek:</strong> {{ $contact->subject }}</p>
                        <p><strong>Email:</strong> {{ $contact->email }}</p>
                        <p><strong>Perusahaan:</strong> {{ $contact->company ?? '-' }}</p>
                        <p><strong>Nomor Telepon:</strong> {{ $contact->phone ?? '-' }}</p>
                        <hr>
                        <h5>Isi Pesan:</h5>
                        <p>{{ $contact->message }}</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Respons Admin</h3>
                    </div>
                    <div class="card-body">
                        @if ($contact->status === 'responded')
                        <div class="alert alert-success">
                            Pesan ini sudah direspon.
                        </div>
                        <p><strong>Status:</strong> <span class="badge bg-success">Responded</span></p>
                        <p><strong>Respons:</strong></p>
                        <div class="card p-3 bg-light">
                            <p>{{ $contact->response }}</p>
                        </div>
                        @else
                        <form action="{{ route('admin.contacts.update', $contact->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label for="response" class="form-label">Tulis Respons Anda</label>
                                <textarea class="form-control" id="response" name="response" rows="5" required></textarea>
                            </div>
                            <input type="hidden" name="status" value="responded">
                            <button type="submit" class="btn btn-primary-custom">Kirim Respons</button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
