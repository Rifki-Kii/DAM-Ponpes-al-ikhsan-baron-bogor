<div class="mx-auto max-w-4xl">
    <a href="{{ route('assets.show', $asset) }}" class="mb-6 inline-flex items-center gap-2 text-sm font-semibold text-blue-600 hover:text-blue-800">&larr; Kembali ke detail</a>

    <div class="mb-8">
        <p class="text-sm font-semibold text-blue-600">Aset Digital</p>
        <h1 class="mt-1 text-3xl font-black tracking-tight text-slate-900">Edit aset</h1>
        <p class="mt-2 text-sm text-slate-500">Perbarui metadata atau ganti file aset yang tersimpan.</p>
    </div>

    <form wire:submit="updateAsset" class="space-y-6">
        <section class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div>
                <label for="edit-title" class="mb-2 block text-sm font-semibold text-slate-700">Judul aset</label>
                <input id="edit-title" type="text" wire:model="title" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 @error('title') border-red-400 @enderror">
                @error('title') <span class="mt-2 block text-xs text-red-600">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="edit-description" class="mb-2 block text-sm font-semibold text-slate-700">Deskripsi</label>
                <textarea id="edit-description" wire:model="description" rows="5" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 @error('description') border-red-400 @enderror"></textarea>
                @error('description') <span class="mt-2 block text-xs text-red-600">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="edit-category" class="mb-2 block text-sm font-semibold text-slate-700">Kategori</label>
                <select id="edit-category" wire:model="categoryId" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 @error('categoryId') border-red-400 @enderror">
                    <option value="">Pilih kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('categoryId') <span class="mt-2 block text-xs text-red-600">{{ $message }}</span> @enderror
            </div>
        </section>

        <section class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div>
                <p class="mb-2 text-sm font-semibold text-slate-700">File saat ini</p>
                <div class="flex items-center justify-between gap-3 rounded-xl bg-slate-50 px-4 py-3 text-sm">
                    <span class="truncate font-semibold text-slate-700">{{ $asset->title }}.{{ $asset->file_type }}</span>
                    <span class="shrink-0 text-xs text-slate-400">{{ number_format($asset->file_size) }} KB</span>
                </div>
            </div>

            <div>
                <label for="edit-file" class="mb-2 block text-sm font-semibold text-slate-700">Ganti file <span class="font-normal text-slate-400">(opsional)</span></label>
                <input id="edit-file" type="file" wire:model="file" accept=".jpg,.jpeg,.png,.webp,.gif,.pdf,.psd,.cdr,.zip,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.mp4" class="block w-full rounded-xl border border-slate-200 bg-slate-50 p-3 text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:font-semibold file:text-blue-700">
                <div wire:loading wire:target="file" class="mt-2 text-xs font-medium text-blue-600">Memproses file baru...</div>
                @error('file') <span class="mt-2 block text-xs text-red-600">{{ $message }}</span> @enderror
            </div>

            <div>
                <p class="mb-2 text-sm font-semibold text-slate-700">Tag</p>
                <div class="grid gap-2 sm:grid-cols-2">
                    @forelse($tags as $tag)
                        <label class="flex cursor-pointer items-center gap-3 rounded-lg border border-slate-100 px-3 py-2 text-sm text-slate-600 hover:bg-slate-50">
                            <input type="checkbox" wire:model="tagIds" value="{{ $tag->id }}" class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                            <span>#{{ $tag->name }}</span>
                        </label>
                    @empty
                        <p class="text-xs text-slate-400">Belum ada tag.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <div class="flex justify-end">
            <button type="submit" wire:loading.attr="disabled" wire:target="updateAsset,file" class="rounded-xl bg-blue-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 disabled:cursor-wait disabled:opacity-60">
                <span wire:loading.remove wire:target="updateAsset">Simpan perubahan</span>
                <span wire:loading wire:target="updateAsset">Menyimpan...</span>
            </button>
        </div>
    </form>
</div>
