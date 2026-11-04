<div class="mx-auto max-w-6xl">
    <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-sm font-semibold text-blue-600">Setting / Master Data</p>
            <h1 class="mt-1 text-3xl font-black tracking-tight text-slate-900">Kategori aset</h1>
            <p class="mt-2 text-sm leading-6 text-slate-500">Kelompokkan media agar aset mudah ditemukan dan dikelola.</p>
        </div>
        <div class="flex items-center gap-2 rounded-xl bg-blue-50 px-4 py-2.5 text-sm font-bold text-blue-700">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16" /><circle cx="8" cy="6" r="2" fill="currentColor" stroke="none" /><circle cx="16" cy="12" r="2" fill="currentColor" stroke="none" /><circle cx="10" cy="18" r="2" fill="currentColor" stroke="none" /></svg>
            {{ $categories->total() }} kategori
        </div>
    </div>

    @if (session()->has('success'))
        <div class="mb-6 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m5 12 4 4L19 6" /></svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-[0.8fr_1.2fr]">
        <section class="h-fit rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-6 flex items-start gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl {{ $isEdit ? 'bg-amber-100 text-amber-700' : 'bg-blue-100 text-blue-700' }}">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 5h16M4 12h16M4 19h16" /><circle cx="8" cy="5" r="2" fill="currentColor" stroke="none" /><circle cx="16" cy="12" r="2" fill="currentColor" stroke="none" /><circle cx="10" cy="19" r="2" fill="currentColor" stroke="none" /></svg>
                </div>
                <div>
                    <h2 class="font-bold text-slate-900">{{ $isEdit ? 'Edit kategori' : 'Tambah kategori' }}</h2>
                    <p class="mt-1 text-xs leading-5 text-slate-500">{{ $isEdit ? 'Perbarui informasi kategori yang dipilih.' : 'Buat kelompok baru untuk aset digital.' }}</p>
                </div>
            </div>

            <form wire:submit="{{ $isEdit ? 'update' : 'store' }}" class="space-y-5">
                <div>
                    <label for="category-name" class="mb-2 block text-sm font-semibold text-slate-700">Nama kategori</label>
                    <input id="category-name" type="text" wire:model="name" placeholder="Contoh: Dokumentasi Kegiatan" @class(['w-full rounded-xl border bg-slate-50 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10' => true, 'border-red-400' => $errors->has('name'), 'border-slate-200' => !$errors->has('name')])>
                    @error('name') <span class="mt-2 block text-xs font-medium text-red-600">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="category-description" class="mb-2 block text-sm font-semibold text-slate-700">Deskripsi <span class="font-normal text-slate-400">(opsional)</span></label>
                    <textarea id="category-description" wire:model="description" rows="4" placeholder="Jelaskan jenis aset dalam kategori ini" @class(['w-full resize-none rounded-xl border bg-slate-50 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10' => true, 'border-red-400' => $errors->has('description'), 'border-slate-200' => !$errors->has('description')])></textarea>
                    @error('description') <span class="mt-2 block text-xs font-medium text-red-600">{{ $message }}</span> @enderror
                </div>

                <div class="flex gap-3">
                    <button type="submit" wire:loading.attr="disabled" wire:target="store,update" class="flex flex-1 items-center justify-center gap-2 rounded-xl bg-blue-600 py-3 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 disabled:cursor-wait disabled:opacity-60">
                        <span wire:loading.remove wire:target="store,update">{{ $isEdit ? 'Simpan perubahan' : 'Tambah kategori' }}</span>
                        <span wire:loading wire:target="store,update">Menyimpan...</span>
                    </button>
                    @if($isEdit)
                        <button type="button" wire:click="resetFields" class="rounded-xl bg-slate-100 px-4 py-3 text-sm font-bold text-slate-600 transition hover:bg-slate-200">Batal</button>
                    @endif
                </div>
            </form>
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <div>
                    <h2 class="font-bold text-slate-900">Daftar kategori</h2>
                    <p class="mt-1 text-xs text-slate-400">Kategori yang tersedia untuk aset digital.</p>
                </div>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-500">Halaman {{ $categories->currentPage() }}</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-120 text-left text-sm">
                    <thead class="border-b border-slate-100 bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr><th class="px-5 py-3 font-bold">Nama kategori</th><th class="px-5 py-3 font-bold">Deskripsi</th><th class="px-5 py-3 text-right font-bold">Aksi</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($categories as $category)
                            <tr wire:key="category-{{ $category->id }}" class="transition hover:bg-slate-50">
                                <td class="px-5 py-4"><div class="flex items-center gap-3"><span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-xs font-black text-blue-600">{{ strtoupper(substr($category->name, 0, 1)) }}</span><span class="font-bold text-slate-800">{{ $category->name }}</span></div></td>
                                <td class="max-w-xs px-5 py-4 text-slate-500"><span class="line-clamp-2">{{ $category->description ?: 'Belum ada deskripsi' }}</span></td>
                                <td class="whitespace-nowrap px-5 py-4 text-right"><button wire:click="edit({{ $category->id }})" class="mr-3 text-xs font-bold text-blue-600 hover:text-blue-800">Edit</button><button wire:click="delete({{ $category->id }})" wire:confirm="Yakin ingin menghapus kategori ini?" class="text-xs font-bold text-red-600 hover:text-red-800">Hapus</button></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-5 py-12 text-center"><div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400"><svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 5h16M4 12h16M4 19h16" /></svg></div><p class="mt-3 text-sm font-semibold text-slate-500">Belum ada kategori</p><p class="mt-1 text-xs text-slate-400">Tambahkan kategori pertama dari form di samping.</p></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-100 p-4">{{ $categories->links() }}</div>
        </section>
    </div>
</div>