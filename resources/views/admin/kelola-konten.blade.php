<x-app-layout>
    <div class="container-fluid">
        <h1 class="mb-4 text-dark">Kelola Konten 📝</h1>
        <p class="lead text-muted">Atur Artikel, Produk, dan Event perusahaan Anda.</p>
        <hr>

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <ul class="nav nav-tabs nav-tabs-primary mb-4" role="tablist">
            <li class="nav-item" role="presentation">
                <a class="nav-link @if(request()->query('tab') == 'artikel' || !request()->query('tab')) active @endif" id="artikel-tab" data-bs-toggle="tab" data-bs-target="#tab-artikel" type="button" role="tab" aria-controls="tab-artikel" aria-selected="true">Artikel</a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link @if(request()->query('tab') == 'produk') active @endif" id="produk-tab" data-bs-toggle="tab" data-bs-target="#tab-produk" type="button" role="tab" aria-controls="tab-produk" aria-selected="false">Produk</a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link @if(request()->query('tab') == 'event') active @endif" id="event-tab" data-bs-toggle="tab" data-bs-target="#tab-event" type="button" role="tab" aria-controls="tab-event" aria-selected="false">Event</a>
            </li>
        </ul>
        <div class="tab-content">
            <div class="tab-pane fade @if(request()->query('tab') == 'artikel' || !request()->query('tab')) show active @endif" id="tab-artikel" role="tabpanel" aria-labelledby="artikel-tab">
                @include('admin.articles', ['articles' => $articles, 'articleToEdit' => $articleToEdit])
            </div>
            <div class="tab-pane fade @if(request()->query('tab') == 'produk') show active @endif" id="tab-produk" role="tabpanel" aria-labelledby="produk-tab">
                @include('admin.product', ['products' => $products, 'productToEdit' => $productToEdit])
            </div>
            <div class="tab-pane fade @if(request()->query('tab') == 'event') show active @endif" id="tab-event" role="tabpanel" aria-labelledby="event-tab">
                @include('admin.events', ['events' => $events, 'eventToEdit' => $eventToEdit])
            </div>
        </div>
    </div>

</x-app-layout>
