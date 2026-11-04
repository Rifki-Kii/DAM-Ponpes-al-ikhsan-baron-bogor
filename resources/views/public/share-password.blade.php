<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses Berkas - DAM Ponpes</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 antialiased font-sans min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-sm">
        <div class="text-center mb-8">
            <div class="inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-600 shadow-xl shadow-blue-600/30 mb-4">
                <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25z"/>
                </svg>
            </div>
            <h1 class="text-2xl font-black text-slate-900">Masukkan Kata Sandi</h1>
            <p class="mt-2 text-sm text-slate-500">Berkas yang dibagikan ini dilindungi dengan kata sandi.</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            @if($errors->any())
                <div class="mb-4 rounded-xl border border-red-100 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('share.verify', $share->token) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">Kata Sandi Akses</label>
                    <input id="password" type="password" name="password" required autofocus
                        placeholder="Masukkan kata sandi..."
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">
                </div>
                <button type="submit"
                    class="w-full rounded-xl bg-blue-600 py-3 text-sm font-bold text-white shadow-lg shadow-blue-600/20 hover:bg-blue-700 transition">
                    Buka Berkas
                </button>
            </form>
        </div>

        <p class="text-center text-xs text-slate-400 mt-6">
            Dikelola oleh <strong class="text-slate-600">DAM Ponpes Al Ikhsan Baron</strong>
        </p>
    </div>
</body>
</html>
