<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <link rel="icon" type="image/png" href="{{ asset('assets/logo-pondok-baron-bogor.png') }}">
    <title>{{ $title ?? 'Admin Panel - DAM Ponpes' }}</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
    
    @livewireStyles
</head>
<body class="bg-gray-100 antialiased font-sans">
    <div x-data="{ sidebarOpen: false }" class="lg:flex min-h-screen">
        <!-- Include Sidebar -->
        @include('Livewire.layout.Sidebar')

        <div
            x-show="sidebarOpen"
            x-cloak
            x-transition.opacity
            @click="sidebarOpen = false"
            class="fixed inset-0 z-30 bg-slate-950/60 lg:hidden"
            aria-hidden="true"
        ></div>
        
        <div class="flex-1 flex flex-col min-h-screen lg:ml-[256px]">
            <!-- Include Navbar -->
            @include('Livewire.layout.Navbar')
            
            <main class="p-6 flex-1 overflow-y-auto">
                {{ $slot ?? '' }}
                @yield('content')
            </main>
            
            <!-- Include Footer -->
            @include('Livewire.layout.Footer')
        </div>
    </div>

    @livewireScripts
    <script>
        history.pushState(null, null, location.href);
        window.onpopstate = function() {
            history.pushState(null, null, location.href);
        };
    </script>
</body>
</html>