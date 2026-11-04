<?php

namespace App\Livewire\Master;

use App\Models\Collection;
use App\Models\ShareLink;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Kelola Koleksi - DAM Ponpes')]
#[Layout('Livewire.layout.App')]
class CollectionManager extends Component
{
    use WithPagination;

    public $name = '';

    public $description = '';

    public bool $is_public = false;

    public $collectionId = null;

    public bool $isEdit = false;

    public bool $showFormModal = false;

    // Sharing Links
    public bool $shareModal = false;

    public $shareDuration = '7'; // days

    public $sharePassword = '';

    public string $generatedShareUrl = '';

    public ?int $selectedCollectionForShareId = null;

    // View Collection Assets
    public bool $viewModal = false;

    public ?Collection $viewingCollection = null;

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
            'is_public' => ['boolean'],
        ];
    }

    public function openCreateModal(): void
    {
        $this->resetFields();
        $this->showFormModal = true;
    }

    public function store(): void
    {
        $this->validate();

        Collection::create([
            'name' => $this->name,
            'description' => $this->description,
            'is_public' => $this->is_public,
            'user_id' => Auth::id(),
        ]);

        session()->flash('success', 'Koleksi berhasil dibuat.');
        $this->resetFields();
        $this->showFormModal = false;
    }

    public function edit(int $id): void
    {
        $collection = Collection::findOrFail($id);

        // Batasi edit hanya untuk pemilik koleksi atau admin
        if (Auth::user()->role !== 'admin' && $collection->user_id !== Auth::id()) {
            session()->flash('error', 'Anda hanya dapat mengedit koleksi milik Anda sendiri.');

            return;
        }

        $this->collectionId = $collection->id;
        $this->name = $collection->name;
        $this->description = $collection->description;
        $this->is_public = $collection->is_public;
        $this->isEdit = true;
        $this->showFormModal = true;
    }

    public function update(): void
    {
        $this->validate();

        if ($this->collectionId) {
            $collection = Collection::findOrFail($this->collectionId);

            if (Auth::user()->role !== 'admin' && $collection->user_id !== Auth::id()) {
                session()->flash('error', 'Anda hanya dapat mengedit koleksi milik Anda sendiri.');

                return;
            }

            $collection->update([
                'name' => $this->name,
                'description' => $this->description,
                'is_public' => $this->is_public,
            ]);

            session()->flash('success', 'Koleksi berhasil diperbarui.');
            $this->resetFields();
            $this->showFormModal = false;
        }
    }

    public function delete(int $id): void
    {
        $collection = Collection::findOrFail($id);

        if (Auth::user()->role !== 'admin' && $collection->user_id !== Auth::id()) {
            session()->flash('error', 'Anda hanya dapat menghapus koleksi milik Anda sendiri.');

            return;
        }

        $collection->delete();
        session()->flash('success', 'Koleksi berhasil dihapus.');
    }

    public function resetFields(): void
    {
        $this->reset(['name', 'description', 'is_public', 'collectionId', 'isEdit']);
        $this->resetValidation();
    }

    public function openShareModal(int $id): void
    {
        $this->selectedCollectionForShareId = $id;
        $this->sharePassword = '';
        $this->generatedShareUrl = '';
        $this->shareModal = true;
    }

    public function viewCollection(int $id): void
    {
        $this->viewingCollection = Collection::with(['assets' => function ($query) {
            $query->latest();
        }, 'assets.category', 'user'])->findOrFail($id);
        $this->viewModal = true;
    }

    public function closeViewModal(): void
    {
        $this->viewModal = false;
        $this->viewingCollection = null;
    }

    public function generateShareLink(): void
    {
        $collection = Collection::findOrFail($this->selectedCollectionForShareId);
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
            'shareable_type' => Collection::class,
            'shareable_id' => $collection->id,
            'password' => $passwordHash,
            'expires_at' => $expiryDate,
        ]);

        $this->generatedShareUrl = route('share.show', $token);
        $this->sharePassword = '';
    }

    public function render()
    {
        $query = Collection::with('user', 'assets');

        // Jika bukan admin, hanya tampilkan koleksi miliknya atau koleksi bertanda publik
        if (Auth::user()->role !== 'admin') {
            $query->where(function ($q) {
                $q->where('user_id', Auth::id())
                    ->orWhere('is_public', true);
            });
        }

        return view('Livewire.section.CollectionManager', [
            'collections' => $query->latest()->paginate(10),
        ]);
    }
}
