@extends('layouts.guest')
@section('content')
<section class="section-padding" style="margin-top: 80px;">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h2 class="section-title">Galeri Foto</h2>
                <p class="lead text-muted mb-5">Lihat proyek, kegiatan tim, dan acara yang telah kami ikuti.</p>
            </div>
        </div>

        <div class="row" id="gallery-list">
            @foreach ($galleryItems as $item)
            {{-- Tambahkan link atau div dengan data-bs-toggle dan data-bs-target --}}
            <div class="col-lg-4 col-md-6 mb-4 gallery-item-wrapper" data-category="{{ $item['category'] }}">
                <a href="#" data-bs-toggle="modal" data-bs-target="#imageModal" data-image="{{ $item['modal_url'] ?? $item['image_url'] }}" {{-- Gunakan modal_url jika tersedia, fallback ke image_url --}} data-title="{{ $item['title'] }}" class="d-block text-decoration-none">
                    <img src="{{ $item['image_url'] }}" alt="{{ $item['title'] }}" class="img-fluid rounded shadow-sm w-100" style="height: 250px; object-fit: cover;">
                    <div class="p-3 bg-light text-center border-top">
                        <small class="text-muted fw-bold">{{ $item['title'] }}</small>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img src="" id="modalImage" class="img-fluid rounded" alt="Gallery Image">
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterButtons = document.querySelectorAll('input[name="gallery-filter"]');
        const galleryItems = document.querySelectorAll('#gallery-list .gallery-item-wrapper');
        const imageModal = document.getElementById('imageModal');
        const modalImage = document.getElementById('modalImage');
        const modalTitle = document.getElementById('imageModalTitle');

        // Logic for filtering
        filterButtons.forEach(filter => {
            filter.addEventListener('change', function() {
                const filterValue = this.id;
                galleryItems.forEach(item => {
                    const category = item.getAttribute('data-category');
                    if (filterValue === 'all' || category === filterValue) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });

        // Logic for modal data injection
        // Event listener yang sudah benar, tapi pastikan elemen pemicu modal (anchor <a>) sudah benar
        if (imageModal) {
            imageModal.addEventListener('show.bs.modal', function(event) {
                // `event.relatedTarget` adalah elemen yang memicu modal, dalam hal ini tag `<a>`
                const button = event.relatedTarget;
                const imageUrl = button.getAttribute('data-image');
                const title = button.getAttribute('data-title');

                if (modalImage) modalImage.src = imageUrl;
                if (modalTitle) modalTitle.textContent = title;
            });
        }
    });

</script>
@endpush
@endsection
