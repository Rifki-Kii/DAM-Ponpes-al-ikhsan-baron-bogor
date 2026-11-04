<?php

namespace App\Livewire\Asset;

use App\Models\Asset;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Title('Galeri Aset - DAM Ponpes')]
#[Layout('Livewire.layout.App')]
class GalleryAsset extends Component
{
    use WithFileUploads, WithPagination;

    public $search = '';

    public $selectedCategory = '';

    public $selectedType = '';

    public $sort = 'latest';

    // Single Upload
    public $uploadTitle = '';

    public $uploadDescription = '';

    public $uploadCategoryId = '';

    public array $uploadTagIds = [];

    public $uploadFile;

    // Custom inline additions
    public string $customCategoryName = '';

    public string $customCategoryDescription = '';

    public string $customTagName = '';

    public bool $categoryModal = false;

    public bool $tagModal = false;

    // Bulk Operations
    public array $selectedAssetIds = [];

    public bool $selectAll = false;

    public bool $bulkEditModal = false;

    public string $bulkCategoryId = '';

    public array $bulkTagIds = [];

    // Bulk Upload
    public bool $isBulkUpload = false;

    public $bulkFiles = [];

    public function render()
    {
        $assets = Asset::with(['category', 'tags'])
            ->when($this->search, function ($query) {
                $query->where(function ($query) {
                    $query->where('title', 'like', '%'.$this->search.'%')
                        ->orWhereHas('tags', function ($query) {
                            $query->where('name', 'like', '%'.$this->search.'%');
                        });
                });
            })
            ->when($this->selectedCategory, function ($query) {
                $query->where('category_id', $this->selectedCategory);
            })
            ->when($this->selectedType, function ($query) {
                $query->where('file_type', $this->selectedType);
            })
            ->when($this->sort === 'oldest', function ($query) {
                $query->oldest();
            }, function ($query) {
                $query->latest();
            })
            ->paginate(12);

        return view('Livewire.section.GalleryAsset', [
            'assets' => $assets,
            'categories' => Category::all(),
            'uploadCategories' => Category::orderBy('name')->get(),
            'uploadTags' => Tag::orderBy('name')->get(),
            'fileTypes' => Asset::query()->select('file_type')->distinct()->orderBy('file_type')->pluck('file_type'),
        ]);
    }

    public function deleteAsset($id)
    {
        if (auth()->user()->role !== 'admin') {
            session()->flash('error', 'Hanya Admin yang dapat menghapus aset!');

            return;
        }

        $asset = Asset::findOrFail($id);
        $paths = array_filter([$asset->file_path, $asset->thumbnail_path]);
        Storage::disk('public')->delete($paths);
        $asset->delete();
        session()->flash('success', 'Aset berhasil dihapus.');
    }

    protected function uploadRules(): array
    {
        return [
            'uploadTitle' => ['required', 'string', 'max:150'],
            'uploadDescription' => ['nullable', 'string', 'max:2000'],
            'uploadCategoryId' => ['required', 'integer', 'exists:categories,id'],
            'uploadTagIds' => ['array'],
            'uploadTagIds.*' => ['integer', 'exists:tags,id'],
            'uploadFile' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,gif,pdf,psd,cdr,zip,doc,docx,xls,xlsx,ppt,pptx,mp4', 'max:102400'],
        ];
    }

    public function saveUpload(): void
    {
        abort_unless(in_array(Auth::user()->role, ['admin', 'user'], true), 403);

        $this->validate($this->uploadRules());

        $path = $this->uploadFile->store('assets', 'public');
        $extension = strtolower($this->uploadFile->getClientOriginalExtension());

        $asset = Asset::create([
            'user_id' => Auth::id(),
            'category_id' => $this->uploadCategoryId,
            'title' => $this->uploadTitle,
            'file_path' => $path,
            'thumbnail_path' => in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true) ? $path : null,
            'file_type' => $extension ?: strtolower($this->uploadFile->getClientOriginalName()),
            'file_size' => (int) ceil($this->uploadFile->getSize() / 1024),
            'description' => $this->uploadDescription,
        ]);

