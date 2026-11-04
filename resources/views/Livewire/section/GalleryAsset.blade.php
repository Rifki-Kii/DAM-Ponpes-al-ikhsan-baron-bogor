<div x-data="{ uploadModal: false }" @close-gallery-upload.window="uploadModal = false" class="mx-auto max-w-7xl">
    @if(session()->has('success'))
        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">{{ session('success') }}</div>
    @endif
    @if(session()->has('error'))
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">{{ session('error') }}</div>
    @endif

    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="text-sm font-semibold text-blue-600">Aset Digital</p>
            <h2 class="mt-1 text-3xl font-black tracking-tight text-slate-900">Galeri Aset</h2>
            <p class="mt-2 text-sm text-slate-500">Cari, lihat, dan kelola media dokumentasi Ponpes.</p>
        </div>
        @if(in_array(auth()->user()->role, ['admin', 'user'], true))
            <button type="button" @click="uploadModal = true" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700"><span class="text-xl leading-none">+</span> Upload aset</button>
        @endif
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm mb-6">
        <div class="flex items-end gap-4">
            <div class="flex-1">
                <label class="mb-1.5 block text-xs font-semibold text-slate-600">Cari Aset</label>
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari berdasarkan judul atau #tag..." class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
            </div>
            <div class="w-44">
                <label class="mb-1.5 block text-xs font-semibold text-slate-600">Kategori</label>
                <select wire:model.live="selectedCategory" class="w-full px-3 py-2.5 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="w-36">
                <label class="mb-1.5 block text-xs font-semibold text-slate-600">Tipe File</label>
                <select wire:model.live="selectedType" class="w-full px-3 py-2.5 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                    <option value="">Semua Tipe</option>
                    @foreach($fileTypes as $fileType)
                        <option value="{{ $fileType }}">{{ strtoupper($fileType) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="w-28">
                <label class="mb-1.5 block text-xs font-semibold text-slate-600">Urutan</label>
                <select wire:model.live="sort" class="w-full px-3 py-2.5 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                    <option value="latest">Terbaru</option>
                    <option value="oldest">Terlama</option>
                </select>
            </div>
            <div class="pb-0.5">
                <label class="mb-1.5 block text-xs font-semibold text-transparent">Reset</label>
                <button type="button" wire:click="resetFilters" class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs font-semibold text-slate-500 shadow-sm transition hover:bg-slate-100 hover:text-slate-700">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" /></svg>
                    Reset
                </button>
            </div>
        </div>
    </div>

    <!-- Bulk Actions Toolbar -->
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-xl border border-blue-200 bg-blue-50/50 p-4 shadow-sm">
        <div class="flex items-center gap-3">
            <input type="checkbox" wire:model.live="selectAll" id="selectAllCheckbox" class="h-4.5 w-4.5 rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer">
            <label for="selectAllCheckbox" class="text-sm font-semibold text-slate-700 select-none">Pilih Semua Aset ({{ count($selectedAssetIds) }} terpilih)</label>
        </div>
        @if(count($selectedAssetIds) > 0)
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" wire:click="bulkDownload" class="inline-flex items-center gap-1.5 rounded-lg bg-blue-600 px-3.5 py-2 text-xs font-bold text-white shadow-sm hover:bg-blue-700 transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                    Download ZIP
                </button>
                <button type="button" wire:click="openBulkEditModal" class="inline-flex items-center gap-1.5 rounded-lg bg-slate-200 px-3.5 py-2 text-xs font-bold text-slate-700 hover:bg-slate-300 transition">
                    Ubah Kategori/Tag
                </button>
                @if(auth()->user()->role === 'admin')
                    <button type="button" wire:click="bulkDelete" wire:confirm="Hapus {{ count($selectedAssetIds) }} aset terpilih secara permanen?" class="inline-flex items-center gap-1.5 rounded-lg bg-red-600 px-3.5 py-2 text-xs font-bold text-white hover:bg-red-700 transition">
                        Hapus Massal
                    </button>
                @endif
                <button type="button" wire:click="cancelSelection" class="inline-flex items-center gap-1.5 rounded-lg bg-white border border-slate-200 px-3.5 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                    Batalkan
                </button>
            </div>
        @endif
    </div>

    <!-- Grid Galeri -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
        @forelse($assets as $asset)
            @php
                $type = strtolower($asset->file_type);
                $cardColors = match($type) {
                    'pdf' => [
                        'bg' => 'bg-red-50/70', 'border' => 'border-red-100', 'text' => 'text-red-700',
                         'icon' => '<svg class="h-10 w-10 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m.75 12 3 3m0 0 3-3m-3 3v-6m-1.5-9H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>'
                    ],
                    'psd' => [
                        'bg' => 'bg-indigo-50/70', 'border' => 'border-indigo-100', 'text' => 'text-indigo-700',
                         'icon' => '<svg class="h-10 w-10 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375 0 11-.75 0 .375 0 01.75 0z" /></svg>'
                    ],
                    'cdr' => [
                        'bg' => 'bg-emerald-50/70', 'border' => 'border-emerald-100', 'text' => 'text-emerald-700',
                         'icon' => '<svg class="h-10 w-10 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.53 16.122a3 3 0 0 0-5.78 1.128 2.25 2.25 0 0 1-2.4 2.245 4.5 4.5 0 0 0 8.4-2.245c0-.399-.078-.78-.22-1.127Zm0 0a15.998 15.998 0 0 0 3.388-1.62m-5.043-.025a15.994 15.994 0 0 1-1.622-3.39m3.42 5.035a15.998 15.998 0 0 0 1.62-3.388m-5.035 5.043a15.99 15.99 0 0 1-3.39-1.622m7.013-1.617a15.986 15.986 0 0 0 4.758-4.758c.28-.464.512-.953.69-1.462a4.5 4.5 0 0 0-8.4-2.245 2.25 2.25 0 0 1-2.4-2.245 4.5 4.5 0 0 0-3.39 8.4c.51-.178.998-.41 1.462-.69Zm1.386-11.53c.139-.011.278-.016.417-.016a4.5 4.5 0 0 1 4.245 3.09 2.25 2.25 0 0 0 2.245 1.455c.976 0 1.838.52 2.31 1.299a4.502 4.502 0 0 0-1.3-4.528 4.5 4.5 0 0 0-4.528-1.3c-.779.472-1.299 1.334-1.299 2.31a2.25 2.25 0 0 0-1.455 2.245c-.01.139-.015.278-.015.417Z" /></svg>'
                    ],
                    'zip', 'rar' => [
                        'bg' => 'bg-amber-50/70', 'border' => 'border-amber-100', 'text' => 'text-amber-700',
                         'icon' => '<svg class="h-10 w-10 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>'
                    ],
                    'doc', 'docx' => [
                        'bg' => 'bg-blue-50/70', 'border' => 'border-blue-100', 'text' => 'text-blue-700',
                         'icon' => '<svg class="h-10 w-10 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5-3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>'
                    ],
                    'xls', 'xlsx' => [
                        'bg' => 'bg-emerald-50/70', 'border' => 'border-emerald-100', 'text' => 'text-emerald-700',
                         'icon' => '<svg class="h-10 w-10 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 5.25h16.5m-16.5 4.5h16.5m-16.5 4.5h16.5m-16.5 4.5h16.5" /></svg>'
                    ],
                    'mp4', 'mkv', 'avi' => [
                        'bg' => 'bg-teal-50/70', 'border' => 'border-teal-100', 'text' => 'text-teal-700',
                         'icon' => '<svg class="h-10 w-10 text-teal-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 20.25h12A2.25 2.25 0 0 0 20.25 18V6A2.25 2.25 0 0 0 18 3.75H6A2.25 2.25 0 0 0 3.75 6v12A2.25 2.25 0 0 0 6 20.25Zm0-12h12M6 12h12m-12 4.5h12" /></svg>'
                    ],
                    default => [
                        'bg' => 'bg-slate-50/70', 'border' => 'border-slate-100', 'text' => 'text-slate-700',
                         'icon' => '<svg class="h-10 w-10 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5-3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>'
                    ]
                };
            @endphp
             <div wire:key="asset-{{ $asset->id }}" class="group bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden flex flex-col hover:shadow-lg hover:border-blue-200 transition-all duration-200 relative cursor-pointer" onclick="window.location.href='{{ route('assets.show', $asset) }}'">
                 
                 <!-- Checkbox Seleksi -->
                 <div class="absolute top-2.5 left-2.5 z-10 opacity-0 group-hover:opacity-100 transition-opacity" onclick="event.stopPropagation()">
                     <div class="bg-white p-1 rounded-md border border-slate-200 shadow-sm flex items-center justify-center">
                         <input type="checkbox" wire:model.live="selectedAssetIds" value="{{ $asset->id }}" class="h-3.5 w-3.5 rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer">
                     </div>
                 </div>

                 <!-- Gambar / Ikon -->
                 <div class="h-36 relative flex items-center justify-center overflow-hidden bg-gray-50">
                     @if($asset->thumbnail_path)
                         <img src="{{ asset('storage/' . $asset->thumbnail_path) }}" alt="{{ $asset->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                         <span class="absolute top-2 right-2 bg-slate-900/80 text-white text-[9px] font-bold px-2 py-0.5 rounded-md uppercase tracking-wider backdrop-blur-sm">
                             {{ $asset->file_type }}
                         </span>
                     @else
                         <div class="w-full h-full flex flex-col items-center justify-center {{ $cardColors['bg'] }}">
                             {!! $cardColors['icon'] !!}
                             <span class="font-bold text-[10px] mt-2 block tracking-wider uppercase {{ $cardColors['text'] }}">
                                 {{ $asset->file_type }}
                             </span>
                         </div>
                     @endif
                     @if($asset->is_public)
                         <span class="absolute bottom-2 left-2 bg-emerald-600 text-white text-[9px] font-bold px-2 py-0.5 rounded-md shadow ring-1 ring-emerald-400/50">
                             Publik
                         </span>
                     @endif
                 </div>

                  <!-- Konten -->
                  <div class="p-3 flex-1 flex flex-col">
                      <span class="text-[9px] font-bold text-blue-600 uppercase tracking-wider">{{ $asset->category->name ?? 'Uncategorized' }}</span>
                      <span class="font-semibold text-gray-800 text-xs mt-1 line-clamp-2 group-hover:text-blue-600 leading-snug">{{ $asset->title }}</span>
                      <div class="flex items-center justify-between mt-1">
                          <p class="text-[10px] text-gray-400">{{ number_format($asset->file_size) }} KB</p>
                          <p class="text-[10px] text-gray-400">{{ $asset->created_at->format('d M Y') }}</p>
                      </div>

                      @if($asset->tags->isNotEmpty())
                          <div class="flex flex-wrap gap-1 mt-2">
                              @foreach($asset->tags->take(2) as $tag)
                                  <span class="text-[9px] bg-slate-100 text-slate-600 px-1.5 py-0.5 rounded-md font-medium">#{{ $tag->name }}</span>
                              @endforeach
                              @if($asset->tags->count() > 2)
                                  <span class="text-[9px] bg-slate-100 text-slate-500 px-1.5 py-0.5 rounded-md font-medium">+{{ $asset->tags->count() - 2 }}</span>
                              @endif
                          </div>
                      @endif
                  </div>

                 <!-- Aksi -->
                 <div class="px-3 py-2.5 border-t border-gray-100 bg-gray-50/50 flex justify-between items-center" onclick="event.stopPropagation()">
                     <div class="flex items-center gap-2">
                         <a href="{{ route('assets.show', $asset) }}" class="text-[10px] font-semibold text-slate-600 hover:text-blue-600 transition">Detail</a>
                         <a href="{{ route('assets.download', $asset) }}" class="bg-blue-600 text-white hover:bg-blue-700 text-[10px] font-bold px-2.5 py-1 rounded-md transition shadow-sm">Download</a>
                     </div>

                     @if(auth()->user()->role === 'admin')
                         <button wire:click="deleteAsset({{ $asset->id }})" wire:confirm="Hapus aset ini secara permanen?" class="text-red-500 hover:text-red-700 text-[10px] font-semibold transition">
                             Hapus
                         </button>
                     @endif
                 </div>
             </div>
        @empty
            <div class="col-span-full bg-white p-12 text-center rounded-xl border border-dashed border-gray-300">
                <p class="text-gray-400 font-semibold">Tidak ada aset digital yang ditemukan.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $assets->links() }}
    </div>

    <!-- Modal Upload -->
    @if(in_array(auth()->user()->role, ['admin', 'super_admin'], true))
        <div x-show="uploadModal" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4" @keydown.escape.window="uploadModal = false" @click.self="uploadModal = false">
             <div class="max-h-[calc(100vh-2rem)] w-full max-w-5xl overflow-y-auto rounded-2xl bg-white p-5 shadow-2xl sm:p-6 scrollbar-thin" role="dialog" aria-modal="true" aria-labelledby="gallery-upload-title">
                
                <div class="mb-4 flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-blue-600 font-sans">Galeri Aset</p>
                        <h2 id="gallery-upload-title" class="mt-1 text-2xl font-black text-slate-900">Upload Aset Baru</h2>
                        <p class="mt-1 text-xs text-slate-500">Unggah file dokumentasi atau desain mentah Ponpes.</p>
                    </div>
                    <button type="button" @click="uploadModal = false" class="rounded-lg p-2 text-xl text-slate-400 hover:bg-slate-100" aria-label="Tutup modal">&times;</button>
                </div>

                <!-- Tab Switcher -->
                <div class="mb-5 flex border-b border-slate-100 text-sm">
                    <button type="button" wire:click="toggleUploadTab(false)" class="px-4 py-2 font-bold border-b-2 transition {{ !$isBulkUpload ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-400 hover:text-slate-600' }}">Satu File</button>
                    <button type="button" wire:click="toggleUploadTab(true)" class="px-4 py-2 font-bold border-b-2 transition {{ $isBulkUpload ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-400 hover:text-slate-600' }}">Bulk Upload (Banyak File)</button>
                </div>

                @if(!$isBulkUpload)
                    <!-- Form Single Upload -->
                    <form wire:submit="saveUpload" class="space-y-4">
                        <div class="grid gap-4 md:grid-cols-2">
                            <div>
                                <label for="gallery-upload-title-input" class="mb-2 block text-sm font-semibold text-slate-700">Judul aset</label>
                                <input id="gallery-upload-title-input" type="text" wire:model="uploadTitle" placeholder="Contoh: Poster Kajian Ramadhan 2026" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">
                                @error('uploadTitle')<span class="mt-2 block text-xs text-red-600">{{ $message }}</span>@enderror
                            </div>
                            <div>
                                <div class="mb-2 flex items-center justify-between gap-3">
                                    <label for="gallery-upload-category" class="block text-sm font-semibold text-slate-700">Kategori</label>
                                    <button type="button" wire:click="openCategoryModal" class="text-xs font-bold text-blue-600 hover:text-blue-800">+ Buat kategori</button>
                                </div>
                                <select id="gallery-upload-category" wire:model="uploadCategoryId" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">
                                    <option value="">Pilih kategori</option>
                                    @foreach($uploadCategories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                @error('uploadCategoryId')<span class="mt-2 block text-xs text-red-600">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div>
                            <label for="gallery-upload-description" class="mb-2 block text-sm font-semibold text-slate-700">Deskripsi <span class="font-normal text-slate-400">(opsional)</span></label>
                            <textarea id="gallery-upload-description" wire:model="uploadDescription" rows="3" placeholder="Jelaskan konteks atau penggunaan aset" class="w-full resize-none rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10"></textarea>
                        </div>
                        <div class="grid gap-4 md:grid-cols-2">
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">File aset</label>
                                <label class="flex min-h-32 cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-blue-200 bg-blue-50/50 px-5 text-center transition hover:border-blue-400 hover:bg-blue-50">
                                    <svg class="mb-2 h-8 w-8 text-blue-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M12 16V4m0 0L8 8m4-4 4 4M5 14v4a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-4" /></svg>
                                    <span class="text-sm font-bold text-slate-700">Pilih file dari perangkat</span>
                                    <span class="mt-1 text-xs text-slate-500">JPG, PNG, PDF, PSD, CDR, ZIP, DOC hingga 100 MB</span>
                                    <input type="file" wire:model="uploadFile" class="hidden" accept=".jpg,.jpeg,.png,.webp,.gif,.pdf,.psd,.cdr,.zip,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.mp4">
                                </label>
                                <div wire:loading wire:target="uploadFile" class="mt-2 text-xs font-medium text-blue-600">Memproses file...</div>
                                @if($uploadFile)
                                    <div class="mt-3 overflow-hidden rounded-xl border border-blue-100 bg-slate-50">
                                        <div class="flex items-center justify-between gap-3 border-b border-blue-100 px-4 py-2.5 text-xs">
                                            <span class="font-bold uppercase tracking-wider text-blue-700">Preview file</span>
                                            <button type="button" wire:click="removeUploadFile" class="font-bold text-red-600 hover:text-red-800">Hapus</button>
                                        </div>
                                        @if(in_array(strtolower(pathinfo($uploadFile->getClientOriginalName(), PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp', 'gif'], true))
                                            <div class="flex h-36 items-center justify-center bg-white p-2">
                                                <img src="{{ $uploadFile->temporaryUrl() }}" alt="Preview" class="h-full max-w-full rounded-lg object-contain">
                                            </div>
                                        @else
                                            <div class="flex items-center gap-3 px-4 py-5">
                                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-xs font-black uppercase text-blue-700">{{ pathinfo($uploadFile->getClientOriginalName(), PATHINFO_EXTENSION) ?: 'file' }}</span>
                                                <div class="min-w-0">
                                                    <p class="truncate text-sm font-bold text-slate-700">{{ $uploadFile->getClientOriginalName() }}</p>
                                                    <p class="mt-1 text-xs text-slate-400">{{ number_format($uploadFile->getSize() / 1024, 1) }} KB</p>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                                @error('uploadFile')<span class="mt-2 block text-xs text-red-600">{{ $message }}</span>@enderror
                            </div>
                            <div>
                                <div class="mb-2 flex items-center justify-between">
                                    <p class="text-sm font-semibold text-slate-700">Tag <span class="font-normal text-slate-400">(opsional)</span></p>
                                    <button type="button" wire:click="openTagModal" class="text-xs font-bold text-blue-600 hover:text-blue-800">+ Buat tag</button>
                                </div>
                                <div class="grid max-h-32 gap-2 overflow-y-auto rounded-xl border border-slate-200 p-3 sm:grid-cols-2">
                                    @forelse($uploadTags as $tag)
                                        <label class="flex cursor-pointer items-center gap-3 rounded-lg px-2 py-1.5 text-sm text-slate-600 hover:bg-slate-50">
                                            <input type="checkbox" wire:model="uploadTagIds" value="{{ $tag->id }}" class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                            <span>#{{ $tag->name }}</span>
                                        </label>
                                    @empty
                                        <p class="text-xs text-slate-400">Belum ada tag.</p>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-end gap-3 border-t border-slate-100 pt-5">
                            <button type="button" @click="uploadModal = false" class="rounded-xl bg-slate-100 px-4 py-3 text-sm font-bold text-slate-600 hover:bg-slate-200">Batal</button>
                            <button type="submit" wire:loading.attr="disabled" wire:target="saveUpload,uploadFile" class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-blue-600/20 hover:bg-blue-700 disabled:cursor-wait disabled:opacity-60">
                                <span wire:loading.remove wire:target="saveUpload">Upload & tampilkan</span>
                                <span wire:loading wire:target="saveUpload">Mengunggah...</span>
                            </button>
                        </div>
                    </form>
                @else
                    <!-- Form Bulk Upload (Multiple Files) -->
                    <form wire:submit="saveBulkUpload" class="space-y-4">
                        <div class="grid gap-4 md:grid-cols-2">
                            <div>
                                <div class="mb-2 flex items-center justify-between gap-3">
                                    <label for="bulk-upload-category" class="block text-sm font-semibold text-slate-700">Kategori Massal</label>
                                    <button type="button" wire:click="openCategoryModal" class="text-xs font-bold text-blue-600 hover:text-blue-800">+ Buat kategori</button>
                                </div>
                                <select id="bulk-upload-category" wire:model="uploadCategoryId" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">
                                    <option value="">Pilih kategori</option>
                                    @foreach($uploadCategories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                @error('uploadCategoryId')<span class="mt-2 block text-xs text-red-600">{{ $message }}</span>@enderror
                            </div>
                            <div>
                                <div class="mb-2 flex items-center justify-between">
                                    <p class="text-sm font-semibold text-slate-700">Tag Massal <span class="font-normal text-slate-400">(opsional)</span></p>
                                    <button type="button" wire:click="openTagModal" class="text-xs font-bold text-blue-600 hover:text-blue-800">+ Buat tag</button>
                                </div>
                                <div class="grid max-h-32 gap-2 overflow-y-auto rounded-xl border border-slate-200 p-3 sm:grid-cols-2">
                                    @forelse($uploadTags as $tag)
                                        <label class="flex cursor-pointer items-center gap-3 rounded-lg px-2 py-1.5 text-sm text-slate-600 hover:bg-slate-50">
                                            <input type="checkbox" wire:model="uploadTagIds" value="{{ $tag->id }}" class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                            <span>#{{ $tag->name }}</span>
                                        </label>
                                    @empty
                                        <p class="text-xs text-slate-400">Belum ada tag.</p>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                        <div>
                            <label for="bulk-upload-description" class="mb-2 block text-sm font-semibold text-slate-700">Deskripsi Massal <span class="font-normal text-slate-400">(opsional, berlaku untuk semua berkas)</span></label>
                            <textarea id="bulk-upload-description" wire:model="uploadDescription" rows="2" placeholder="Tulis deskripsi umum yang relevan untuk file-file ini" class="w-full resize-none rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10"></textarea>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Pilih Berkas-berkas</label>
                                 <label x-data="{ uploading: false }" x-on:livewire-upload-start="uploading = true" x-on:livewire-upload-finish="uploading = false" x-on:livewire-upload-error="uploading = false" class="relative flex min-h-36 cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-blue-200 bg-blue-50/50 px-5 text-center transition hover:border-blue-400 hover:bg-blue-50">
                                    <div x-show="!uploading">
                                        <svg class="mb-2 h-8 w-8 text-blue-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M12 16V4m0 0L8 8m4-4 4 4M5 14v4a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-4" /></svg>
                                        <span class="text-sm font-bold text-slate-700">Pilih file-file</span>
                                        <span class="mt-1 text-xs text-slate-500">JPG, PNG, PDF, PSD, CDR, ZIP, DOC · maks. 100 MB total</span>
                                    </div>
                                    <div x-show="uploading" class="flex flex-col items-center justify-center gap-2">
                                        <svg class="h-8 w-8 animate-spin text-blue-600" viewBox="0 0 24 24" fill="none">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                        </svg>
                                        <span class="text-sm font-bold text-blue-600">Memuat file...</span>
                                    </div>
                                    <input type="file" multiple wire:model="bulkFiles" class="hidden" accept=".jpg,.jpeg,.png,.webp,.gif,.pdf,.psd,cdr,.zip,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.mp4">
                                </label>
                                <div wire:loading wire:target="bulkFiles" class="mt-2 flex items-center gap-2 text-xs font-medium text-blue-600">
                                    <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                    </svg>
                                    <span>Memproses berkas...</span>
                                </div>
                                @error('bulkFiles')<span class="mt-2 block text-xs text-red-600">{{ $message }}</span>@enderror
                                @error('bulkFiles.*')<span class="mt-2 block text-xs text-red-600">{{ $message }}</span>@enderror
                            </div>
                            @if(!empty($bulkFiles))
                                <div class="border border-blue-100 rounded-xl bg-slate-50 p-3 overflow-y-auto max-h-52 scrollbar-thin">
                                    <p class="text-xs font-bold text-blue-700 mb-2 uppercase tracking-wider">Berkas Terpilih ({{ count($bulkFiles) }})</p>
                                    <div class="space-y-2">
                                        @foreach($bulkFiles as $index => $file)
                                            <div class="flex items-center justify-between bg-white px-3 py-2 rounded-lg border border-slate-100 text-xs">
                                                <span class="truncate font-bold text-slate-700 max-w-[70%]">{{ $file->getClientOriginalName() }}</span>
                                                <div class="flex items-center gap-2">
                                                    <span class="text-slate-400">{{ number_format($file->getSize() / 1024, 1) }} KB</span>
                                                    <button type="button" wire:click="removeBulkFile({{ $index }})" class="text-red-500 hover:text-red-700 font-bold">&times;</button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="flex justify-end gap-3 border-t border-slate-100 pt-5 sticky bottom-0 bg-white pb-2 -mx-6 px-6">
                            <button type="button" @click="uploadModal = false" class="rounded-xl bg-slate-100 px-4 py-3 text-sm font-bold text-slate-600 hover:bg-slate-200">Batal</button>
                            <button type="submit" wire:loading.attr="disabled" wire:target="saveBulkUpload,bulkFiles" class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-blue-600/20 hover:bg-blue-700 disabled:cursor-wait disabled:opacity-60">
                                <span wire:loading.remove wire:target="saveBulkUpload">Mulai Unggah Massal</span>
                                <span wire:loading wire:target="saveBulkUpload">Mengunggah...</span>
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    @endif

    <!-- Modal Bulk Edit (Kategori/Tag Massal) -->
    @if($bulkEditModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4" wire:click="closeBulkEditModal">
        <div wire:click.stop class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl" role="dialog" aria-modal="true" aria-labelledby="bulk-edit-modal-title">
            <div class="mb-5 flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-blue-600">Aksi Massal</p>
                    <h2 id="bulk-edit-modal-title" class="mt-1 text-xl font-black text-slate-900 font-sans">Ubah Kategori & Tag Massal</h2>
                    <p class="text-xs text-slate-400">Memperbarui {{ count($selectedAssetIds) }} aset terpilih sekaligus.</p>
                </div>
                <button type="button" wire:click="closeBulkEditModal" class="rounded-lg p-2 text-xl text-slate-400 hover:bg-slate-100" aria-label="Tutup modal">&times;</button>
            </div>
            <form wire:submit="saveBulkEdit" class="space-y-4">
                <div>
                    <label for="bulk-category" class="mb-2 block text-sm font-semibold text-slate-700">Kategori Baru</label>
                    <select id="bulk-category" wire:model="bulkCategoryId" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">
                        <option value="">Pilih kategori baru</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('bulkCategoryId')<span class="mt-2 block text-xs text-red-600">{{ $message }}</span>@enderror
                </div>
                <div>
                    <p class="mb-2 text-sm font-semibold text-slate-700">Tag Baru <span class="font-normal text-slate-400">(opsional, mensinkronisasi tag terpilih)</span></p>
                    <div class="grid max-h-32 gap-2 overflow-y-auto rounded-xl border border-slate-200 p-3 sm:grid-cols-2">
                        @foreach($uploadTags as $tag)
                            <label class="flex cursor-pointer items-center gap-3 rounded-lg px-2 py-1.5 text-sm text-slate-600 hover:bg-slate-50">
                                <input type="checkbox" wire:model="bulkTagIds" value="{{ $tag->id }}" class="h-4.5 w-4.5 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                <span>#{{ $tag->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <div class="flex justify-end gap-3 border-t border-slate-100 pt-5">
                    <button type="button" wire:click="closeBulkEditModal" class="rounded-xl bg-slate-100 px-4 py-3 text-sm font-bold text-slate-600 hover:bg-slate-200 font-sans">Batal</button>
                    <button type="submit" class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-blue-600/20 hover:bg-blue-700 font-sans">Simpan & Perbarui</button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- Inline Categories/Tags Creator Modals (Single/Bulk Forms triggers) -->
    @if(in_array(auth()->user()->role, ['admin', 'super_admin'], true))
        @if($categoryModal)
        <div class="fixed inset-0 flex items-center justify-center bg-slate-950/70 p-4" style="z-index: 70" wire:click="closeCategoryModal">
            <div wire:click.stop class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl" role="dialog" aria-modal="true" aria-labelledby="gallery-category-title">
                <div class="mb-5 flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-blue-600">Pengaturan</p>
                        <h2 id="gallery-category-title" class="mt-1 text-xl font-black text-slate-900">Buat Kategori Baru</h2>
                    </div>
                    <button type="button" wire:click="closeCategoryModal" class="rounded-lg p-2 text-xl text-slate-400 hover:bg-slate-100" aria-label="Tutup modal">&times;</button>
                </div>
                <form wire:submit="createCategory" class="space-y-4">
                    <div>
                        <label for="custom-category-name" class="mb-2 block text-sm font-semibold text-slate-700">Nama kategori</label>
                        <input id="custom-category-name" type="text" wire:model="customCategoryName" placeholder="Contoh: Dokumentasi Kegiatan" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">
                        @error('customCategoryName')<span class="mt-2 block text-xs text-red-600">{{ $message }}</span>@enderror
                    </div>
                    <div>
                        <label for="custom-category-description" class="mb-2 block text-sm font-semibold text-slate-700">Deskripsi <span class="font-normal text-slate-400">(opsional)</span></label>
                        <textarea id="custom-category-description" wire:model="customCategoryDescription" rows="3" placeholder="Jelaskan kategori ini" class="w-full resize-none rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10"></textarea>
                    </div>
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" wire:click="closeCategoryModal" class="rounded-xl bg-slate-100 px-4 py-3 text-sm font-bold text-slate-600 hover:bg-slate-200">Batal</button>
                        <button type="submit" wire:loading.attr="disabled" wire:target="createCategory" class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-bold text-white hover:bg-blue-700 disabled:opacity-60">
                            <span wire:loading.remove wire:target="createCategory">Simpan & pilih</span>
                            <span wire:loading wire:target="createCategory">Menyimpan...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif

        @if($tagModal)
        <div class="fixed inset-0 flex items-center justify-center bg-slate-950/70 p-4" style="z-index: 70" wire:click="closeTagModal">
            <div wire:click.stop class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl" role="dialog" aria-modal="true" aria-labelledby="gallery-tag-title">
                <div class="mb-5 flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-indigo-600">Pengaturan</p>
                        <h2 id="gallery-tag-title" class="mt-1 text-xl font-black text-slate-900">Buat Tag Baru</h2>
                    </div>
                    <button type="button" wire:click="closeTagModal" class="rounded-lg p-2 text-xl text-slate-400 hover:bg-slate-100" aria-label="Tutup modal">&times;</button>
                </div>
                <form wire:submit="createTag" class="space-y-4">
                    <div>
                        <label for="custom-tag-name" class="mb-2 block text-sm font-semibold text-slate-700">Nama tag</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-slate-400">#</span>
                            <input id="custom-tag-name" type="text" wire:model="customTagName" placeholder="Contoh: Ramadhan 2026" class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-8 pr-4 text-sm outline-none focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10">
                        </div>
                        @error('customTagName')<span class="mt-2 block text-xs text-red-600">{{ $message }}</span>@enderror
                    </div>
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" wire:click="closeTagModal" class="rounded-xl bg-slate-100 px-4 py-3 text-sm font-bold text-slate-600 hover:bg-slate-200">Batal</button>
                        <button type="submit" wire:loading.attr="disabled" wire:target="createTag" class="rounded-xl bg-indigo-600 px-5 py-3 text-sm font-bold text-white hover:bg-indigo-700 disabled:opacity-60">
                            <span wire:loading.remove wire:target="createTag">Simpan & pilih</span>
                            <span wire:loading wire:target="createTag">Menyimpan...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif
    @endif
</div>
