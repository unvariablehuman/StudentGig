<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@hasSection('title')@yield('title') · StudentGig @else StudentGig @endif</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Tanpa JavaScript: sembunyikan kontrol yang butuh JS (mis. dropdown custom); penggantinya ada di noscript. --}}
    <noscript><style>[data-js-only] { display: none !important; }</style></noscript>
</head>
<body class="min-h-screen font-sans text-ink antialiased @yield('body-class', 'bg-cream')">
    @yield('body')
</body>
</html>
