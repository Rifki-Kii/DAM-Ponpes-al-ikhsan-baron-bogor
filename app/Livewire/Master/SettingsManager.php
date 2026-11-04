<?php

namespace App\Livewire\Master;

use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Setting - DAM Ponpes')]
#[Layout('Livewire.layout.App')]
class SettingsManager extends Component
{
    public string $categoryName = '';

    public string $categoryDescription = '';

    public ?int $categoryId = null;

    public ?int $categoryDeleteId = null;

    public string $tagName = '';

    public ?int $tagId = null;

    public ?int $tagDeleteId = null;

    public function mount(): void
    {
        abort_unless(Auth::user()->role === 'admin', 403);
    }

    protected function categoryRules(): array
    {
        return [
            'categoryName' => ['required', 'string', 'min:3', 'max:50'],
            'categoryDescription' => ['nullable', 'string', 'max:255'],
        ];
    }

    protected function tagRules(): array
    {
        return [
            'tagName' => ['required', 'string', 'min:2', 'max:30', 'unique:tags,name,'.($this->tagId ?: 'NULL').',id'],
        ];
    }

    public function saveCategory(): void
    {
        $this->validate($this->categoryRules());

        Category::updateOrCreate(
            ['id' => $this->categoryId],
            ['name' => $this->categoryName, 'description' => $this->categoryDescription],
        );

        session()->flash('success', $this->categoryId ? 'Kategori berhasil diperbarui.' : 'Kategori berhasil ditambahkan.');
        $this->resetCategory();
        $this->dispatch('close-settings-modal', modal: 'category');
    }

    public function editCategory(int $id): void
    {
        $category = Category::findOrFail($id);
        $this->categoryId = $category->id;
        $this->categoryName = $category->name;
        $this->categoryDescription = $category->description ?? '';
    }

    public function deleteCategory(int $id): void
    {
        Category::findOrFail($id)->delete();
        $this->categoryDeleteId = null;
        session()->flash('success', 'Kategori berhasil dihapus.');
    }

    public function prepareDeleteCategory(int $id): void
    {
        $this->categoryDeleteId = $id;
    }

    public function resetCategory(): void
    {
        $this->reset(['categoryName', 'categoryDescription', 'categoryId']);
        $this->resetValidation();
    }

    public function saveTag(): void
    {
        $this->validate($this->tagRules());

        Tag::updateOrCreate(
            ['id' => $this->tagId],
            ['name' => $this->tagName],
        );

        session()->flash('success', $this->tagId ? 'Tag berhasil diperbarui.' : 'Tag berhasil ditambahkan.');
        $this->resetTag();
        $this->dispatch('close-settings-modal', modal: 'tag');
    }

    public function editTag(int $id): void
    {
        $tag = Tag::findOrFail($id);
        $this->tagId = $tag->id;
        $this->tagName = $tag->name;
    }

    public function deleteTag(int $id): void
    {
        Tag::findOrFail($id)->delete();
        $this->tagDeleteId = null;
        session()->flash('success', 'Tag berhasil dihapus.');
    }

    public function prepareDeleteTag(int $id): void
    {
        $this->tagDeleteId = $id;
    }

    public function resetTag(): void
    {
        $this->reset(['tagName', 'tagId']);
        $this->resetValidation();
    }

    public function render()
    {
        return view('Livewire.section.SettingsManager', [
            'categories' => Category::latest()->get(),
            'tags' => Tag::latest()->get(),
        ]);
    }
}
