<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Pengguna - DAM Ponpes')]
#[Layout('Livewire.layout.App')]
class UserManager extends Component
{
    use WithPagination;

    public $name = '';

    public $username = '';

    public $password = '';

    public $role = 'admin';

    public $userId = null;

    public $isEdit = false;

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'username' => ['required', 'min:6', 'max:50', 'unique:users,username,'.($this->userId ?: 'NULL').',id'],
            'password' => [$this->isEdit ? 'nullable' : 'required', 'string', 'min:6', 'max:72'],
            'role' => ['required', 'in:admin,user'],
        ];
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'username' => strtolower(trim($this->username)),
            'role' => $this->role,
        ];

        if ($this->password !== '') {
            $data['password'] = Hash::make($this->password);
        }

        User::updateOrCreate(['id' => $this->userId], $data);
        session()->flash('success', $this->isEdit ? 'Pengguna berhasil diperbarui.' : 'Pengguna berhasil ditambahkan.');
        $this->resetFields();
    }

    public function edit($id): void
    {
        $user = User::findOrFail($id);
        $this->userId = $user->id;
        $this->name = $user->name;
        $this->username = $user->username;
        $this->role = $user->role;
        $this->password = '';
        $this->isEdit = true;
    }

    public function delete($id): void
    {
        abort_if((int) $id === (int) Auth::id(), 422, 'Akun yang sedang digunakan tidak dapat dihapus.');
        User::findOrFail($id)->delete();
        session()->flash('success', 'Pengguna berhasil dihapus.');
    }

    public function resetFields(): void
    {
        $this->reset(['name', 'username', 'password', 'userId', 'isEdit']);
        $this->role = 'admin';
        $this->resetValidation();
    }

    public function render()
    {
        return view('Livewire.section.UserManager', [
            'users' => User::latest()->paginate(10),
        ]);
    }
}
