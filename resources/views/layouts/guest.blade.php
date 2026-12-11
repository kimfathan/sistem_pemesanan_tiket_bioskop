<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Masuk') - {{ config('app.name') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

<div class="auth-wrap">
    <div class="auth-box">

        <div class="text-center mb-4">
            <div class="brand-text" style="font-size: 26px;">Multi<span>Flex</span></div>
            <p class="text-muted-mf small mb-0">Sistem Pemesanan Tiket Bioskop</p>
        </div>

        @yield('content')

    </div>
</div>

</body>

</html>
