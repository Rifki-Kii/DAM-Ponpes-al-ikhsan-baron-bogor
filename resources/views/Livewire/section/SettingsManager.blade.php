<div x-data="{ categoryModal: false, tagModal: false, categoryDeleteModal: false, tagDeleteModal: false }" @close-settings-modal.window="if ($event.detail.modal === 'category') categoryModal = false; if ($event.detail.modal === 'tag') tagModal = false" class="mx-auto max-w-6xl">
    <div class="mb-8 flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-sm font-semibold text-blue-600">Administrasi Sistem</p>
            <h1 class="mt-1 text-3xl font-black tracking-tight text-slate-900">Setting</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">Kelola kategori dan tag untuk membuat aset digital lebih teratur dan mudah ditemukan.</p>
        </div>
        <div class="flex items-center gap-2 rounded-xl bg-blue-50 px-4 py-2.5 text-sm font-bold text-blue-700"><span class="text-lg">⚙</span> Master data</div>
    </div>

    @if(session()->has('success'))
        <div class="mb-6 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700"><span class="text-lg">✓</span>{{ session('success') }}</div>
    @endif

    <div class="grid gap-6 lg:grid-cols-2">
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 bg-linear-to-br from-blue-50 to-white p-6">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-start gap-3"><div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-600 text-xl font-black text-white shadow-lg shadow-blue-600/20">≡</div><div><h2 class="text-lg font-black text-slate-900">Kategori aset</h2><p class="mt-1 text-xs leading-5 text-slate-500">Kelompok utama untuk aset media.</p></div></div>
                    <span class="rounded-full bg-white px-3 py-1 text-xs font-bold text-blue-700 shadow-sm">{{ count($categories) }}</span>
                </div>
                <button type="button" wire:click="resetCategory" @click="categoryModal = true" class="mt-6 flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700"><span class="text-xl leading-none">+</span> Tambah kategori</button>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($categories as $category)
                    <div wire:key="setting-category-{{ $category->id }}" class="flex items-center justify-between gap-4 px-6 py-4 transition hover:bg-slate-50"><div class="flex min-w-0 items-center gap-3"><span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-xs font-black text-blue-600">{{ strtoupper(substr($category->name, 0, 1)) }}</span><div class="min-w-0"><p class="truncate text-sm font-bold text-slate-800">{{ $category->name }}</p><p class="truncate text-xs text-slate-400">{{ $category->description ?: 'Tanpa deskripsi' }}</p></div></div><div class="flex shrink-0 items-center gap-3"><button type="button" wire:click="editCategory({{ $category->id }})" @click="categoryModal = true" class="text-xs font-bold text-blue-600 hover:text-blue-800">Edit</button><button type="button" wire:click="prepareDeleteCategory({{ $category->id }})" @click="categoryDeleteModal = true" class="text-xs font-bold text-red-600 hover:text-red-800">Hapus</button></div></div>
                @empty
                    <div class="px-6 py-12 text-center"><div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-xl text-slate-400">≡</div><p class="mt-3 text-sm font-semibold text-slate-500">Belum ada kategori</p><p class="mt-1 text-xs text-slate-400">Tambahkan kategori pertama di atas.</p></div>
                @endforelse
            </div>
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 bg-linear-to-br from-indigo-50 to-white p-6">
                <div class="flex items-start justify-between gap-4"><div class="flex items-start gap-3"><div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-600 text-xl font-black text-white shadow-lg shadow-indigo-600/20">#</div><div><h2 class="text-lg font-black text-slate-900">Tag aset</h2><p class="mt-1 text-xs leading-5 text-slate-500">Penanda untuk pencarian dan filter.</p></div></div><span class="rounded-full bg-white px-3 py-1 text-xs font-bold text-indigo-700 shadow-sm">{{ count($tags) }}</span></div>
                <button type="button" wire:click="resetTag" @click="tagModal = true" class="mt-6 flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-3.5 text-sm font-bold text-white shadow-lg shadow-indigo-600/20 transition hover:bg-indigo-700"><span class="text-xl leading-none">+</span> Tambah tag</button>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($tags as $tag)
                    <div wire:key="setting-tag-{{ $tag->id }}" class="flex items-center justify-between gap-4 px-6 py-4 transition hover:bg-slate-50"><div class="flex min-w-0 items-center gap-3"><span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-sm font-black text-indigo-600">#</span><p class="truncate text-sm font-bold text-slate-800">{{ $tag->name }}</p></div><div class="flex shrink-0 items-center gap-3"><button type="button" wire:click="editTag({{ $tag->id }})" @click="tagModal = true" class="text-xs font-bold text-indigo-600 hover:text-indigo-800">Edit</button><button type="button" wire:click="prepareDeleteTag({{ $tag->id }})" @click="tagDeleteModal = true" class="text-xs font-bold text-red-600 hover:text-red-800">Hapus</button></div></div>
                @empty
                    <div class="px-6 py-12 text-center"><div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-xl text-slate-400">#</div><p class="mt-3 text-sm font-semibold text-slate-500">Belum ada tag</p><p class="mt-1 text-xs text-slate-400">Tambahkan tag pertama di atas.</p></div>
                @endforelse
            </div>
        </section>
    </div>

    <div x-show="categoryModal" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4" @keydown.escape.window="categoryModal = false" @click.self="categoryModal = false">
        <div x-transition class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl" role="dialog" aria-modal="true" aria-labelledby="category-modal-title">
            <div class="mb-6 flex items-start justify-between gap-4"><div><p class="text-xs font-bold uppercase tracking-wider text-blue-600">Master data</p><h2 id="category-modal-title" class="mt-1 text-xl font-black text-slate-900">{{ $categoryId ? 'Edit kategori' : 'Tambah kategori' }}</h2><p class="mt-1 text-sm text-slate-500">Isi informasi kategori aset.</p></div><button type="button" @click="categoryModal = false" class="rounded-lg p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup modal">×</button></div>
            <form wire:submit="saveCategory" class="space-y-5"><div><label for="category-name" class="mb-2 block text-sm font-semibold text-slate-700">Nama kategori</label><input id="category-name" type="text" wire:model="categoryName" placeholder="Contoh: Dokumentasi Kegiatan" @class(['w-full rounded-xl border bg-slate-50 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10' => true, 'border-red-400' => $errors->has('categoryName'), 'border-slate-200' => !$errors->has('categoryName')])>@error('categoryName')<span class="mt-2 block text-xs text-red-600">{{ $message }}</span>@enderror</div><div><label for="category-description" class="mb-2 block text-sm font-semibold text-slate-700">Deskripsi <span class="font-normal text-slate-400">(opsional)</span></label><textarea id="category-description" wire:model="categoryDescription" rows="4" placeholder="Jelaskan jenis aset dalam kategori ini" class="w-full resize-none rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10"></textarea></div><div class="flex justify-end gap-3"><button type="button" @click="categoryModal = false" class="rounded-xl bg-slate-100 px-4 py-3 text-sm font-bold text-slate-600 hover:bg-slate-200">Batal</button><button type="submit" wire:loading.attr="disabled" wire:target="saveCategory" class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-bold text-white hover:bg-blue-700 disabled:opacity-60"><span wire:loading.remove wire:target="saveCategory">{{ $categoryId ? 'Simpan perubahan' : 'Tambah kategori' }}</span><span wire:loading wire:target="saveCategory">Menyimpan...</span></button></div></form>
        </div>
    </div>

    <div x-show="tagModal" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4" @keydown.escape.window="tagModal = false" @click.self="tagModal = false">
        <div x-transition class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl" role="dialog" aria-modal="true" aria-labelledby="tag-modal-title">
            <div class="mb-6 flex items-start justify-between gap-4"><div><p class="text-xs font-bold uppercase tracking-wider text-indigo-600">Master data</p><h2 id="tag-modal-title" class="mt-1 text-xl font-black text-slate-900">{{ $tagId ? 'Edit tag' : 'Tambah tag' }}</h2><p class="mt-1 text-sm text-slate-500">Buat penanda untuk memudahkan filter aset.</p></div><button type="button" @click="tagModal = false" class="rounded-lg p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup modal">×</button></div>
            <form wire:submit="saveTag" class="space-y-5"><div><label for="tag-name" class="mb-2 block text-sm font-semibold text-slate-700">Nama tag</label><div class="relative"><span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-slate-400">#</span><input id="tag-name" type="text" wire:model="tagName" placeholder="Contoh: Ramadhan 2026" @class(['w-full rounded-xl border bg-slate-50 py-3 pl-8 pr-4 text-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10' => true, 'border-red-400' => $errors->has('tagName'), 'border-slate-200' => !$errors->has('tagName')])></div>@error('tagName')<span class="mt-2 block text-xs text-red-600">{{ $message }}</span>@enderror</div><div class="flex justify-end gap-3"><button type="button" @click="tagModal = false" class="rounded-xl bg-slate-100 px-4 py-3 text-sm font-bold text-slate-600 hover:bg-slate-200">Batal</button><button type="submit" wire:loading.attr="disabled" wire:target="saveTag" class="rounded-xl bg-indigo-600 px-5 py-3 text-sm font-bold text-white hover:bg-indigo-700 disabled:opacity-60"><span wire:loading.remove wire:target="saveTag">{{ $tagId ? 'Simpan perubahan' : 'Tambah tag' }}</span><span wire:loading wire:target="saveTag">Menyimpan...</span></button></div></form>
        </div>
    </div>

    <div x-show="categoryDeleteModal" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4" @click.self="categoryDeleteModal = false"><div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl"><div class="flex h-11 w-11 items-center justify-center rounded-full bg-red-100 text-xl text-red-600">!</div><h2 class="mt-4 text-xl font-black text-slate-900">Hapus kategori?</h2><p class="mt-2 text-sm leading-6 text-slate-500">Kategori yang dihapus dapat memengaruhi aset yang menggunakannya. Pastikan tindakan ini sudah benar.</p><div class="mt-6 flex justify-end gap-3"><button type="button" @click="categoryDeleteModal = false" class="rounded-xl bg-slate-100 px-4 py-3 text-sm font-bold text-slate-600 hover:bg-slate-200">Batal</button><button type="button" wire:click="deleteCategory({{ $categoryDeleteId ?? 0 }})" @click="categoryDeleteModal = false" class="rounded-xl bg-red-600 px-4 py-3 text-sm font-bold text-white hover:bg-red-700">Hapus kategori</button></div></div></div>

    <div x-show="tagDeleteModal" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4" @click.self="tagDeleteModal = false"><div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl"><div class="flex h-11 w-11 items-center justify-center rounded-full bg-red-100 text-xl text-red-600">!</div><h2 class="mt-4 text-xl font-black text-slate-900">Hapus tag?</h2><p class="mt-2 text-sm leading-6 text-slate-500">Tag akan dilepas dari aset yang menggunakannya. Tindakan ini tidak dapat dibatalkan.</p><div class="mt-6 flex justify-end gap-3"><button type="button" @click="tagDeleteModal = false" class="rounded-xl bg-slate-100 px-4 py-3 text-sm font-bold text-slate-600 hover:bg-slate-200">Batal</button><button type="button" wire:click="deleteTag({{ $tagDeleteId ?? 0 }})" @click="tagDeleteModal = false" class="rounded-xl bg-red-600 px-4 py-3 text-sm font-bold text-white hover:bg-red-700">Hapus tag</button></div></div></div>
</div>
