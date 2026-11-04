<main class="flex min-h-screen items-center justify-center p-4 sm:p-8">
    <div class="grid w-full max-w-5xl overflow-hidden rounded-[2rem] bg-white shadow-2xl shadow-black/30 lg:grid-cols-[0.9fr_1.1fr]">
        <section class="relative hidden overflow-hidden bg-blue-700 p-10 text-white lg:flex lg:flex-col lg:justify-between">
            <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full border-[28px] border-blue-500/40"></div>
            <div class="absolute -bottom-32 -left-24 h-80 w-80 rounded-full border-[36px] border-blue-800/50"></div>

             <div class="relative">
                 <div class="mb-10 flex h-14 w-14 items-center justify-center rounded-2xl bg-white p-2 shadow-lg">
                     <img src="{{ asset('assets/logo-pondok-baron-bogor.png') }}" alt="Logo Ponpes" class="h-full w-full object-contain">
                 </div>
                 <p class="mb-3 text-xs font-bold uppercase tracking-[0.24em] text-blue-200">DAM Ponpes</p>
                 <h1 class="max-w-xs text-4xl font-black leading-tight">Kelola aset digital dengan rapi.</h1>
                 <p class="mt-5 max-w-sm text-sm leading-6 text-blue-100">Satu ruang kerja untuk menemukan, mengatur, dan membagikan media Ponpes Al Ikhsan Baron Bogor.</p>
             </div>

            <p class="relative text-xs text-blue-200">Sistem Manajemen Aset Digital</p>
        </section>

        <section class="p-6 sm:p-10 lg:p-14">
             <div class="mb-8 lg:hidden">
                 <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-600 p-1.5">
                     <img src="{{ asset('assets/logo-pondok-baron-bogor.png') }}" alt="Logo Ponpes" class="h-full w-full object-contain">
                 </div>
                 <p class="text-xs font-bold uppercase tracking-[0.2em] text-blue-600">DAM Ponpes</p>
            </div>

            <div class="mb-8">
                <p class="mb-2 text-sm font-semibold text-blue-600">Selamat datang kembali</p>
                <h2 class="text-3xl font-black tracking-tight text-slate-900">Masuk ke panel</h2>
                <p class="mt-2 text-sm leading-6 text-slate-500">Gunakan akun terdaftar untuk melanjutkan.</p>
            </div>

            <form wire:submit="authenticate" class="space-y-5" novalidate>
                <div>
                    <label for="username" class="mb-2 block text-sm font-semibold text-slate-700">Username</label>
                    <input id="username" type="text" wire:model="username" autocomplete="username" autofocus placeholder="Masukkan username" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 @error('username') border-red-400 focus:border-red-500 focus:ring-red-500/10 @enderror">
                    @error('username') <span class="mt-2 block text-xs font-medium text-red-600">{{ $message }}</span> @enderror
                </div>

                <div x-data="{ showPassword: false }">
                    <div class="mb-2 flex items-center justify-between gap-3">
                        <label for="password" class="block text-sm font-semibold text-slate-700">Password</label>
                        <button type="button" @click="showPassword = !showPassword" class="text-xs font-semibold text-blue-600 hover:text-blue-800" :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'">
                            <span x-text="showPassword ? 'Sembunyikan' : 'Tampilkan'"></span>
                        </button>
                    </div>
                    <input id="password" :type="showPassword ? 'text' : 'password'" wire:model="password" autocomplete="current-password" placeholder="Masukkan password" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 @error('password') border-red-400 focus:border-red-500 focus:ring-red-500/10 @enderror">
                    @error('password') <span class="mt-2 block text-xs font-medium text-red-600">{{ $message }}</span> @enderror
                </div>

                <label class="flex cursor-pointer items-center gap-3 text-sm text-slate-600">
                    <input type="checkbox" wire:model="remember" class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                    <span>Ingat saya di perangkat ini</span>
                </label>

                <button type="submit" wire:loading.attr="disabled" wire:target="authenticate" class="flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 disabled:cursor-wait disabled:opacity-70">
                    <span wire:loading.remove wire:target="authenticate">Masuk ke Panel</span>
                    <span wire:loading wire:target="authenticate" class="flex items-center gap-2">
                        <svg class="h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                        Memeriksa akun...
                    </span>
                </button>
            </form>

            <p class="mt-8 text-center text-xs leading-5 text-slate-400">Akses hanya untuk pengguna yang terdaftar dalam sistem.</p>
        </section>
    </div>
</main>