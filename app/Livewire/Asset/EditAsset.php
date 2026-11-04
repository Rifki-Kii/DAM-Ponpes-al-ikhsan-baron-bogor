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

#[Title('Edit Aset - DAM Ponpes')]
#[Layout('Livewire.layout.App')]
class EditAsset extends Component
{
    use WithFileUploads;

    public Asset $asset;

    public string $title = '';

    public string $description = '';

    public string $categoryId = '';

    public array $tagIds = [];

    public $file;

    public function mount(Asset $asset): void
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $this->asset = $asset->load('tags');
        $this->title = $asset->title;
        $this->description = $asset->description ?? '';
        $this->categoryId = (string) $asset->category_id;
        $this->tagIds = $asset->tags->pluck('id')->map(fn (int $id): string => (string) $id)->all();
    }

    protected function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'categoryId' => ['required', 'integer', 'exists:categories,id'],
            'tagIds' => ['array'],
            'tagIds.*' => ['integer', 'exists:tags,id'],
            'file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif,pdf,psd,cdr,zip,doc,docx,xls,xlsx,ppt,pptx,mp4', 'max:51200'],
        ];
    }

    public function updateAsset(): void
    {
        $this->validate();

        $data = [
            'title' => $this->title,
            'description' => $this->description,
            'category_id' => $this->categoryId,
        ];

        if ($this->file) {
            $oldPaths = array_filter([$this->asset->file_path, $this->asset->thumbnail_path]);
            Storage::disk('public')->delete($oldPaths);

            $path = $this->file->store('assets', 'public');
            $extension = strtolower($this->file->getClientOriginalExtension());

            $data['file_path'] = $path;
            $data['thumbnail_path'] = in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true) ? $path : null;
            $data['file_type'] = $extension ?: strtolower($this->file->getClientOriginalName());
            $data['file_size'] = (int) ceil($this->file->getSize() / 1024);
        }

        $this->asset->update($data);
        $this->asset->tags()->sync($this->tagIds);

        session()->flash('success', 'Aset berhasil diperbarui.');
        $this->redirectRoute('assets.show', $this->asset, navigate: true);
    }

    public function render()
    {
        return view('Livewire.section.EditAsset', [
            'categories' => Category::orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->get(),
        ]);
    }
}
