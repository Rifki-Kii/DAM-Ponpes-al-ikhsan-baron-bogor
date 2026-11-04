<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Login - DAM Ponpes Al Ikhsan')]
#[Layout('Livewire.layout.Guest')]
class Login extends Component
{
    public $username = '';

    public $password = '';

    public $remember = false;

    protected $rules = [
        'username' => 'required|min:6',
        'password' => 'required|min:6',
    ];

    protected $messages = [
        'username.required' => 'Username wajib diisi.',
        'username.min' => 'Username minimal 6 karakter.',
        'password.required' => 'Password wajib diisi.',
        'password.min' => 'Password minimal 6 karakter.',
    ];

    public function authenticate()
    {
        $this->validate();

        if (Auth::attempt(['username' => $this->username, 'password' => $this->password], $this->remember)) {
            session()->regenerate();

            return $this->redirect('/dashboard', navigate: true);
        }

        $this->addError('username', 'Username atau password yang Anda masukkan salah.');
        $this->password = '';
    }

    public function render()
    {
        return view('Livewire.Auth.Login');
    }
}
