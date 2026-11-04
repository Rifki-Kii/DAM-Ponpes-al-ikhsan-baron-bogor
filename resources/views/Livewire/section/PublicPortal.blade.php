<div>
    <!-- Hero Banner -->
    <div class="bg-gradient-to-br from-blue-700 via-blue-600 to-indigo-700 text-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-14 sm:py-20">
            <div class="max-w-2xl">
                <span class="inline-block rounded-full bg-white/10 px-3 py-1 text-xs font-bold uppercase tracking-wider text-blue-100 mb-4">Portal Aset Digital</span>
                <h1 class="text-4xl sm:text-5xl font-black leading-tight tracking-tight">
                    Arsip Media Resmi<br>Ponpes Al Ikhsan Baron
                </h1>
                <p class="mt-4 text-base text-blue-100 leading-relaxed max-w-xl">
                    Unduh berkas dokumentasi kegiatan, brosur penerimaan santri, template desain, dan media resmi Ponpes secara gratis dan langsung.
                </p>
                <div class="mt-8 flex items-center gap-3">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-4 py-2 text-sm font-bold text-white">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5z"/></svg>
                        {{ number_format($assetCount) }} Berkas Tersedia
                    </span>
                    <span class="text-blue-200 text-sm">Akses Gratis · Tanpa Login</span>
                </div>
            </div>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10">

        <!-- Filter Bar -->
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 mb-8 grid grid-cols-1 gap-4 md:grid-cols-4">
            <div class="md:col-span-2">
                <input type="text" wire:model.live.debounce.300ms="search"
                    placeholder="Cari berkas, brosur, atau dokumen..."
                    class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none bg-slate-50 focus:bg-white">
            </div>
            <div>
                <select wire:model.live="selectedCategory" class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none bg-slate-50 focus:bg-white">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select wire:model.live="selectedType" class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none bg-slate-50 focus:bg-white">
                    <option value="">Semua Tipe File</option>
                    @foreach($fileTypes as $fileType)
                        <option value="{{ $fileType }}">{{ strtoupper($fileType) }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Asset Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($assets as $asset)
                @php
                    $type = strtolower($asset->file_type);
                    $cardColors = match($type) {
                        'pdf'        => ['bg'=>'bg-red-50','text'=>'text-red-700','icon'=>'📄'],
                        'psd'        => ['bg'=>'bg-indigo-50','text'=>'text-indigo-700','icon'=>'🎨'],
                        'cdr'        => ['bg'=>'bg-emerald-50','text'=>'text-emerald-700','icon'=>'✏️'],
                        'zip','rar'  => ['bg'=>'bg-amber-50','text'=>'text-amber-700','icon'=>'📦'],
                        'doc','docx' => ['bg'=>'bg-blue-50','text'=>'text-blue-700','icon'=>'📝'],
                        'xls','xlsx' => ['bg'=>'bg-green-50','text'=>'text-green-700','icon'=>'📊'],
                        'mp4','mkv'  => ['bg'=>'bg-teal-50','text'=>'text-teal-700','icon'=>'🎬'],
                        default      => ['bg'=>'bg-slate-50','text'=>'text-slate-700','icon'=>'📁'],
                    };
                @endphp
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 flex flex-col">
                    <!-- Thumbnail / File Preview -->
                    <div class="h-44 relative flex items-center justify-center border-b border-slate-100 overflow-hidden">
                        @if($asset->thumbnail_path)
                            <img src="{{ asset('storage/' . $asset->thumbnail_path) }}"
                                 alt="{{ $asset->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center {{ $cardColors['bg'] }}">
                                <span class="text-4xl">{{ $cardColors['icon'] }}</span>
                                <span class="text-xs font-bold mt-2 uppercase tracking-wider {{ $cardColors['text'] }}">{{ $asset->file_type }}</span>
                            </div>
                        @endif
                        <span class="absolute top-2 right-2 rounded-md bg-slate-900/75 px-2 py-0.5 text-[9px] font-bold uppercase text-white tracking-wider">
                            {{ $asset->file_type }}
                        </span>
                    </div>

                    <div class="p-4 flex flex-col flex-1 justify-between">
                        <div>
                            <span class="text-[10px] font-bold text-blue-600 uppercase tracking-wider">{{ $asset->category->name ?? 'Umum' }}</span>
                            <p class="font-bold text-slate-800 text-sm mt-1 line-clamp-2 leading-snug">{{ $asset->title }}</p>
                            <p class="text-xs text-slate-400 mt-1.5">{{ number_format($asset->file_size) }} KB &middot; {{ $asset->created_at->format('d M Y') }}</p>
                            <div class="flex flex-wrap gap-1 mt-2">
                                @foreach($asset->tags->take(3) as $tag)
                                    <span class="text-[10px] bg-slate-100 text-slate-500 px-1.5 py-0.5 rounded">#{{ $tag->name }}</span>
                                @endforeach
                            </div>
                        </div>
                        <a href="{{ route('assets.download', $asset) }}"
                           class="mt-4 flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm shadow-blue-600/20 hover:bg-blue-700 transition">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                            Download
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-20 text-center">
                    <div class="mx-auto mb-4 text-5xl">📭</div>
                    <p class="font-bold text-slate-500 text-lg">Belum ada berkas publik tersedia.</p>
                    <p class="text-sm text-slate-400 mt-1">Administrator belum menandai berkas apapun sebagai publik.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $assets->links() }}
        </div>
    </div>
</div>
