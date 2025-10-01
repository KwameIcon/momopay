<?php

namespace App\Livewire\Auth;

use Livewire\Attributes\Validate;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Login extends Component
{
    // Public property to track loading state for the toast component
    public $isLoading = false;

    #[Validate('required|string|email|max:255')]
    public $email;

    #[Validate('required|string|min:8|max:255')]
    public $password;

    public function submit()
    {
        $this->validate();

        $this->isLoading = true;

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            session()->regenerate();

            session()->flash('success', 'Login successful! Redirecting...');

            $this->reset(['email', 'password']);
            $this->isLoading = false;

            
            $this->js("setTimeout(function() { window.location.href = '/dashboard'; }, 1500);");

            return;
        } else {
            session()->flash('error', 'Invalid email or password.');
        }

        $this->isLoading = false;
    }


    public function render()
    {
        return view('livewire.auth.login');
    }
}
