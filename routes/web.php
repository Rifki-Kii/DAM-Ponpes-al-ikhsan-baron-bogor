<?php

use App\Http\Controllers\AssetDownloadController;
use App\Http\Controllers\BulkDownloadController;
use App\Http\Controllers\ShareLinkController;
use App\Livewire\About;
use App\Livewire\Admin\UserManager;
use App\Livewire\Asset\AssetDetail;
use App\Livewire\Asset\EditAsset;
use App\Livewire\Asset\GalleryAsset;
use App\Livewire\Auth\Login;
use App\Livewire\Master\CategoryManager;
use App\Livewire\Master\CollectionManager;
use App\Livewire\Master\SettingsManager;
use App\Livewire\Master\TagManager;
use App\Livewire\Public\PublicPortal;
use App\Models\Asset;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// Rute Publik Luar (Bebas Akses/Tamu)
Route::get('/s/{token}', [ShareLinkController::class, 'show'])->name('share.show');
Route::post('/s/{token}/verify', [ShareLinkController::class, 'verify'])->middleware('throttle:5,1')->name('share.verify');
Route::get('/s/{token}/download/{asset?}', [ShareLinkController::class, 'download'])->name('share.download');
Route::livewire('/public', PublicPortal::class)->name('public.portal');

// Akses Tamu (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return redirect()->route('login');
    });
    Route::get('/login', Login::class)->name('login')->middleware('throttle:10,1');
});

// Akses Internal (Sudah Login)
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('Livewire.section.dashboard', [
            'assetCount' => Asset::count(),
            'categoryCount' => Category::count(),
            'tagCount' => Tag::count(),
            'latestAssets' => Asset::with('category')->latest()->take(6)->get(),
            'popularAssets' => Asset::with('category')->where('download_count', '>', 0)->orderByDesc('download_count')->take(5)->get(),
            'categorySummary' => Category::withCount('assets')->orderByDesc('assets_count')->take(5)->get(),
            'fileTypeSummary' => Asset::select('file_type', DB::raw('count(*) as total'))->groupBy('file_type')->orderByDesc('total')->get(),
        ]);
    })->name('dashboard');

    // Galeri & Aksi Aset
    Route::livewire('/gallery', GalleryAsset::class)->name('assets.gallery');
    Route::get('/assets/bulk-download', BulkDownloadController::class)->name('assets.bulk-download');

    Route::middleware('role:admin')->group(function () {
        Route::livewire('/assets/{asset}/edit', EditAsset::class)->whereNumber('asset')->name('assets.edit');
    });
    Route::get('/assets/{asset}/download', AssetDownloadController::class)->whereNumber('asset')->name('assets.download');
    Route::livewire('/assets/{asset}', AssetDetail::class)->whereNumber('asset')->name('assets.show');

    // Koleksi Album
    Route::livewire('/collections', CollectionManager::class)->name('collections.index');

    // Pengaturan Master (Khusus Super Admin)
    Route::middleware('role:admin')->group(function () {
        Route::livewire('/settings', SettingsManager::class)->name('settings.index');
        Route::livewire('/categories', CategoryManager::class)->name('categories.index');
        Route::livewire('/tags', TagManager::class)->name('tags.index');
        Route::livewire('/users', UserManager::class)->name('users.index');
    });

    // Tentang Aplikasi
    Route::livewire('/about', About::class)->name('about');

    // Proses Keluar
    Route::post('/logout', function () {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        return redirect('/login');
    })->name('logout');
});
