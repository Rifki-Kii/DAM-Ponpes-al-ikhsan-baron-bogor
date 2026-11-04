<div x-data="{ categoryModal: false, tagModal: false }" @close-upload-modal.window="if ($event.detail.modal === 'category') categoryModal = false; if ($event.detail.modal === 'tag') tagModal = false" class="mx-auto max-w-4xl">
    <div class="mb-8">
        <p class="text-sm font-semibold text-blue-600">Aset Digital</p>
        <h2 class="mt-1 text-3xl font-black tracking-tight text-slate-900">Upload aset baru</h2>
        <p class="mt-2 text-sm text-slate-500">Tambahkan media Ponpes dengan metadata yang mudah dicari kembali.</p>
    </div>

    @if (session()->has('success'))
        <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">{{ session('success') }}</div>
    @endif

    <form wire:submit="saveAsset" class="space-y-6">
        <div class="grid gap-6 lg:grid-cols-[1.1fr_0.9fr]">
            <section class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div>
                    <label for="title" class="mb-2 block text-sm font-semibold text-slate-700">Judul aset</label>
                    <input id="title" type="text" wire:model="title" placeholder="Contoh: Poster Kajian Ramadhan 2026" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 @error('title') border-red-400 @enderror">
                    @error('title') <span class="mt-2 block text-xs text-red-600">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">Deskripsi <span class="font-normal text-slate-400">(opsional)</span></label>
                    <textarea id="description" wire:model="description" rows="5" placeholder="Jelaskan penggunaan atau konteks aset ini" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 @error('description') border-red-400 @enderror"></textarea>
                    @error('description') <span class="mt-2 block text-xs text-red-600">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="categoryId" class="mb-2 block text-sm font-semibold text-slate-700">Kategori</label>
                    <div class="flex gap-2">
                        <select id="categoryId" wire:model="categoryId" class="min-w-0 flex-1 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 @error('categoryId') border-red-400 @enderror">
                            <option value="">Pilih kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <button type="button" @click="categoryModal = true" class="shrink-0 rounded-xl bg-blue-50 px-3 py-2 text-xs font-bold text-blue-700 transition hover:bg-blue-100" title="Buat kategori baru">+ Baru</button>
                    </div>
                    @error('categoryId') <span class="mt-2 block text-xs text-red-600">{{ $message }}</span> @enderror
                </div>
            </section>

            <section class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">File aset</label>
                    <label class="flex min-h-48 cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-blue-200 bg-blue-50/50 px-5 text-center transition hover:border-blue-400 hover:bg-blue-50">
                        <svg class="mb-3 h-9 w-9 text-blue-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M12 16V4m0 0L8 8m4-4 4 4M5 14v4a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-4" /></svg>
                        <span class="text-sm font-bold text-slate-700">Pilih file dari perangkat</span>
                        <span class="mt-1 text-xs text-slate-500">Maksimal 50 MB</span>
                        <input type="file" wire:model="file" class="hidden" accept=".jpg,.jpeg,.png,.webp,.gif,.pdf,.psd,.cdr,.zip,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.mp4">
                    </label>
                    <div wire:loading wire:target="file" class="mt-3 text-xs font-medium text-blue-600">Mengunggah file sementara...</div>
                    @if($file)
                        <div class="mt-3 flex items-center justify-between gap-3 rounded-xl bg-slate-50 px-3 py-2 text-xs">
                            <span class="truncate font-medium text-slate-700">{{ $file->getClientOriginalName() }}</span>
                            <button type="button" wire:click="removeFile" class="shrink-0 font-bold text-red-600 hover:text-red-800">Hapus</button>
                        </div>
                    @endif
                    @error('file') <span class="mt-2 block text-xs text-red-600">{{ $message }}</span> @enderror
                </div>

                <div>
                    <div class="mb-2 flex items-center justify-between gap-3"><p class="text-sm font-semibold text-slate-700">Tag <span class="font-normal text-slate-400">(opsional)</span></p><button type="button" @click="tagModal = true" class="text-xs font-bold text-blue-600 hover:text-blue-800">+ Buat tag</button></div>
                    <div class="max-h-44 space-y-2 overflow-y-auto rounded-xl border border-slate-200 p-3">
                        @forelse($tags as $tag)
                            <label class="flex cursor-pointer items-center gap-3 text-sm text-slate-600">
                                <input type="checkbox" wire:model="tagIds" value="{{ $tag->id }}" class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                <span>#{{ $tag->name }}</span>
                            </label>
                        @empty
                            <p class="text-xs text-slate-400">Belum ada tag.</p>
                        @endforelse
                    </div>
                </div>
            </section>
        </div>

        <div class="flex justify-end">
            <button type="submit" wire:loading.attr="disabled" wire:target="saveAsset,file" class="rounded-xl bg-blue-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 disabled:cursor-wait disabled:opacity-60">
                <span wire:loading.remove wire:target="saveAsset">Simpan aset</span>
                <span wire:loading wire:target="saveAsset">Menyimpan...</span>
            </button>
        </div>
    </form>

    <div x-show="categoryModal" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4" @keydown.escape.window="categoryModal = false" @click.self="categoryModal = false">
        <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl" role="dialog" aria-modal="true" aria-labelledby="upload-category-title">
            <div class="mb-6 flex items-start justify-between gap-4"><div><p class="text-xs font-bold uppercase tracking-wider text-blue-600">Upload aset</p><h2 id="upload-category-title" class="mt-1 text-xl font-black text-slate-900">Buat kategori baru</h2><p class="mt-1 text-sm text-slate-500">Kategori ini langsung dipilih untuk aset yang sedang diunggah.</p></div><button type="button" @click="categoryModal = false" class="rounded-lg p-2 text-slate-400 hover:bg-slate-100" aria-label="Tutup modal">×</button></div>
            <form wire:submit="createCategory" class="space-y-5"><div><label for="custom-category-name" class="mb-2 block text-sm font-semibold text-slate-700">Nama kategori</label><input id="custom-category-name" type="text" wire:model="customCategoryName" placeholder="Contoh: Program Tahunan" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">@error('customCategoryName')<span class="mt-2 block text-xs text-red-600">{{ $message }}</span>@enderror</div><div><label for="custom-category-description" class="mb-2 block text-sm font-semibold text-slate-700">Deskripsi <span class="font-normal text-slate-400">(opsional)</span></label><textarea id="custom-category-description" wire:model="customCategoryDescription" rows="3" placeholder="Jelaskan isi kategori" class="w-full resize-none rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10"></textarea>@error('customCategoryDescription')<span class="mt-2 block text-xs text-red-600">{{ $message }}</span>@enderror</div><div class="flex justify-end gap-3"><button type="button" @click="categoryModal = false" class="rounded-xl bg-slate-100 px-4 py-3 text-sm font-bold text-slate-600 hover:bg-slate-200">Batal</button><button type="submit" wire:loading.attr="disabled" wire:target="createCategory" class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-bold text-white hover:bg-blue-700 disabled:opacity-60"><span wire:loading.remove wire:target="createCategory">Simpan & pilih</span><span wire:loading wire:target="createCategory">Menyimpan...</span></button></div></form>
        </div>
    </div>

    <div x-show="tagModal" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4" @keydown.escape.window="tagModal = false" @click.self="tagModal = false">
        <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl" role="dialog" aria-modal="true" aria-labelledby="upload-tag-title">
            <div class="mb-6 flex items-start justify-between gap-4"><div><p class="text-xs font-bold uppercase tracking-wider text-indigo-600">Upload aset</p><h2 id="upload-tag-title" class="mt-1 text-xl font-black text-slate-900">Buat tag baru</h2><p class="mt-1 text-sm text-slate-500">Tag ini langsung dipasang pada aset yang sedang diunggah.</p></div><button type="button" @click="tagModal = false" class="rounded-lg p-2 text-slate-400 hover:bg-slate-100" aria-label="Tutup modal">×</button></div>
            <form wire:submit="createTag" class="space-y-5"><div><label for="custom-tag-name" class="mb-2 block text-sm font-semibold text-slate-700">Nama tag</label><div class="relative"><span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-slate-400">#</span><input id="custom-tag-name" type="text" wire:model="customTagName" placeholder="Contoh: Ramadhan 2026" class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-8 pr-4 text-sm outline-none focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10"></div>@error('customTagName')<span class="mt-2 block text-xs text-red-600">{{ $message }}</span>@enderror</div><div class="flex justify-end gap-3"><button type="button" @click="tagModal = false" class="rounded-xl bg-slate-100 px-4 py-3 text-sm font-bold text-slate-600 hover:bg-slate-200">Batal</button><button type="submit" wire:loading.attr="disabled" wire:target="createTag" class="rounded-xl bg-indigo-600 px-5 py-3 text-sm font-bold text-white hover:bg-indigo-700 disabled:opacity-60"><span wire:loading.remove wire:target="createTag">Simpan & pilih</span><span wire:loading wire:target="createTag">Menyimpan...</span></button></div></form>
        </div>
    </div>
</div>
