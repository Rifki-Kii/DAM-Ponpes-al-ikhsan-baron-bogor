<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Portal Publik - DAM Ponpes' }}</title>
    <meta name="description" content="Portal aset digital resmi Pondok Pesantren Al Ikhsan Baron Bogor. Unduh berkas dokumentasi, brosur, dan media promosi secara gratis.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
    @livewireStyles
</head>
<body class="bg-slate-50 antialiased font-sans min-h-screen flex flex-col">

    <!-- Public Navbar -->
    <header class="sticky top-0 z-40 bg-white/80 backdrop-blur-lg border-b border-slate-100 shadow-sm">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 flex items-center justify-between h-16">
            <div class="flex items-center gap-3">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-600 shadow-lg shadow-blue-600/30">
                    <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-sm font-black text-slate-900 leading-none">DAM Ponpes</h1>
                    <p class="text-[10px] text-slate-400 leading-none mt-0.5">Al Ikhsan Baron Bogor</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="hidden sm:inline text-xs text-slate-500 font-medium">Portal Aset Publik</span>
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-xl bg-blue-600 px-4 py-2 text-xs font-bold text-white hover:bg-blue-700 transition shadow-sm">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="rounded-xl bg-blue-600 px-4 py-2 text-xs font-bold text-white hover:bg-blue-700 transition shadow-sm">Login Admin</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <!-- Public Footer -->
    <footer class="border-t border-slate-100 bg-white py-8 mt-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-sm font-bold text-slate-700">Pondok Pesantren Al Ikhsan Baron Bogor</p>
            <p class="text-xs text-slate-400 mt-1">Portal aset digital resmi &mdash; DAM Ponpes &copy; {{ date('Y') }}</p>
        </div>
    </footer>

    @livewireScripts
</body>
</html>
