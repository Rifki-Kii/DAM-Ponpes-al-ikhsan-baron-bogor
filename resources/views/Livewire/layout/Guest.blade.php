<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Login - DAM Ponpes Al Ikhsan' }}</title>
    
    <!-- CDN Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
    
    @livewireStyles
</head>
<body class="min-h-screen bg-slate-950 font-sans text-slate-900 antialiased">

    {{ $slot }}

    @livewireScripts
</body>
</html>