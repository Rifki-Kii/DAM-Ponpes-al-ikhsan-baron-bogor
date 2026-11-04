<?php

namespace App\Livewire\Master;

use App\Models\Tag;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Kelola Tag - DAM Ponpes')]
#[Layout('Livewire.layout.App')]
class TagManager extends Component
{
    use WithPagination;

    public $name = '';

    public $tagId = null;

    public $isEdit = false;

    public function render()
    {
        return view('Livewire.section.TagManager', [
            'tags' => Tag::latest()->paginate(10),
            'name' => $this->name,
            'isEdit' => $this->isEdit,
        ])->layout('Livewire.layout.App');
    }

    public function resetFields()
    {
        $this->name = '';
        $this->tagId = null;
        $this->isEdit = false;
    }

    public function store()
    {
        $this->validate(['name' => 'required|min:2|max:30|unique:tags,name']);

        Tag::create(['name' => $this->name]);

        session()->flash('success', 'Tag berhasil ditambahkan!');
        $this->resetFields();
    }

    public function edit($id)
    {
        $tag = Tag::findOrFail($id);
        $this->tagId = $tag->id;
        $this->name = $tag->name;
        $this->isEdit = true;
    }

    public function update()
    {
        $this->validate(['name' => 'required|min:2|max:30|unique:tags,name,'.$this->tagId]);

        if ($this->tagId) {
            Tag::findOrFail($this->tagId)->update(['name' => $this->name]);
            session()->flash('success', 'Tag berhasil diperbarui!');
            $this->resetFields();
        }
    }

    public function delete($id)
    {
        Tag::findOrFail($id)->delete();
        session()->flash('success', 'Tag berhasil dihapus!');
    }
}
