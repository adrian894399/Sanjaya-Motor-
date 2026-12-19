<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Portal — SANJAYA MOTOR Bandung')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/sanjaya-logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-[#F8FAFC] text-ink antialiased min-h-screen">
    {{-- Mobile Backdrop --}}
    <div id="admin-sidebar-backdrop" class="fixed inset-0 z-40 hidden bg-slate-900/50 lg:hidden"></div>

    @include('admin.partials.sidebar')

    <div class="lg:pl-[272px] min-h-screen flex flex-col">
        @include('admin.partials.topbar')

        <main class="flex-1 p-4 sm:p-6 lg:p-7 max-w-[1440px] w-full mx-auto space-y-6">
            @if (session('success'))
                <div class="p-4 rounded-[10px] bg-emerald-50 border border-ready/30 text-emerald-900 text-sm font-semibold flex items-center justify-between gap-3">
                    <span>{{ session('success') }}</span>
                    <button type="button" data-dismiss-alert class="text-xs font-bold opacity-70 hover:opacity-100 cursor-pointer">&times;</button>
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 rounded-[10px] bg-red-50 border border-red-200 text-red-800 text-sm">
                    <p class="font-bold">Terjadi kendala pada input Anda:</p>
                    <ul class="list-disc list-inside mt-1 text-xs space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="{{ asset('js/admin-ui.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
