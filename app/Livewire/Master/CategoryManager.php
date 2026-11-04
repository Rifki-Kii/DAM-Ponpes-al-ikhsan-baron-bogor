<?php

namespace App\Livewire\Master;

use App\Models\Category;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Kelola Kategori - DAM Ponpes')]
#[Layout('Livewire.layout.App')]
class CategoryManager extends Component
{
    use WithPagination;

    public $name = '';

    public $description = '';

    public $categoryId = null;

    public $isEdit = false;

    protected $rules = [
        'name' => 'required|min:3|max:50',
        'description' => 'nullable|max:255',
    ];

    public function __invoke()
    {
        return $this->render();
    }

    public function render()
    {
        return view('Livewire.section.CategoryManager', [
            'categories' => Category::latest()->paginate(5),
            'name' => $this->name,
            'description' => $this->description,
            'isEdit' => $this->isEdit,
        ])->layout('Livewire.layout.App');
    }

    public function resetFields()
    {
        $this->name = '';
        $this->description = '';
        $this->categoryId = null;
        $this->isEdit = false;
    }

    public function store()
    {
        $this->validate();

        Category::create([
            'name' => $this->name,
            'description' => $this->description,
        ]);

        session()->flash('success', 'Kategori berhasil ditambahkan!');
        $this->resetFields();
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        $this->categoryId = $category->id;
        $this->name = $category->name;
        $this->description = $category->description;
        $this->isEdit = true;
    }

    public function update()
    {
        $this->validate();

        if ($this->categoryId) {
            Category::findOrFail($this->categoryId)->update([
                'name' => $this->name,
                'description' => $this->description,
            ]);

            session()->flash('success', 'Kategori berhasil diperbarui!');
            $this->resetFields();
        }
    }

    public function delete($id)
    {
        Category::findOrFail($id)->delete();
        session()->flash('success', 'Kategori berhasil dihapus!');
    }
}
