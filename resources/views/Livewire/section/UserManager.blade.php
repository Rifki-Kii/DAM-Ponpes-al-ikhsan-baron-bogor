<div>
    <div class="mb-6">
        <p class="text-sm font-semibold text-blue-600">Pengaturan</p>
        <h2 class="mt-1 text-3xl font-black tracking-tight text-slate-900">Manajemen pengguna</h2>
        <p class="mt-2 text-sm text-slate-500">Atur akun dan hak akses pengguna sistem.</p>
    </div>

    @if(session()->has('success'))
        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">{{ session('success') }}</div>
    @endif

    <div class="grid gap-6 lg:grid-cols-[0.85fr_1.15fr]">
        <section class="h-fit rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="mb-5 font-bold text-slate-900">{{ $isEdit ? 'Edit pengguna' : 'Tambah pengguna' }}</h3>
             <form wire:submit="save" class="space-y-4">
                 <div><label class="mb-2 block text-xs font-bold uppercase text-slate-600">Nama</label><input type="text" wire:model="name" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white @error('name') border-red-400 @enderror">@error('name')<span class="mt-1 block text-xs text-red-600">{{ $message }}</span>@enderror</div>
                 <div><label class="mb-2 block text-xs font-bold uppercase text-slate-600">Username</label><input type="text" wire:model="username" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white @error('username') border-red-400 @enderror">@error('username')<span class="mt-1 block text-xs text-red-600">{{ $message }}</span>@enderror</div>
                 <div><label class="mb-2 block text-xs font-bold uppercase text-slate-600">Password {{ $isEdit ? '(opsional)' : '' }}</label><input type="password" wire:model="password" autocomplete="new-password" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white @error('password') border-red-400 @enderror">@error('password')<span class="mt-1 block text-xs text-red-600">{{ $message }}</span>@enderror</div>
                 <div><label class="mb-2 block text-xs font-bold uppercase text-slate-600">Role</label><select wire:model="role" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white"><option value="admin">Admin</option><option value="user">User</option></select></div>
                 <div class="flex gap-2"><button type="submit" class="flex-1 rounded-xl bg-blue-600 py-2.5 text-sm font-bold text-white hover:bg-blue-700">{{ $isEdit ? 'Simpan perubahan' : 'Tambah pengguna' }}</button>@if($isEdit)<button type="button" wire:click="resetFields" class="rounded-xl bg-slate-100 px-4 text-sm font-bold text-slate-600 hover:bg-slate-200">Batal</button>@endif</div>
             </form>
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
             <div class="overflow-x-auto"><table class="w-full text-left text-sm"><thead class="border-b bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="p-4">Pengguna</th><th class="p-4">Username</th><th class="p-4">Role</th><th class="p-4 text-right">Aksi</th></tr></thead><tbody class="divide-y divide-slate-100">@forelse($users as $user)<tr wire:key="user-{{ $user->id }}" class="hover:bg-slate-50"><td class="p-4"><p class="font-bold text-slate-800">{{ $user->name }}</p></td><td class="p-4"><p class="text-sm text-slate-600">{{ $user->username }}</p></td><td class="p-4"><span class="rounded-full bg-blue-50 px-2.5 py-1 text-[10px] font-bold uppercase text-blue-700">{{ $user->role }}</span></td><td class="p-4 text-right"><button wire:click="edit({{ $user->id }})" class="mr-3 text-xs font-bold text-blue-600 hover:text-blue-800">Edit</button>@if($user->id !== auth()->id())<button wire:click="delete({{ $user->id }})" wire:confirm="Hapus pengguna ini?" class="text-xs font-bold text-red-600 hover:text-red-800">Hapus</button>@endif</td></tr>@empty<tr><td colspan="4" class="p-8 text-center text-sm text-slate-400">Belum ada pengguna.</td></tr>@endforelse</tbody></table></div><div class="border-t p-4">{{ $users->links() }}</div>
        </section>
    </div>
</div>