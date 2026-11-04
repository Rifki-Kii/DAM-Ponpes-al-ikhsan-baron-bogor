<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        @if($share->shareable_type === \App\Models\Asset::class)
            {{ $shareable->title }} - DAM Ponpes
        @else
            Koleksi: {{ $shareable->name }} - DAM Ponpes
        @endif
    </title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 antialiased font-sans min-h-screen flex flex-col">

    <!-- Top Bar -->
    <header class="bg-white border-b border-slate-100 shadow-sm">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 flex items-center justify-between h-16">
            <div class="flex items-center gap-3">
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600">
                    <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5M4.5 3h15"/>
                    </svg>
                </div>
                <span class="text-sm font-black text-slate-800">DAM Ponpes</span>
            </div>
            @if($share->expires_at)
                <span class="text-xs text-slate-400 font-medium">
                    Berakhir: {{ $share->expires_at->format('d M Y, H:i') }} WIB
                </span>
            @else
                <span class="text-xs bg-emerald-50 text-emerald-600 font-bold px-2.5 py-1 rounded-full">Tidak ada kedaluwarsa</span>
            @endif
        </div>
    </header>

    <main class="flex-1 mx-auto w-full max-w-5xl px-4 sm:px-6 lg:px-8 py-10">

        @if($share->shareable_type === \App\Models\Asset::class)
            {{-- ── Tampilan ASET TUNGGAL ── --}}
            @php
                $asset   = $shareable;
                $type    = strtolower($asset->file_type);
                $colors  = match($type) {
                    'pdf'        => ['bg'=>'bg-red-50','text'=>'text-red-700','border'=>'border-red-100'],
                    'psd'        => ['bg'=>'bg-indigo-50','text'=>'text-indigo-700','border'=>'border-indigo-100'],
                    'cdr'        => ['bg'=>'bg-emerald-50','text'=>'text-emerald-700','border'=>'border-emerald-100'],
                    'zip','rar'  => ['bg'=>'bg-amber-50','text'=>'text-amber-700','border'=>'border-amber-100'],
                    'doc','docx' => ['bg'=>'bg-blue-50','text'=>'text-blue-700','border'=>'border-blue-100'],
                    'xls','xlsx' => ['bg'=>'bg-green-50','text'=>'text-green-700','border'=>'border-green-100'],
                    'mp4','mkv'  => ['bg'=>'bg-teal-50','text'=>'text-teal-700','border'=>'border-teal-100'],
                    default      => ['bg'=>'bg-slate-50','text'=>'text-slate-600','border'=>'border-slate-100'],
                };
            @endphp
            <div class="grid overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm lg:grid-cols-2">
                <!-- Preview -->
                <div class="flex min-h-64 items-center justify-center {{ $colors['bg'] }} p-8 border-b lg:border-b-0 lg:border-r {{ $colors['border'] }}">
                    @if($asset->thumbnail_path)
                        <img src="{{ asset('storage/' . $asset->thumbnail_path) }}" alt="{{ $asset->title }}"
                             class="max-h-72 max-w-full rounded-xl object-contain shadow">
                    @else
                        <div class="text-center">
                            <div class="text-7xl mb-3">
                                @switch($type)
                                    @case('pdf') 📄 @break
                                    @case('psd') 🎨 @break
                                    @case('cdr') ✏️ @break
                                    @case('zip') @case('rar') 📦 @break
                                    @case('doc') @case('docx') 📝 @break
                                    @case('mp4') @case('mkv') 🎬 @break
                                    @default 📁
                                @endswitch
                            </div>
                            <span class="text-lg font-black uppercase {{ $colors['text'] }}">{{ $asset->file_type }}</span>
                        </div>
                    @endif
                </div>
                <!-- Meta -->
                <div class="p-8 flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase text-blue-600 tracking-wider">{{ $asset->category->name ?? 'Aset Digital' }}</span>
                        <h1 class="mt-2 text-2xl font-black text-slate-900 leading-snug">{{ $asset->title }}</h1>
                        <p class="mt-3 text-sm text-slate-500 leading-relaxed">{{ $asset->description ?: 'Tidak ada deskripsi untuk berkas ini.' }}</p>
                        <dl class="mt-5 grid grid-cols-2 gap-4 border-y border-slate-100 py-4 text-xs">
                            <div><dt class="text-slate-400">Tipe file</dt><dd class="mt-1 font-bold uppercase text-slate-700">{{ $asset->file_type }}</dd></div>
                            <div><dt class="text-slate-400">Ukuran</dt><dd class="mt-1 font-bold text-slate-700">{{ number_format($asset->file_size) }} KB</dd></div>
                        </dl>
                        <div class="flex flex-wrap gap-1.5 mt-4">
                            @foreach($asset->tags as $tag)
                                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[10px] font-semibold text-slate-600">#{{ $tag->name }}</span>
                            @endforeach
                        </div>
                    </div>
                    <div class="mt-6">
                        <a href="{{ route('share.download', $share->token) }}"
                           class="flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-600/25 hover:bg-blue-700 transition">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                            </svg>
                            Unduh Berkas
                        </a>
                    </div>
                </div>
            </div>

        @else
            {{-- ── Tampilan KOLEKSI / ALBUM ── --}}
            @php $collection = $shareable; @endphp
            <div class="mb-8 text-center">
                <span class="text-3xl">📁</span>
                <h1 class="mt-3 text-3xl font-black text-slate-900">{{ $collection->name }}</h1>
                <p class="mt-2 text-sm text-slate-500 max-w-xl mx-auto">{{ $collection->description ?: 'Koleksi berkas digital dari Ponpes Al Ikhsan Baron.' }}</p>
                <div class="mt-6">
                    <a href="{{ route('share.download', $share->token) }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-600/25 hover:bg-blue-700 transition">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                        Unduh Semua (ZIP)
                    </a>
                </div>
            </div>

            <!-- Daftar aset dalam koleksi -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-5">
                @forelse($collection->assets as $asset)
                    <div class="bg-white rounded-2xl border border-slate-100 p-4 shadow-sm flex items-center gap-4 hover:shadow-md transition">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-slate-100">
                            @if($asset->thumbnail_path)
                                <img src="{{ asset('storage/' . $asset->thumbnail_path) }}" alt="" class="h-full w-full object-cover">
                            @else
                                <span class="text-lg">
                                    @php $t = strtolower($asset->file_type); @endphp
                                    @if($t==='pdf') 📄
                                    @elseif($t==='psd') 🎨
                                    @elseif($t==='cdr') ✏️
                                    @elseif(in_array($t,['zip','rar'])) 📦
                                    @elseif(in_array($t,['doc','docx'])) 📝
                                    @elseif(in_array($t,['mp4','mkv'])) 🎬
                                    @else 📁 @endif
                                </span>
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-bold text-slate-800">{{ $asset->title }}</p>
                            <p class="text-xs text-slate-400 mt-0.5">{{ strtoupper($asset->file_type) }} &middot; {{ number_format($asset->file_size) }} KB</p>
                        </div>
                        <a href="{{ route('share.download', [$share->token, $asset->id]) }}"
                           class="rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 p-2 transition flex-shrink-0"
                           title="Unduh berkas">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                        </a>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12 text-slate-400 font-medium">Koleksi ini belum berisi aset.</div>
                @endforelse
            </div>
        @endif
    </main>

    <footer class="border-t border-slate-100 bg-white py-6 mt-10">
        <div class="text-center text-xs text-slate-400">
            DAM Ponpes &mdash; Al Ikhsan Baron Bogor &copy; {{ date('Y') }}
        </div>
    </footer>
</body>
</html>