        $asset->tags()->sync($this->uploadTagIds);

        $this->resetUploadForm();
        session()->flash('success', 'Aset berhasil diunggah dan sudah tampil di galeri.');
        $this->dispatch('close-gallery-upload');
        $this->resetPage();
    }

    public function resetUploadForm(): void
    {
        $this->reset(['uploadTitle', 'uploadDescription', 'uploadCategoryId', 'uploadTagIds', 'uploadFile']);
        $this->resetValidation();
    }

    public function removeUploadFile(): void
    {
        $this->reset('uploadFile');
        $this->resetValidation('uploadFile');
    }

    public function createCategory(): void
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $data = $this->validate([
            'customCategoryName' => ['required', 'string', 'min:3', 'max:50', 'unique:categories,name'],
            'customCategoryDescription' => ['nullable', 'string', 'max:255'],
        ]);

        $category = Category::create([
            'name' => $data['customCategoryName'],
            'description' => $data['customCategoryDescription'],
        ]);

        $this->uploadCategoryId = (string) $category->id;
        $this->reset(['customCategoryName', 'customCategoryDescription']);
        $this->resetValidation();
        $this->categoryModal = false;
    }

    public function createTag(): void
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $data = $this->validate([
            'customTagName' => ['required', 'string', 'min:2', 'max:30', 'unique:tags,name'],
        ]);

        $tag = Tag::create(['name' => $data['customTagName']]);

        $this->uploadTagIds[] = (string) $tag->id;
        $this->reset('customTagName');
        $this->resetValidation();
        $this->tagModal = false;
    }

    public function openCategoryModal(): void
    {
        $this->reset(['customCategoryName', 'customCategoryDescription']);
        $this->resetValidation();
        $this->categoryModal = true;
    }

    public function closeCategoryModal(): void
    {
        $this->categoryModal = false;
    }

    public function openTagModal(): void
    {
        $this->reset('customTagName');
        $this->resetValidation();
        $this->tagModal = true;
    }

    public function closeTagModal(): void
    {
        $this->tagModal = false;
    }

    public function updatedSelectAll($value): void
    {
        if ($value) {
            $assets = Asset::when($this->search, function ($query) {
                $query->where(function ($query) {
                    $query->where('title', 'like', '%'.$this->search.'%')
                        ->orWhereHas('tags', function ($query) {
                            $query->where('name', 'like', '%'.$this->search.'%');
                        });
                });
            })
                ->when($this->selectedCategory, function ($query) {
                    $query->where('category_id', $this->selectedCategory);
                })
                ->when($this->selectedType, function ($query) {
                    $query->where('file_type', $this->selectedType);
                })
                ->pluck('id')
                ->toArray();

            $this->selectedAssetIds = array_map('strval', $assets);
        } else {
            $this->selectedAssetIds = [];
        }
    }

    public function bulkDownload()
    {
        if (empty($this->selectedAssetIds)) {
            session()->flash('error', 'Silakan pilih minimal 1 aset.');

            return null;
        }

        $idsString = implode(',', $this->selectedAssetIds);
        $this->selectedAssetIds = [];
        $this->selectAll = false;

        return redirect()->route('assets.bulk-download', ['ids' => $idsString]);
    }

    public function bulkDelete(): void
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        if (empty($this->selectedAssetIds)) {
            session()->flash('error', 'Silakan pilih minimal 1 aset.');

            return;
        }

        $assets = Asset::whereIn('id', $this->selectedAssetIds)->get();
        foreach ($assets as $asset) {
            $paths = array_filter([$asset->file_path, $asset->thumbnail_path]);
            Storage::disk('public')->delete($paths);
            $asset->delete();
        }

        $this->selectedAssetIds = [];
        $this->selectAll = false;
        session()->flash('success', 'Aset-aset terpilih berhasil dihapus.');
    }

    public function openBulkEditModal(): void
    {
        if (empty($this->selectedAssetIds)) {
            session()->flash('error', 'Silakan pilih minimal 1 aset.');

            return;
        }

        $this->bulkCategoryId = '';
        $this->bulkTagIds = [];
        $this->resetValidation();
        $this->bulkEditModal = true;
    }

    public function closeBulkEditModal(): void
    {
        $this->bulkEditModal = false;
    }

    public function saveBulkEdit(): void
    {
        $this->validate([
            'bulkCategoryId' => ['required', 'integer', 'exists:categories,id'],
            'bulkTagIds' => ['array'],
            'bulkTagIds.*' => ['integer', 'exists:tags,id'],
        ]);

        $assets = Asset::whereIn('id', $this->selectedAssetIds)->get();
        foreach ($assets as $asset) {
            $asset->update([
                'category_id' => $this->bulkCategoryId,
            ]);

            if (! empty($this->bulkTagIds)) {
                $asset->tags()->sync($this->bulkTagIds);
            }
        }

        $this->selectedAssetIds = [];
        $this->selectAll = false;
        $this->bulkEditModal = false;
        session()->flash('success', 'Kategori/tag aset terpilih berhasil diperbarui.');
    }

    public function toggleUploadTab(bool $isBulk): void
    {
        $this->isBulkUpload = $isBulk;
        $this->resetValidation();
    }

    public function removeBulkFile(int $index): void
    {
        if (isset($this->bulkFiles[$index])) {
            array_splice($this->bulkFiles, $index, 1);
        }
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'selectedCategory', 'selectedType', 'sort']);
    }

    public function cancelSelection(): void
    {
        $this->selectedAssetIds = [];
        $this->selectAll = false;
    }

    public function saveBulkUpload(): void
    {
        abort_unless(in_array(Auth::user()->role, ['admin', 'user'], true), 403);

        $this->validate([
            'bulkFiles' => ['required', 'array', 'min:1'],
            'bulkFiles.*' => ['file', 'mimes:jpg,jpeg,png,webp,gif,pdf,psd,cdr,zip,doc,docx,xls,xlsx,ppt,pptx,mp4', 'max:102400'],
            'uploadCategoryId' => ['required', 'integer', 'exists:categories,id'],
            'uploadTagIds' => ['array'],
            'uploadTagIds.*' => ['integer', 'exists:tags,id'],
        ]);

        $totalSize = 0;
        foreach ($this->bulkFiles as $file) {
            $totalSize += $file->getSize();
        }
        $maxTotal = 100 * 1024 * 1024;
        if ($totalSize > $maxTotal) {
            $this->addError('bulkFiles', 'Total ukuran semua file tidak boleh melebihi 100 MB.');

            return;
        }

        foreach ($this->bulkFiles as $file) {
            $path = $file->store('assets', 'public');
            $extension = strtolower($file->getClientOriginalExtension());
            $originalName = $file->getClientOriginalName();

            // Generate clean title
            $title = pathinfo($originalName, PATHINFO_FILENAME);
            $title = str_replace(['-', '_'], ' ', $title);
            $title = ucwords($title);

            $asset = Asset::create([
                'user_id' => Auth::id(),
                'category_id' => $this->uploadCategoryId,
                'title' => $title,
                'file_path' => $path,
                'thumbnail_path' => in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true) ? $path : null,
                'file_type' => $extension ?: strtolower($originalName),
                'file_size' => (int) ceil($file->getSize() / 1024),
                'description' => $this->uploadDescription,
            ]);

            $asset->tags()->sync($this->uploadTagIds);
        }

        $this->resetUploadForm();
        $this->reset(['bulkFiles', 'isBulkUpload']);
        session()->flash('success', 'Semua berkas berhasil diunggah secara massal.');
        $this->dispatch('close-gallery-upload');
        $this->resetPage();
    }
}
