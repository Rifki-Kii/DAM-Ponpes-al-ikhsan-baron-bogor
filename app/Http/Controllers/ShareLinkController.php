<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\ShareLink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use ZipArchive;

class ShareLinkController extends Controller
{
    public function show(string $token)
    {
        $share = ShareLink::where('token', $token)->firstOrFail();

        if ($share->isExpired()) {
            return abort(410, 'Tautan berbagi ini sudah kedaluwarsa.');
        }

        if ($share->hasPassword() && ! in_array($token, session()->get('unlocked_shares', []), true)) {
            return view('public.share-password', compact('share'));
        }

        $shareable = $share->shareable;
        if (! $shareable) {
            return abort(404, 'Sumber daya tidak ditemukan.');
        }

        return view('public.share-show', compact('share', 'shareable'));
    }

    public function verify(Request $request, string $token)
    {
        $share = ShareLink::where('token', $token)->firstOrFail();

        if ($share->isExpired()) {
            return abort(410, 'Tautan berbagi ini sudah kedaluwarsa.');
        }

        $request->validate([
            'password' => ['required', 'string'],
        ]);

        if ($share->verifyPassword($request->password)) {
            $unlocked = session()->get('unlocked_shares', []);
            $unlocked[] = $token;
            session()->put('unlocked_shares', $unlocked);

            return redirect()->route('share.show', $token);
        }

        return redirect()->back()->withErrors(['password' => 'Kata sandi yang dimasukkan salah.']);
    }

    public function download(string $token, ?int $assetId = null)
    {
        $share = ShareLink::where('token', $token)->firstOrFail();

        if ($share->isExpired()) {
            return abort(410, 'Tautan berbagi ini sudah kedaluwarsa.');
        }

        if ($share->hasPassword() && ! in_array($token, session()->get('unlocked_shares', []), true)) {
            return abort(403, 'Akses ditolak. Silakan masukkan kata sandi.');
        }

        $shareable = $share->shareable;

        if ($share->shareable_type === Asset::class) {
            return $this->downloadAssetFile($shareable);
        }

        // Collection download
        if ($assetId) {
            $asset = $shareable->assets()->findOrFail($assetId);

            return $this->downloadAssetFile($asset);
        }

        // Download entire collection
        return $this->downloadCollectionZip($shareable);
    }

    protected function downloadAssetFile(Asset $asset)
    {
        if (! Storage::disk('public')->exists($asset->file_path)) {
            return abort(404, 'Berkas asli tidak ditemukan di server.');
        }

        $asset->increment('download_count');
        $filename = Str::slug($asset->title).'.'.$asset->file_type;

        return response()->download(
            Storage::disk('public')->path($asset->file_path),
            $filename
        );
    }

    protected function downloadCollectionZip($collection)
    {
        $assets = $collection->assets;
        if ($assets->isEmpty()) {
            return redirect()->back()->with('error', 'Koleksi ini tidak memiliki aset.');
        }

        $zip = new ZipArchive;
        $zipFilename = Str::slug($collection->name).'-'.now()->format('YmdHis').'.zip';
        $zipPath = storage_path('app/'.$zipFilename);

        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return abort(500, 'Gagal membuat file ZIP.');
        }

        $added = 0;
        foreach ($assets as $asset) {
            if (Storage::disk('public')->exists($asset->file_path)) {
                $filePath = Storage::disk('public')->path($asset->file_path);
                $entryName = Str::slug($asset->title).'-'.$asset->id.'.'.$asset->file_type;
                $zip->addFile($filePath, $entryName);
                $asset->increment('download_count');
                $added++;
            }
        }
        $zip->close();

        if ($added === 0) {
            if (file_exists($zipPath)) {
                unlink($zipPath);
            }

            return abort(404, 'Berkas-berkas aset di dalam koleksi tidak ditemukan di server.');
        }

        return response()->download($zipPath, $zipFilename)->deleteFileAfterSend(true);
    }
}
