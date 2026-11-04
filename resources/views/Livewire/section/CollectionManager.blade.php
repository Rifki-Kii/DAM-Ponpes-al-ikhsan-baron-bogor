<div class="mx-auto max-w-7xl">
    @if(session()->has('success'))
        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">{{ session('success') }}</div>
    @endif
    @if(session()->has('error'))
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">{{ session('error') }}</div>
    @endif

    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="text-sm font-semibold text-emerald-600">Folder & Album</p>
            <h2 class="mt-1 text-3xl font-black tracking-tight text-slate-900">Koleksi Aset</h2>
            <p class="mt-2 text-sm text-slate-500">Kelompokkan aset digital berdasarkan kegiatan atau kepanitiaan Ponpes.</p>
        </div>
        <button type="button" wire:click="openCreateModal" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-700">
            <span class="text-xl leading-none">+</span> Buat Koleksi
        </button>
    </div>

    <!-- Grid Koleksi -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($collections as $collection)
            <div wire:key="collection-{{ $collection->id }}" class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm hover:shadow-md hover:border-emerald-200 transition-all cursor-pointer flex flex-col justify-between group" wire:click="viewCollection({{ $collection->id }})">
                <div>
                    <div class="flex items-center justify-between gap-3">
                        <!-- Ikon Folder Premium -->
                        <span class="text-3xl group-hover:scale-110 transition-transform">📁</span>
                        @if($collection->is_public)
                            <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded shadow-sm">Publik</span>
                        @else
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 bg-slate-50 px-2 py-0.5 rounded shadow-sm">Internal</span>
                        @endif
                    </div>
                    
                    <h3 class="mt-4 font-black text-slate-800 text-lg line-clamp-1 group-hover:text-emerald-600 transition-colors">{{ $collection->name }}</h3>
                    <p class="mt-2 text-xs text-slate-400 line-clamp-2 leading-relaxed">{{ $collection->description ?: 'Tidak ada deskripsi untuk koleksi ini.' }}</p>
                    
                    <div class="mt-5 border-t border-slate-100 pt-4 flex items-center justify-between text-xs text-slate-400 font-medium">
                        <span>Pemilik: <strong class="text-slate-700 font-bold">{{ $collection->user->name ?? 'Sistem' }}</strong></span>
                        <span class="bg-emerald-100 text-emerald-700 px-2.5 py-1 rounded-full font-bold">{{ $collection->assets->count() }} Aset</span>
                    </div>
                </div>

                <div class="mt-6 border-t border-slate-100 pt-4 flex items-center justify-between" @click.stop>
                    <div class="flex items-center gap-3">
                        <button type="button" wire:click="openShareModal({{ $collection->id }})" class="inline-flex items-center gap-1 text-xs font-bold text-blue-600 hover:text-blue-800 transition">
                            <span>🔗</span> Bagikan
                        </button>
                        @if(auth()->user()->role === 'admin' || $collection->user_id === auth()->id())
                            <button type="button" wire:click="edit({{ $collection->id }})" class="text-xs font-bold text-slate-600 hover:text-slate-800 transition">Edit</button>
                            <button type="button" wire:click="delete({{ $collection->id }})" wire:confirm="Hapus koleksi ini? (Aset di dalamnya tidak akan terhapus)" class="text-xs font-bold text-red-500 hover:text-red-700 transition">Hapus</button>
                        @endif
                    </div>

                    <!-- Direct ZIP download link for the entire collection -->
                    <a href="{{ route('assets.bulk-download', ['ids' => implode(',', $collection->assets->pluck('id')->toArray())]) }}" class="text-xs font-bold bg-emerald-50 hover:bg-emerald-100 text-emerald-700 px-3 py-1.5 rounded-lg transition {{ $collection->assets->isEmpty() ? 'opacity-50 pointer-events-none' : '' }}">
                        Download ZIP
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white p-12 text-center rounded-2xl border border-dashed border-gray-300">
                <p class="text-gray-400 font-semibold">Belum ada koleksi berkas. Mulai dengan membuat koleksi baru.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $collections->links() }}
    </div>

    <!-- Modal Form (Tambah/Edit) -->
    @if($showFormModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4" wire:click="$set('showFormModal', false)">
        <div wire:click.stop class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl" role="dialog" aria-modal="true" aria-labelledby="form-modal-title">
            <div class="mb-5 flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-emerald-600">Kelola Koleksi</p>
                    <h2 id="form-modal-title" class="mt-1 text-xl font-black text-slate-900 font-sans">{{ $isEdit ? 'Perbarui Koleksi' : 'Buat Koleksi Baru' }}</h2>
                    <p class="text-xs text-slate-400">Folder dinamis untuk mengelompokkan berkas panitia.</p>
                </div>
                <button type="button" wire:click="$set('showFormModal', false)" class="rounded-lg p-2 text-xl text-slate-400 hover:bg-slate-100">&times;</button>
            </div>
            
            <form wire:submit="{{ $isEdit ? 'update' : 'store' }}" class="space-y-4">
                <div>
                    <label for="collection-name" class="mb-2 block text-sm font-semibold text-slate-700">Nama Koleksi</label>
                    <input id="collection-name" type="text" wire:model="name" placeholder="Contoh: PPDB 2026 atau Haflah Akhirussanah" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10">
                    @error('name')<span class="mt-2 block text-xs text-red-600">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label for="collection-desc" class="mb-2 block text-sm font-semibold text-slate-700">Deskripsi <span class="font-normal text-slate-400">(opsional)</span></label>
                    <textarea id="collection-desc" wire:model="description" rows="3" placeholder="Jelaskan tujuan atau acara koleksi ini" class="w-full resize-none rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"></textarea>
                    @error('description')<span class="mt-2 block text-xs text-red-600">{{ $message }}</span>@enderror
                </div>
                
                <div class="flex items-center gap-3 bg-slate-50 p-3 rounded-xl border border-slate-100">
                    <input type="checkbox" id="collection-public" wire:model="is_public" class="h-4.5 w-4.5 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500 cursor-pointer">
                    <div>
                        <label for="collection-public" class="text-sm font-bold text-slate-700 cursor-pointer select-none">Jadikan Publik</label>
                        <p class="text-[10px] text-slate-400 leading-normal">Koleksi ini dapat diakses oleh tamu luar tanpa login.</p>
                    </div>
                </div>

                <div class="flex justify-end gap-3 border-t border-slate-100 pt-4">
                    <button type="button" wire:click="$set('showFormModal', false)" class="rounded-xl bg-slate-100 px-4 py-3 text-sm font-bold text-slate-600 hover:bg-slate-200">Batal</button>
                    <button type="submit" class="rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-700 shadow-lg shadow-emerald-600/20">
                        {{ $isEdit ? 'Simpan Perubahan' : 'Buat Koleksi' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- Modal Share Link untuk Koleksi -->
    @if($shareModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4" wire:click="$set('shareModal', false)">
        <div wire:click.stop class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl" role="dialog" aria-modal="true" aria-labelledby="share-modal-title">
            <div class="mb-5 flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-emerald-600">Bagikan Koleksi</p>
                    <h2 id="share-modal-title" class="mt-1 text-xl font-black text-slate-900 font-sans">Buat Tautan Publik Album</h2>
                </div>
                <button type="button" wire:click="$set('shareModal', false)" class="rounded-lg p-2 text-xl text-slate-400 hover:bg-slate-100">&times;</button>
            </div>
            
            <div class="space-y-4">
                <div>
                    <label for="shareDuration" class="mb-1 block text-xs font-bold text-slate-500 uppercase">Masa Berlaku Link</label>
                    <select id="shareDuration" wire:model="shareDuration" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:bg-white">
                        <option value="1">1 Hari</option>
                        <option value="7">7 Hari</option>
                        <option value="30">30 Hari</option>
                        <option value="never">Selamanya</option>
                    </select>
                </div>
                <div>
                    <label for="sharePassword" class="mb-1 block text-xs font-bold text-slate-500 uppercase">Kata Sandi Akses <span class="font-normal text-slate-400">(opsional)</span></label>
                    <input id="sharePassword" type="password" wire:model="sharePassword" placeholder="Biarkan kosong jika tanpa sandi" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:bg-white">
                </div>

                <div class="pt-2">
                    <button type="button" wire:click="generateShareLink" class="w-full rounded-xl bg-emerald-600 py-3 text-sm font-bold text-white hover:bg-emerald-700 transition">Buat Tautan Publik</button>
                </div>

                @if($generatedShareUrl)
                    <div class="mt-4 border border-emerald-100 rounded-xl bg-emerald-50/50 p-4">
                        <p class="text-xs font-bold text-emerald-700 uppercase tracking-wider mb-2">Tautan Publik Koleksi Berhasil Dibuat</p>
                        <div class="flex items-center gap-2">
                            <input type="text" readonly value="{{ $generatedShareUrl }}" class="flex-1 rounded-lg border border-emerald-200 bg-white px-3 py-2 text-xs text-slate-600 outline-none" id="shareUrlInput">
                            <button type="button" onclick="navigator.clipboard.writeText('{{ $generatedShareUrl }}').then(() => alert('Tautan disalin ke clipboard!'))" class="rounded-lg bg-emerald-600 px-3 py-2 text-xs font-bold text-white hover:bg-emerald-700">Salin</button>
                        </div>
                        <p class="text-[10px] text-slate-400 mt-2">Bagi tautan ini dengan orang luar. Mereka dapat mengunduh seluruh isi koleksi (format ZIP) secara langsung.</p>
                    </div>
     @endif
     @endif

     <!-- Modal View Aset dalam Koleksi -->
     @if($viewModal && $viewingCollection)
     <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4" wire:click="closeViewModal">
         <div wire:click.stop class="w-full max-w-3xl max-h-[85vh] flex flex-col rounded-2xl bg-white shadow-2xl" role="dialog" aria-modal="true" aria-labelledby="view-modal-title">
             <div class="flex items-start justify-between gap-4 p-6 border-b border-slate-100">
                 <div class="flex items-center gap-3">
                     <span class="text-3xl">📁</span>
                     <div>
                         <p class="text-xs font-bold uppercase tracking-wider text-emerald-600">Koleksi Aset</p>
                         <h2 id="view-modal-title" class="mt-0.5 text-xl font-black text-slate-900">{{ $viewingCollection->name }}</h2>
                         <p class="text-xs text-slate-400 mt-0.5">{{ $viewingCollection->assets->count() }} aset dalam koleksi ini</p>
                     </div>
                 </div>
                 <button type="button" wire:click="closeViewModal" class="rounded-lg p-2 text-xl text-slate-400 hover:bg-slate-100">&times;</button>
             </div>

             <div class="flex-1 overflow-y-auto p-6">
                 @if($viewingCollection->description)
                     <p class="text-sm text-slate-500 mb-4">{{ $viewingCollection->description }}</p>
                 @endif

                 @forelse($viewingCollection->assets as $asset)
                     <div wire:key="view-asset-{{ $asset->id }}" class="flex items-center gap-4 p-3 rounded-xl border border-slate-100 hover:bg-slate-50 transition mb-2">
                         <div class="h-12 w-12 rounded-lg bg-slate-100 flex items-center justify-center overflow-hidden shrink-0">
                             @if($asset->thumbnail_path)
                                 <img src="{{ asset('storage/' . $asset->thumbnail_path) }}" alt="{{ $asset->title }}" class="w-full h-full object-cover">
                             @else
                                 <span class="text-lg">📄</span>
                             @endif
                         </div>
                         <div class="flex-1 min-w-0">
                             <a href="{{ route('assets.show', $asset) }}" class="text-sm font-bold text-slate-800 hover:text-emerald-600 truncate block">{{ $asset->title }}</a>
                             <p class="text-xs text-slate-400 mt-0.5">{{ $asset->category->name ?? 'Uncategorized' }} · {{ strtoupper($asset->file_type) }} · {{ number_format($asset->file_size) }} KB</p>
                         </div>
                         <div class="flex items-center gap-2 shrink-0">
                             <a href="{{ route('assets.download', $asset) }}" class="text-xs font-bold bg-emerald-50 hover:bg-emerald-100 text-emerald-700 px-3 py-1.5 rounded-lg transition">Download</a>
                         </div>
                     </div>
                 @empty
                     <div class="text-center py-12">
                         <p class="text-4xl mb-3">📂</p>
                         <p class="text-sm text-slate-400 font-medium">Belum ada aset dalam koleksi ini.</p>
                     </div>
                 @endforelse
             </div>

             <div class="p-4 border-t border-slate-100 flex justify-end">
                 <button type="button" wire:click="closeViewModal" class="rounded-xl bg-slate-100 px-4 py-2 text-sm font-bold text-slate-600 hover:bg-slate-200 transition">Tutup</button>
             </div>
         </div>
     </div>
     @endif
 </div>
