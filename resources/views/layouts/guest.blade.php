<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xtend Integrasi Indonesia - Solusi IoT Terdepan</title>
    @include('frontend.partials.link')
</head>

<body>
    @include('frontend.partials.navbar')
    <div class="content-container">
        @yield('content')
    </div>
    @include('frontend.partials.footer')
    @include('frontend.partials.script')
</body>

</html>
