<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use ZipArchive;

class BulkDownloadController extends Controller
{
    public function __invoke(Request $request)
    {
        $idsString = $request->query('ids', '');
        if (empty($idsString)) {
            return abort(400, 'Parameter IDs tidak boleh kosong.');
        }

        $ids = explode(',', $idsString);
        $assets = Asset::whereIn('id', $ids)->get();

        if ($assets->isEmpty()) {
            return abort(404, 'Aset tidak ditemukan.');
        }

        $zip = new ZipArchive;
        $zipFilename = 'dam-assets-'.now()->format('YmdHis').'.zip';

        // Simpan sementara di storage/app/
        $zipPath = storage_path('app/'.$zipFilename);

        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return abort(500, 'Gagal membuat file kompresi ZIP.');
        }

        $addedFilesCount = 0;
        foreach ($assets as $asset) {
            if (Storage::disk('public')->exists($asset->file_path)) {
                $filePath = Storage::disk('public')->path($asset->file_path);

                $extension = $asset->file_type;
                $cleanTitle = Str::slug($asset->title);
                $entryName = $cleanTitle.'-'.$asset->id.'.'.$extension;

                $zip->addFile($filePath, $entryName);
                $asset->increment('download_count');
                $addedFilesCount++;
            }
        }

        $zip->close();

        if ($addedFilesCount === 0) {
            if (file_exists($zipPath)) {
                unlink($zipPath);
            }

            return abort(404, 'Berkas-berkas aset tidak ditemukan di penyimpanan server.');
        }

        return response()->download($zipPath, $zipFilename)->deleteFileAfterSend(true);
    }
}
