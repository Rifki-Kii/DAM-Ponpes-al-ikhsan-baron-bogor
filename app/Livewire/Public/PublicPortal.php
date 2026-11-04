<?php

namespace App\Livewire\Public;

use App\Models\Asset;
use App\Models\Category;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Portal Aset Publik - Ponpes Al Ikhsan Baron')]
#[Layout('Livewire.layout.Public')]
class PublicPortal extends Component
{
    use WithPagination;

    public $search = '';

    public $selectedCategory = '';

    public $selectedType = '';

    public $sort = 'latest';

    public function render()
    {
        $assets = Asset::with(['category', 'tags'])
            ->where('is_public', true)
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('title', 'like', '%'.$this->search.'%')
                        ->orWhereHas('tags', fn ($q) => $q->where('name', 'like', '%'.$this->search.'%'));
                });
            })
            ->when($this->selectedCategory, fn ($q) => $q->where('category_id', $this->selectedCategory))
            ->when($this->selectedType, fn ($q) => $q->where('file_type', $this->selectedType))
            ->when($this->sort === 'oldest', fn ($q) => $q->oldest(), fn ($q) => $q->latest())
            ->paginate(12);

        return view('Livewire.section.PublicPortal', [
            'assets' => $assets,
            'categories' => Category::has('assets')->orderBy('name')->get(),
            'fileTypes' => Asset::where('is_public', true)->select('file_type')->distinct()->orderBy('file_type')->pluck('file_type'),
            'assetCount' => Asset::where('is_public', true)->count(),
        ]);
    }
}
