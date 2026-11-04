<div class="mx-auto max-w-5xl">
    <a href="{{ route('assets.gallery') }}" class="mb-6 inline-flex items-center gap-2 text-sm font-semibold text-blue-600 hover:text-blue-800">&larr; Kembali ke galeri</a>

    @if(session()->has('success'))
        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">{{ session('success') }}</div>
    @endif
    @if(session()->has('error'))
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">{{ session('error') }}</div>
    @endif

    <div class="grid overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm lg:grid-cols-[1.1fr_0.9fr]">
        
        <!-- Pratinjau Kiri -->
        <div class="flex min-h-[28rem] items-center justify-center bg-slate-50 p-6 border-b lg:border-b-0 lg:border-r border-slate-200">
            @if($asset->thumbnail_path)
                <img src="{{ asset('storage/' . $asset->thumbnail_path) }}" alt="{{ $asset->title }}" class="max-h-[32rem] max-w-full rounded-xl object-contain shadow-sm border border-slate-200/50">
            @else
                @php
                    $type = strtolower($asset->file_type);
                    $cardColors = match($type) {
                        'pdf' => [
                            'bg' => 'bg-red-50', 'text' => 'text-red-700', 'border' => 'border-red-200',
                            'icon' => '<svg class="h-24 w-24 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m.75 12 3 3m0 0 3-3m-3 3v-6m-1.5-9H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>'
                        ],
                        'psd' => [
                            'bg' => 'bg-indigo-50', 'text' => 'text-indigo-700', 'border' => 'border-indigo-200',
                            'icon' => '<svg class="h-24 w-24 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375 0 11-.75 0 .375 0 01.75 0z" /></svg>'
                        ],
                        'cdr' => [
                            'bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'border' => 'border-emerald-200',
                            'icon' => '<svg class="h-24 w-24 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.53 16.122a3 3 0 0 0-5.78 1.128 2.25 2.25 0 0 1-2.4 2.245 4.5 4.5 0 0 0 8.4-2.245c0-.399-.078-.78-.22-1.127Zm0 0a15.998 15.998 0 0 0 3.388-1.62m-5.043-.025a15.994 15.994 0 0 1-1.622-3.39m3.42 5.035a15.998 15.998 0 0 0 1.62-3.388m-5.035 5.043a15.99 15.99 0 0 1-3.39-1.622m7.013-1.617a15.986 15.986 0 0 0 4.758-4.758c.28-.464.512-.953.69-1.462a4.5 4.5 0 0 0-8.4-2.245 2.25 2.25 0 0 1-2.4-2.245 4.5 4.5 0 0 0-3.39 8.4c.51-.178.998-.41 1.462-.69Zm1.386-11.53c.139-.011.278-.016.417-.016a4.5 4.5 0 0 1 4.245 3.09 2.25 2.25 0 0 0 2.245 1.455c.976 0 1.838.52 2.31 1.299a4.502 4.502 0 0 0-1.3-4.528 4.5 4.5 0 0 0-4.528-1.3c-.779.472-1.299 1.334-1.299 2.31a2.25 2.25 0 0 0-1.455 2.245c-.01.139-.015.278-.015.417Z" /></svg>'
                        ],
                        'zip', 'rar' => [
                            'bg' => 'bg-amber-50', 'text' => 'text-amber-700', 'border' => 'border-amber-200',
                            'icon' => '<svg class="h-24 w-24 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>'
                        ],
                        'doc', 'docx' => [
                            'bg' => 'bg-blue-50', 'text' => 'text-blue-700', 'border' => 'border-blue-200',
                            'icon' => '<svg class="h-24 w-24 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5-3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>'
                        ],
                        'xls', 'xlsx' => [
                            'bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'border' => 'border-emerald-200',
                            'icon' => '<svg class="h-24 w-24 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 5.25h16.5m-16.5 4.5h16.5m-16.5 4.5h16.5m-16.5 4.5h16.5" /></svg>'
                        ],
                        'mp4', 'mkv', 'avi' => [
                            'bg' => 'bg-teal-50', 'text' => 'text-teal-700', 'border' => 'border-teal-200',
                            'icon' => '<svg class="h-24 w-24 text-teal-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 20.25h12A2.25 2.25 0 0 0 20.25 18V6A2.25 2.25 0 0 0 18 3.75H6A2.25 2.25 0 0 0 3.75 6v12A2.25 2.25 0 0 0 6 20.25Zm0-12h12M6 12h12m-12 4.5h12" /></svg>'
                        ],
                        default => [
                            'bg' => 'bg-slate-50', 'text' => 'text-slate-700', 'border' => 'border-slate-200',
                            'icon' => '<svg class="h-24 w-24 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5-3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>'
                        ]
                    };
                @endphp
                <div class="w-full h-full flex flex-col items-center justify-center p-8 rounded-xl border {{ $cardColors['border'] }} {{ $cardColors['bg'] }} max-w-sm shadow-inner text-center">
                    {!! $cardColors['icon'] !!}
                    <span class="font-extrabold text-sm mt-3 tracking-wider uppercase block {{ $cardColors['text'] }}">
                        {{ $asset->file_type }} File
                    </span>
                    <p class="mt-2 text-xs text-slate-400">Pratinjau tidak tersedia untuk tipe berkas ini</p>
                </div>
            @endif
        </div>

        <!-- Detail Kanan -->
        <div class="p-6 sm:p-8 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-blue-600 bg-blue-50 px-2.5 py-1 rounded-md">{{ $asset->category->name ?? 'Tanpa kategori' }}</span>
                    @if($asset->is_public)
                        <span class="text-xs font-bold uppercase tracking-wider text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-md">Publik</span>
                    @else
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500 bg-slate-50 px-2.5 py-1 rounded-md">Internal</span>
                    @endif
                </div>

                <h1 class="mt-3 text-2xl font-black leading-tight text-slate-900">{{ $asset->title }}</h1>
                <p class="mt-4 whitespace-pre-line text-sm leading-6 text-slate-500">{{ $asset->description ?: 'Tidak ada deskripsi untuk aset ini.' }}</p>

                <dl class="mt-6 grid grid-cols-2 gap-4 border-y border-slate-100 py-4 text-xs">
                    <div><dt class="text-slate-400">Tipe file</dt><dd class="mt-1 font-bold uppercase text-slate-700">{{ $asset->file_type }}</dd></div>
                    <div><dt class="text-slate-400">Ukuran</dt><dd class="mt-1 font-bold text-slate-700">{{ number_format($asset->file_size) }} KB</dd></div>
                    <div><dt class="text-slate-400">Diunggah oleh</dt><dd class="mt-1 font-bold text-slate-700">{{ $asset->user->name ?? '-' }}</dd></div>
                    <div><dt class="text-slate-400">Tanggal Upload</dt><dd class="mt-1 font-bold text-slate-700">{{ $asset->created_at->format('d M Y') }}</dd></div>
                </dl>

                <div class="mt-4 flex flex-wrap gap-1.5">
                    @forelse($asset->tags as $tag)
                        <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600">#{{ $tag->name }}</span>
                    @empty
                        <span class="text-xs text-slate-400">Belum ada tag.</span>
                    @endforelse
                </div>
            </div>

            <div class="mt-6 space-y-4">
                <div class="grid gap-3 sm:grid-cols-2">
                    <a href="{{ route('assets.download', $asset) }}" class="flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                        Download
                    </a>
                    @if(in_array(auth()->user()->role, ['admin', 'user'], true))
                        <a href="{{ route('assets.edit', $asset) }}" class="flex items-center justify-center rounded-xl bg-slate-100 px-5 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-200">Edit Aset</a>
                    @endif
                </div>

                <!-- Admin Action Buttons (Revisions, Share Links, Collections) -->
                @if(in_array(auth()->user()->role, ['admin', 'user'], true))
                    <div class="border-t border-slate-100 pt-4">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2.5">Aksi Admin</p>
                        <div class="grid grid-cols-3 gap-2">
                            <button type="button" wire:click="$set('shareModal', true)" class="flex flex-col items-center justify-center rounded-xl border border-slate-200 p-2.5 hover:bg-blue-50/50 hover:border-blue-200 transition text-center">
                                <span class="text-base">🔗</span>
                                <span class="text-[10px] font-bold text-slate-700 mt-1">Bagikan</span>
                            </button>
                            <button type="button" wire:click="$set('collectionModal', true)" class="flex flex-col items-center justify-center rounded-xl border border-slate-200 p-2.5 hover:bg-emerald-50/50 hover:border-emerald-200 transition text-center">
                                <span class="text-base">📁</span>
                                <span class="text-[10px] font-bold text-slate-700 mt-1">Koleksi</span>
                            </button>
                            <button type="button" wire:click="$set('versionModal', true)" class="flex flex-col items-center justify-center rounded-xl border border-slate-200 p-2.5 hover:bg-amber-50/50 hover:border-amber-200 transition text-center">
                                <span class="text-base">🔄</span>
                                <span class="text-[10px] font-bold text-slate-700 mt-1">Revisi</span>
                            </button>
                        </div>
                    </div>
                @endif
                
                <div class="flex items-center justify-center gap-1.5 text-xs font-semibold text-slate-400">
                    <span>{{ number_format($asset->download_count) }} x diunduh</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Panel Riwayat Versi (Revision History) -->
    <div class="mt-8 bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
        <h3 class="font-black text-slate-900 text-lg mb-1">Riwayat Revisi Aset</h3>
        <p class="text-xs text-slate-400 mb-4">Daftar berkas versi sebelumnya yang diunggah oleh desainer Ponpes.</p>

        @if($asset->versions->isEmpty())
            <div class="text-center py-8 border border-dashed border-slate-200 rounded-xl bg-slate-50/30">
                <p class="text-sm text-slate-400 font-medium">Belum ada riwayat revisi berkas ini.</p>
                @if(in_array(auth()->user()->role, ['admin', 'user'], true))
                    <button type="button" wire:click="$set('versionModal', true)" class="mt-3 inline-flex items-center justify-center gap-1.5 rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-bold text-blue-600 hover:bg-blue-100 transition">Unggah Versi Pertama</button>
                @endif
            </div>
        @else
            <div class="space-y-3">
                @foreach($asset->versions as $version)
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 p-4 rounded-xl border border-slate-100 bg-slate-50/50 text-xs">
                        <div class="flex items-start gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-100 font-bold text-blue-700">v{{ $version->version_number }}</span>
                            <div>
                                <p class="font-bold text-slate-800">{{ $version->description }}</p>
                                <p class="text-slate-400 mt-1">Oleh {{ $version->user->name ?? 'Sistem' }} &middot; {{ $version->created_at->format('d M Y H:i') }} &middot; {{ number_format($version->file_size) }} KB</p>
                            </div>
                        </div>
                        <div class="flex items-center justify-end gap-2 border-t sm:border-t-0 pt-2 sm:pt-0">
                            @if($version->file_path !== $asset->file_path && auth()->user()->role === 'admin')
                                <button type="button" wire:click="restoreVersion({{ $version->id }})" wire:confirm="Pulihkan berkas aset ke Versi #{{ $version->version_number }}?" class="font-bold text-emerald-600 hover:text-emerald-800 transition">Pulihkan</button>
                                <span class="text-slate-200">|</span>
                                <button type="button" wire:click="deleteVersion({{ $version->id }})" wire:confirm="Hapus riwayat versi ini?" class="font-bold text-red-600 hover:text-red-800 transition">Hapus</button>
                            @endif
                            @if($version->file_path === $asset->file_path)
                                <span class="bg-blue-600 text-white font-bold px-2 py-0.5 rounded text-[10px]">Aktif</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Modals (Revisions, Collection, Share) -->

    <!-- Modal Share Link -->
    @if($shareModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4" wire:click="$set('shareModal', false)">
        <div wire:click.stop class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl" role="dialog" aria-modal="true" aria-labelledby="share-modal-title">
            <div class="mb-5 flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-blue-600">Tautan Berbagi</p>
                    <h2 id="share-modal-title" class="mt-1 text-xl font-black text-slate-900 font-sans">Bagikan Aset Secara Publik</h2>
                </div>
                <button type="button" wire:click="$set('shareModal', false)" class="rounded-lg p-2 text-xl text-slate-400 hover:bg-slate-100">&times;</button>
            </div>
            
            <div class="space-y-4">
                <div>
                    <label for="shareDuration" class="mb-1 block text-xs font-bold text-slate-500 uppercase">Masa Berlaku</label>
                    <select id="shareDuration" wire:model="shareDuration" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:bg-white">
                        <option value="1">1 Hari</option>
                        <option value="7">7 Hari</option>
                        <option value="30">30 Hari</option>
                        <option value="never">Selamanya</option>
                    </select>
                </div>
                <div>
                    <label for="sharePassword" class="mb-1 block text-xs font-bold text-slate-500 uppercase">Kata Sandi Akses <span class="font-normal text-slate-400">(opsional)</span></label>
                    <input id="sharePassword" type="password" wire:model="sharePassword" placeholder="Biarkan kosong jika tanpa sandi" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:bg-white">
                </div>

                <div class="pt-2">
                    <button type="button" wire:click="generateShareLink" class="w-full rounded-xl bg-blue-600 py-3 text-sm font-bold text-white hover:bg-blue-700 transition">Buat Tautan Berbagi</button>
                </div>

                @if($generatedShareUrl)
                    <div class="mt-4 border border-blue-100 rounded-xl bg-blue-50/50 p-4">
                        <p class="text-xs font-bold text-blue-700 uppercase tracking-wider mb-2">Tautan Berbagi Berhasil Dibuat</p>
                        <div class="flex items-center gap-2">
                            <input type="text" readonly value="{{ $generatedShareUrl }}" class="flex-1 rounded-lg border border-blue-200 bg-white px-3 py-2 text-xs text-slate-600 outline-none" id="shareUrlInput">
                            <button type="button" onclick="navigator.clipboard.writeText('{{ $generatedShareUrl }}').then(() => alert('Tautan disalin ke clipboard!'))" class="rounded-lg bg-blue-600 px-3 py-2 text-xs font-bold text-white hover:bg-blue-700">Salin</button>
                        </div>
                        <p class="text-[10px] text-slate-400 mt-2">Bagi tautan ini dengan orang luar. Mereka dapat melihat dan mengunduh berkas ini.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    @endif

    <!-- Modal Kelola Koleksi -->
    @if($collectionModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4" wire:click="$set('collectionModal', false)">
        <div wire:click.stop class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl" role="dialog" aria-modal="true" aria-labelledby="coll-modal-title">
            <div class="mb-5 flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-emerald-600">Folder & Album</p>
                    <h2 id="coll-modal-title" class="mt-1 text-xl font-black text-slate-900 font-sans">Masukkan Ke Koleksi</h2>
                    <p class="text-xs text-slate-400">Pilih koleksi mana saja aset ini akan dimasukkan.</p>
                </div>
                <button type="button" wire:click="$set('collectionModal', false)" class="rounded-lg p-2 text-xl text-slate-400 hover:bg-slate-100">&times;</button>
            </div>
            
            <form wire:submit="saveCollections" class="space-y-4">
                <div class="max-h-60 overflow-y-auto space-y-2 rounded-xl border border-slate-200 p-3 bg-slate-50/50">
                    @forelse($myCollections as $collection)
                        <label class="flex cursor-pointer items-center gap-3 rounded-lg px-2 py-2 text-sm text-slate-600 hover:bg-white hover:shadow-sm transition">
                            <input type="checkbox" wire:model="selectedCollectionIds" value="{{ $collection->id }}" class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                            <span>{{ $collection->name }}</span>
                            @if($collection->is_public)
                                <span class="ml-auto text-[10px] bg-emerald-50 text-emerald-600 font-bold px-1.5 py-0.5 rounded">Publik</span>
                            @endif
                        </label>
                    @empty
                        <p class="text-xs text-slate-400 py-4 text-center">Belum ada koleksi album. Silakan buat di menu Koleksi terlebih dahulu.</p>
                    @endforelse
                </div>

                <div class="flex justify-end gap-3 border-t border-slate-100 pt-4">
                    <button type="button" wire:click="$set('collectionModal', false)" class="rounded-xl bg-slate-100 px-4 py-3 text-sm font-bold text-slate-600 hover:bg-slate-200">Batal</button>
                    <button type="submit" class="rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-700">Perbarui Koleksi</button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- Modal Upload Revisi (Version Control) -->
    @if($versionModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4" wire:click="$set('versionModal', false)">
        <div wire:click.stop class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl" role="dialog" aria-modal="true" aria-labelledby="rev-modal-title">
            <div class="mb-5 flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-amber-600">Kontrol Versi</p>
                    <h2 id="rev-modal-title" class="mt-1 text-xl font-black text-slate-900 font-sans">Unggah Revisi Berkas Baru</h2>
                    <p class="text-xs text-slate-400">Ganti berkas utama dengan versi terbaru dan simpan file lama di riwayat.</p>
                </div>
                <button type="button" wire:click="$set('versionModal', false)" class="rounded-lg p-2 text-xl text-slate-400 hover:bg-slate-100">&times;</button>
            </div>
            
            <form wire:submit="saveNewVersion" class="space-y-4">
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">File Revisi Baru</label>
                    <label class="flex min-h-32 cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-amber-200 bg-amber-50/20 px-5 text-center transition hover:border-amber-400 hover:bg-amber-50/50">
                        <svg class="mb-2 h-8 w-8 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0 3 3m-3-3-3 3M6.75 19.5a4.5 4.5 0 0 1-1.41-8.775 5.25 5.25 0 0 1 10.233-2.33 3 3 0 0 1 3.758 3.848A3.752 3.752 0 0 1 18 19.5H6.75Z" /></svg>
                        <span class="text-sm font-bold text-slate-700">Pilih file revisi baru</span>
                        <span class="mt-1 text-xs text-slate-500">Mendukung format gambar, PDF, PSD, CDR, ZIP hingga 50 MB</span>
                        <input type="file" wire:model="newVersionFile" class="hidden" accept=".jpg,.jpeg,.png,.webp,.gif,.pdf,.psd,.cdr,.zip,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.mp4">
                    </label>
                    <div wire:loading wire:target="newVersionFile" class="mt-2 text-xs font-medium text-amber-600">Memproses berkas...</div>
                    @if($newVersionFile)
                        <div class="mt-3 flex items-center justify-between rounded-lg border border-amber-100 bg-amber-50/30 px-3 py-2 text-xs">
                            <span class="truncate font-bold text-slate-700 max-w-[70%]">{{ $newVersionFile->getClientOriginalName() }}</span>
                            <span class="text-slate-400">{{ number_format($newVersionFile->getSize() / 1024, 1) }} KB</span>
                        </div>
                    @endif
                    @error('newVersionFile')<span class="mt-2 block text-xs text-red-600">{{ $message }}</span>@enderror
                </div>

                <div>
                    <label for="versionDescription" class="mb-2 block text-sm font-semibold text-slate-700">Catatan Perubahan <span class="font-normal text-slate-400">(wajib)</span></label>
                    <input id="versionDescription" type="text" wire:model="versionDescription" placeholder="Contoh: Revisi teks tema dan ubah logo sponsor" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-amber-500 focus:bg-white focus:ring-4 focus:ring-amber-500/10">
                    @error('versionDescription')<span class="mt-2 block text-xs text-red-600">{{ $message }}</span>@enderror
                </div>

                <div class="flex justify-end gap-3 border-t border-slate-100 pt-4">
                    <button type="button" wire:click="$set('versionModal', false)" class="rounded-xl bg-slate-100 px-4 py-3 text-sm font-bold text-slate-600 hover:bg-slate-200">Batal</button>
                    <button type="submit" wire:loading.attr="disabled" wire:target="saveNewVersion,newVersionFile" class="rounded-xl bg-amber-600 px-5 py-3 text-sm font-bold text-white hover:bg-amber-700 disabled:opacity-60">
                        <span wire:loading.remove wire:target="saveNewVersion">Unggah & Terapkan</span>
                        <span wire:loading wire:target="saveNewVersion">Mengunggah...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>