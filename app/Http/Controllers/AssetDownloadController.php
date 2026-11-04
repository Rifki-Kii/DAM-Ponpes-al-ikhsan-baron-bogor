<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AssetDownloadController extends Controller
{
    public function __invoke(Asset $asset)
    {
        abort_unless(Storage::disk('public')->exists($asset->file_path), 404);

        $asset->increment('download_count');

        $filename = Str::slug($asset->title).'.'.$asset->file_type;

        return response()->download(
            Storage::disk('public')->path($asset->file_path),
            $filename,
        );
    }
}
