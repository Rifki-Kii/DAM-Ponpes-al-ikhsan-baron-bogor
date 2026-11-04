<?php

namespace App\Livewire\Asset;

use App\Models\Asset;
use App\Models\AssetVersion;
use App\Models\Collection;
use App\Models\ShareLink;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Title('Detail Aset - DAM Ponpes')]
#[Layout('Livewire.layout.App')]
class AssetDetail extends Component
{
    use WithFileUploads;

    public Asset $asset;

    // Revision Control
    public $newVersionFile;

    public $versionDescription = '';

    public bool $versionModal = false;

    // Collections addition
    public array $selectedCollectionIds = [];

    public bool $collectionModal = false;

    // Sharing Links
    public bool $shareModal = false;

    public $shareDuration = '7'; // days

    public $sharePassword = '';

    public string $generatedShareUrl = '';

    public function mount(Asset $asset): void
    {
        $this->asset = $asset->load(['category', 'tags', 'user', 'versions.user']);
        $this->selectedCollectionIds = $this->asset->collections()->pluck('collections.id')->map('strval')->toArray();
    }

    public function saveNewVersion(): void
    {
        abort_unless(in_array(Auth::user()->role, ['admin', 'user'], true), 403);

        $this->validate([
            'newVersionFile' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,gif,pdf,psd,cdr,zip,doc,docx,xls,xlsx,ppt,pptx,mp4', 'max:51200'],
            'versionDescription' => ['nullable', 'string', 'max:255'],
        ]);

        // Check if version history is empty. If so, snapshot version 1 (original)
        $currentCount = $this->asset->versions()->count();
        if ($currentCount === 0) {
            AssetVersion::create([
                'asset_id' => $this->asset->id,
                'version_number' => 1,
                'file_path' => $this->asset->file_path,
                'file_size' => $this->asset->file_size,
                'user_id' => $this->asset->user_id ?: Auth::id(),
                'description' => 'Versi Asli (Unggahan Pertama)',
                'created_at' => $this->asset->created_at ?: now(),
            ]);
            $nextVersion = 2;
        } else {
            $nextVersion = $this->asset->versions()->max('version_number') + 1;
        }

        $path = $this->newVersionFile->store('assets', 'public');
        $extension = strtolower($this->newVersionFile->getClientOriginalExtension());
        $fileSize = (int) ceil($this->newVersionFile->getSize() / 1024);

        // Update the asset with the latest version file
        $this->asset->update([
            'file_path' => $path,
            'file_size' => $fileSize,
            'file_type' => $extension ?: $this->asset->file_type,
            'thumbnail_path' => in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true) ? $path : null,
        ]);

        // Create the latest version history record
        AssetVersion::create([
            'asset_id' => $this->asset->id,
            'version_number' => $nextVersion,
            'file_path' => $path,
            'file_size' => $fileSize,
            'user_id' => Auth::id(),
            'description' => $this->versionDescription ?: 'Direvisi oleh '.Auth::user()->name,
        ]);

        $this->reset(['newVersionFile', 'versionDescription', 'versionModal']);
        $this->asset->load(['category', 'tags', 'user', 'versions.user']);
        session()->flash('success', 'Versi baru berhasil diunggah.');
    }

    public function restoreVersion(int $versionId): void
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $version = AssetVersion::findOrFail($versionId);

        // Get highest version number
        $nextVersion = $this->asset->versions()->max('version_number') + 1;

        // Update main asset
        $extension = strtolower(pathinfo($version->file_path, PATHINFO_EXTENSION));
        $this->asset->update([
            'file_path' => $version->file_path,
            'file_size' => $version->file_size,
            'file_type' => $extension ?: $this->asset->file_type,
            'thumbnail_path' => in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true) ? $version->file_path : null,
        ]);

        // Log the restoration as a new version
        AssetVersion::create([
            'asset_id' => $this->asset->id,
            'version_number' => $nextVersion,
            'file_path' => $version->file_path,
            'file_size' => $version->file_size,
            'user_id' => Auth::id(),
            'description' => 'Dipulihkan ke Versi #'.$version->version_number,
        ]);

        $this->asset->load(['category', 'tags', 'user', 'versions.user']);
        session()->flash('success', 'Aset berhasil dipulihkan ke Versi #'.$version->version_number.'.');
    }

    public function deleteVersion(int $versionId): void
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $version = AssetVersion::findOrFail($versionId);

        // Prevent deleting active file
        if ($version->file_path === $this->asset->file_path) {
            session()->flash('error', 'Tidak dapat menghapus file versi yang sedang aktif.');

            return;
        }

        Storage::disk('public')->delete($version->file_path);
        $version->delete();

        $this->asset->load(['category', 'tags', 'user', 'versions.user']);
        session()->flash('success', 'Riwayat versi berhasil dihapus.');
    }

    public function saveCollections(): void
    {
        $this->asset->collections()->sync($this->selectedCollectionIds);
        $this->collectionModal = false;
        session()->flash('success', 'Pengaturan koleksi berhasil diperbarui.');
    }

    public function generateShareLink(): void
    {
        $token = strtolower(str_replace('.', '', uniqid('', true).bin2hex(random_bytes(8))));

        $expiryDate = null;
        if ($this->shareDuration !== 'never') {
            $expiryDate = now()->addDays((int) $this->shareDuration);
        }

        $passwordHash = null;
        if (! empty($this->sharePassword)) {
            $passwordHash = bcrypt($this->sharePassword);
        }

        ShareLink::create([
            'token' => $token,
            'shareable_type' => Asset::class,
            'shareable_id' => $this->asset->id,
            'password' => $passwordHash,
            'expires_at' => $expiryDate,
        ]);

        $this->generatedShareUrl = route('share.show', $token);
        $this->sharePassword = '';
    }

    public function render()
    {
        return view('Livewire.section.AssetDetail', [
            'myCollections' => Collection::where('user_id', Auth::id())->orWhere('is_public', true)->orderBy('name')->get(),
        ]);
    }
}
