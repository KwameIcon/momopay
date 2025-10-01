<?php

use App\Livewire\Auth\Login;
use App\Livewire\Auth\SignUp;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    return view('welcome');
})->name('welcome');


// Your routes/web.php file
Route::get('/login', function () {
    return view('auth.login');
})->name('login');


// Logout route
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/login');
})->name('logout');


// The destination route for the link:
Route::get('/sign-up', function () {
    return view('auth.sign-up');
})->name('register');


Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->name('verification.notice');


Route::get('/email/verify/{id}/{hash}', function (Request $request) {
    // Find the user model using the ID from the URL
    $id = $request->route('id');
    $user = User::find($id); 

    
    if (!$user || !hash_equals((string) $request->route('hash'), sha1($user->getEmailForVerification()))) {
        throw new AuthorizationException;
    }

    // 2. Check if user is logged in
    if (!Auth::check() || Auth::id() !== $user->id) {
        Auth::login($user);
    }
    
    // 3. Check if already verified
    if ($user->hasVerifiedEmail()) {
        return redirect(route('login'))->with('status', 'Your email is already verified. Please log in.');
    }

    // 4. Perform verification
    if ($user->markEmailAsVerified()) {
        event(new Verified($user));
    }

    // Success: Redirect to dashboard (standard behavior after verification)
    return redirect(route('verification.notice') . '?verified=1');
})->middleware(['signed'])->name('verification.verify');


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');