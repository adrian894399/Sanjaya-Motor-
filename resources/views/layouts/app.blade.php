<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SANJAYA MOTOR — Pusat Motor Bekas Terlengkap & Terpercaya Bandung')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/sanjaya-logo.png') }}">
    <meta name="description" content="@yield('meta_description', 'Sanjaya Motor Bandung — Pusat Motor Bekas Terbesar & Terpercaya sejak 1981. Jual Beli, Tukar Tambah, Cash & Kredit di Jl. Ibu Inggit Garnasih (Ciateul) No. 147 Kota Bandung.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-canvas text-ink antialiased min-h-screen flex flex-col">
    @include('public.partials.navbar')

    <main class="flex-1">
        @yield('content')
    </main>

    @include('public.partials.footer')
    @include('public.partials.wa-modal')

    <script src="{{ asset('js/public-ui.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
