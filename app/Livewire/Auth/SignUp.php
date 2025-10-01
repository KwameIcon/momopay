<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Validate;
use Livewire\Component;

class SignUp extends Component
{

    // track errors
    private bool $isError = false;


    #[Validate('required|string|min:3|max:255')]
    public $name;

    #[Validate('required|string|email|max:255|unique:users,email')]
    public $email;

    #[Validate('required|string|min:8|max:255|confirmed')]
    public $password;

    // Password confirmation field
    public $password_confirmation;

    public function register()
    {


        // Get the user name
        $name = $this->name;

        // Get the user email
        $email = $this->email;

        // Get the user password
        $password = $this->password;


        // Create a new user
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
        ]);

        $this->reset(['name', 'email', 'password', 'password_confirmation']);
        


        try {
            $user->sendEmailVerificationNotification();
            session()->flash('success', 'Verification link sent! Please check your email.');
        } catch (\Throwable $th) {
            Log::error('Error sending email verification: ' . $th->getMessage());
            session()->flash('error', 'Failed to send verification email. Please try again later.');
            $this->isError = true;
        }
    }
    public function submit()
    {
        $this->validate();

        // Registration logic here
        $this->register();

        // Redirect to the email verification notice page if there is no error 
        if (!$this->isError) {
            session()->flash('success', 'Registration successful! Redirecting to verification page...');
            // return redirect()->route('verification.notice');
            $this->js("setTimeout(function() { window.location.href = '/email/verify'; }, 2000);");
            return;
        }
    }

    public function render()
    {
        return view('livewire.auth.sign-up');
    }
}
