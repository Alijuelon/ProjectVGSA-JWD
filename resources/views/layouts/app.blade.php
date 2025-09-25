<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Xtend Integrasi Indonesia</title>
    @include('layouts.link')
</head>

<body>
    @include('layouts.navigation')
    @include('layouts.sidebar')

    <div class="content-wrapper mt-5">
        <div class="content">
            {{ $slot }}
        </div>
    </div>
    @include('layouts.script')
</body>
</html>
