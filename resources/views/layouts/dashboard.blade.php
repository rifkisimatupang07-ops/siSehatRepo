<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'SiSehat Mahasiswa' }}</title>

    @vite([
        'resources/css/app.css',
        'resources/css/landing.css',
        'resources/css/dashboard.css',
        'resources/css/consultation.css',
        'resources/css/profile.css',
        'resources/css/article.css',

        'resources/js/app.js',
        'resources/js/dashboard.js',
        'resources/js/screening.js',
        'resources/js/consultation.js',
        'resources/js/article.js',
        'resources/js/profile.js',
    ])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

</head>

<body>

<div class="dashboard">

    @include('partials.sidebar')

    <div class="main-content">

        @include('partials.topbar')

        <main class="content">

            @yield('content')

        </main>

    </div>

</div>

</body>

</html>