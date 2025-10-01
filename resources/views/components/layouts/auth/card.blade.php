<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ config('app.name', 'MomoPay') }}</title>

    <title>Paystack Livewire Demo</title>
    {{-- Sets the page title. --}}

    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Ensures responsive scaling on mobile devices. --}}

    @vite(['resources/css/app.css']) {{-- or link compiled css --}}
    {{-- Loads the main CSS file using Vite. --}}

    @livewireStyles
    {{-- Includes Livewire's required CSS styles. --}}

</head>

<body class="min-h-screen lg:h-screen w-screen overflow-hidden relative selection:bg-amber-700 selection:text-white">

    <div class="font-sans text-gray-900 antialiased w-[min(90%,600px)] h-auto m-auto relative">

        {{-- Back home --}}
        <a href="{{ route('welcome') }}"
            class="absolute top-4 left-[46%] text-sm text-cyan-500 hover:underline hover:cursor-pointer">&larr; Home</a>

        {{-- Card Container --}}

        <div class="h-full flex flex-col sm:justify-center items-center gap-5 pt-6 sm:pt-0">
            <div>
                <img src="{{ asset('images/Logo/download.png') }}" class="w-20 h-20" alt="Logo" />
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4">
                @yield('content')
            </div>
        </div>
    </div>

</body>

</html>
