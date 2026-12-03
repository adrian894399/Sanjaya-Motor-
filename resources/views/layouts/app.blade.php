<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SANJAYA MOTOR — Pusat Motor Bekas Terlengkap & Terpercaya Bandung')</title>
    <meta name="description" content="@yield('meta_description', 'Sanjaya Motor Bandung — Jual Beli, Tukar Tambah, Cash & Kredit Motor Bekas KM Rendah Siap Pakai di Jl. Otista No. 128 Kota Bandung.')">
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
