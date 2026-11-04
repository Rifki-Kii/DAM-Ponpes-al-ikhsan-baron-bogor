<?php

namespace App\Livewire\Asset;

use App\Models\Asset;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Title('Upload Aset - DAM Ponpes')]
#[Layout('Livewire.layout.App')]
class UploadAsset extends Component
{
    use WithFileUploads;

    public $title = '';

    public $description = '';

    public $categoryId = '';

    public array $tagIds = [];

    public $file;

    public string $customCategoryName = '';

    public string $customCategoryDescription = '';

    public string $customTagName = '';

    protected function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'categoryId' => ['required', 'integer', 'exists:categories,id'],
            'tagIds' => ['array'],
            'tagIds.*' => ['integer', 'exists:tags,id'],
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,gif,pdf,psd,cdr,zip,doc,docx,xls,xlsx,ppt,pptx,mp4', 'max:51200'],
        ];
    }

    public function saveAsset(): void
    {
        abort_unless(in_array(Auth::user()->role, ['admin', 'user'], true), 403);

        $this->validate();

        $path = $this->file->store('assets', 'public');
        $extension = strtolower($this->file->getClientOriginalExtension());
        $fileType = $extension ?: strtolower($this->file->getClientOriginalName());

        $asset = Asset::create([
            'user_id' => Auth::id(),
            'category_id' => $this->categoryId,
            'title' => $this->title,
            'file_path' => $path,
            'thumbnail_path' => in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true) ? $path : null,
            'file_type' => $fileType,
            'file_size' => (int) ceil($this->file->getSize() / 1024),
            'description' => $this->description,
        ]);

        $asset->tags()->sync($this->tagIds);

        session()->flash('success', 'Aset berhasil diunggah.');
        $this->reset(['title', 'description', 'categoryId', 'tagIds', 'file']);
    }

    public function removeFile(): void
    {
        $this->reset('file');
        $this->resetValidation('file');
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

        $this->categoryId = (string) $category->id;
        $this->reset(['customCategoryName', 'customCategoryDescription']);
        $this->resetValidation();
        $this->dispatch('close-upload-modal', modal: 'category');
    }

    public function createTag(): void
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $data = $this->validate([
            'customTagName' => ['required', 'string', 'min:2', 'max:30', 'unique:tags,name'],
        ]);

        $tag = Tag::create(['name' => $data['customTagName']]);

        $this->tagIds[] = (string) $tag->id;
        $this->reset('customTagName');
        $this->resetValidation();
        $this->dispatch('close-upload-modal', modal: 'tag');
    }

    public function render()
    {
        return view('Livewire.section.UploadAsset', [
            'categories' => Category::orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->get(),
        ]);
    }
}
