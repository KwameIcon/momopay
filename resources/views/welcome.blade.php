<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MomoPay Welcome</title>
    @vite(['resources/css/app.css'])
    @livewireStyles
</head>
<body class="flex items-center justify-center min-h-screen bg-gradient-to-br from-cyan-50 to-white">
  
  <div class="text-center max-w-md p-8">
    
    <!-- Logo -->
    <h1 class="text-4xl font-extrabold text-cyan-500 mb-4">MomoPay</h1>
    
    <!-- Headline -->
    <h2 class="text-2xl font-semibold text-gray-800 mb-2">Welcome to MomoPay</h2>
    <p class="text-gray-600 mb-8">Fast, secure, and easy payments at your fingertips.</p>

    <!-- Buttons -->
    <div class="space-y-4">
      <a wire:navigate href="{{ route('login') }}"
        class="block w-full bg-cyan-500 hover:bg-cyan-600 text-white font-semibold py-3 rounded-lg transition-colors">
        Login
      </a>
      <a wire:navigate href="{{ route('register') }}"
        class="block w-full border border-cyan-500 text-cyan-500 hover:bg-cyan-50 font-semibold py-3 rounded-lg transition-colors">
        Sign Up
      </a>
    </div>

    <!-- Footer -->
    <p class="mt-8 text-xs text-gray-400">&copy; 2025 MomoPay. All rights reserved.</p>
  </div>

</body>
</html>
