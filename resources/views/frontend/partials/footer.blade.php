<footer class="footer" style="background-color: #222; color: #fff; padding: 30px 0;">
    <div class="container text-center">
        <!-- Branding -->
        <h5 class="mb-2">
            <i class="fas fa-microchip me-2 text-warning"></i>Xtend Integrasi Indonesia
        </h5>
        <p class="small text-muted mb-3">
            Solusi Internet of Things (IoT) untuk berbagai industri di Indonesia.
        </p>

        <!-- Social Icons -->
        <div class="mb-3">
            <a href="#" class="text-light me-3"><i class="fab fa-facebook-f"></i></a>
            <a href="#" class="text-light me-3"><i class="fab fa-twitter"></i></a>
            <a href="#" class="text-light me-3"><i class="fab fa-linkedin-in"></i></a>
            <a href="#" class="text-light me-3"><i class="fab fa-instagram"></i></a>
            <a href="#" class="text-light"><i class="fab fa-youtube"></i></a>
        </div>

        <!-- Quick Links -->
        <ul class="list-inline mb-3">
            <li class="list-inline-item"><a href="{{ route('home') }}" class="text-bold">Beranda</a></li>
            <li class="list-inline-item"><a href="{{ route('f.profile') }}" class="text-bold">Profil</a></li>
            <li class="list-inline-item"><a href="{{ route('f.products') }}" class="text-bold">Produk</a></li>
            <li class="list-inline-item"><a href="{{ route('f.contact') }}" class="text-bold">Kontak</a></li>
        </ul>

        <!-- Copyright -->
        <p class="small text-bold mb-0">
            &copy; {{ date('Y') }} Xtend Integrasi Indonesia. All rights reserved.
        </p>
    </div>
</footer>
