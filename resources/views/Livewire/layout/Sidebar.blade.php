<aside
    x-data="{}"
    class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col justify-between bg-slate-900 text-white shadow-xl transition-transform duration-200 lg:fixed lg:w-64 lg:translate-x-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
>
    <div>
        <div class="flex items-start justify-between border-b border-slate-800 p-5">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white p-1">
                    <img src="{{ asset('assets/logo-pondok-baron-bogor.png') }}" alt="Logo Ponpes" class="h-full w-full object-contain">
                </div>
                <div>
                    <h2 class="font-bold tracking-wide text-blue-400">DAM PONPES</h2>
                    <p class="mt-0.5 text-[10px] text-gray-400">Al Ikhsan Baron Bogor</p>
                </div>
            </div>
            <button type="button" @click="sidebarOpen = false" class="rounded-lg p-1 text-slate-400 hover:bg-slate-800 hover:text-white lg:hidden" aria-label="Tutup navigasi">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" /></svg>
            </button>
        </div>

        <nav class="space-y-1.5 p-4 text-sm font-medium" aria-label="Navigasi utama">
            <a href="{{ route('dashboard') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-lg px-3 py-2.5 transition {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-950/30' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 13h8V3H3v10ZM13 21h8v-8h-8v8ZM13 3h8v6h-8V3ZM3 21h8v-6H3v6Z" /></svg>
                <span>Dashboard</span>
            </a>

            <div class="pt-4 pb-1 text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Aset Digital</div>
            <a href="{{ route('assets.gallery') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-lg px-3 py-2.5 transition {{ request()->routeIs('assets.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-950/30' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2" /><circle cx="8.5" cy="9" r="1.5" /><path d="m21 15-4.5-4.5L7 20" /></svg>
                <span>Galeri Aset</span>
            </a>
            <a href="{{ route('collections.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-lg px-3 py-2.5 transition {{ request()->routeIs('collections.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-950/30' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" /></svg>
                <span>Koleksi Aset</span>
            </a>
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('settings.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-lg px-3 py-2.5 transition {{ request()->routeIs('settings.*', 'categories.*', 'tags.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-950/30' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 8.5a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7Z" /><path d="m19.4 15 .1.1a2 2 0 1 1-2.8 2.8l-.1-.1a2 2 0 0 0-3.4 1.4v.2a2 2 0 1 1-4 0v-.2a2 2 0 0 0-3.4-1.4l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1A2 2 0 0 0 3.6 12a2 2 0 0 0-.6-1.4l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a2 2 0 0 0 3.4-1.4v-.2a2 2 0 1 1 4 0v.2a2 2 0 0 0 3.4 1.4l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a2 2 0 0 0 0 2.8Z" /></svg>
                    <span>Setting</span>
                </a>
                <a href="{{ route('users.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-lg px-3 py-2.5 transition {{ request()->routeIs('users.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-950/30' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="9" cy="8" r="3" /><path d="M3 20a6 6 0 0 1 12 0M16 11a3 3 0 1 0 0-6M17 14a5 5 0 0 1 4 5" /></svg>
                    <span>Pengguna</span>
                </a>
            @endif

            <div class="pt-4 pb-1 text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Lainnya</div>
            <a href="{{ route('about') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-lg px-3 py-2.5 transition {{ request()->routeIs('about') ? 'bg-blue-600 text-white shadow-lg shadow-blue-950/30' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
                <span>Tentang</span>
            </a>
        </nav>
    </div>

    <div class="border-t border-slate-800 p-4">
        <div class="flex items-center gap-3 mb-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 text-sm font-bold text-white shadow">
                {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
            </div>
            <div class="min-w-0 flex-1">
                <p class="truncate text-sm font-bold text-white">{{ auth()->user()->name }}</p>
                <span class="text-[10px] font-bold uppercase text-blue-400">{{ auth()->user()->role === 'admin' ? 'Admin' : 'User' }}</span>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-lg border border-slate-600 bg-transparent px-3 py-2.5 text-xs font-bold text-slate-300 transition hover:border-red-500 hover:bg-red-500 hover:text-white">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" /></svg>
                Keluar
            </button>
        </form>
    </div>
</aside>
