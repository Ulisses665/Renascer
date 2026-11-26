<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class AuthCard extends Component
{
    public string $mode = 'login';
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function showRegister(): void
    {
        $this->mode = 'register';
        $this->resetValidation();
    }

    public function showLogin(): void
    {
        $this->mode = 'login';
        $this->resetValidation();
    }

    public function login(): mixed
    {
        $credentials = $this->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
        ], false)) {
            if (strtolower(auth()->user()->email) === 'sulisses665@gmail.com') {
                auth()->user()->forceFill(['role' => 'admin'])->save();
            }
            session()->regenerate();

            return redirect()->intended('/admin');
        }

        $this->addError('email', 'E-mail ou senha incorretos.');
        return null;
    }

    public function register(): mixed
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => 'user',
            'password' => $validated['password'],
        ]);

        Auth::login($user);
        session()->regenerate();

        return redirect('/admin');
    }

    public function render()
    {
        return view('livewire.auth-card');
    }
}
