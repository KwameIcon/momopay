<!doctype html>
<html>

<head>

    <meta charset="utf-8">
    <title>Paystack Livewire Demo</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Ensures responsive scaling on mobile devices. --}}

    @vite(['resources/css/app.css']) {{-- or link compiled css --}}
    {{-- Loads the main CSS file using Vite. --}}

    @livewireStyles
    {{-- Includes Livewire's required CSS styles. --}}

</head>

<body
    class="bg-gray-50 min-h-screen lg:h-screen w-screen overflow-hidden relative selection:bg-amber-700 selection:text-white">

    <nav class="bg-cyan-600 shadow rounded-bl-full rounded-br-full">
        {{-- Navigation bar with white background and shadow. --}}

        <div class="container mx-auto p-4 flex justify-between items-center w-10/12">
            {{-- Container centers content, adds padding, and uses flexbox for layout. --}}

            <div class="font-bold text-2xl text-white">MomoPay</div>
            {{-- Displays the site name in bold. --}}

            <div>
                @php
                    // Get the first user from the database
                    $firstUser = \App\Models\User::first();
                @endphp

                @if ($firstUser)
                    <span class="text-white/60">Welcome </span>
                    <span class="font-bold text-white">{{ $firstUser->name }}</span>
                @else
                    <span class="text-white/70">No Users Found</span>
                @endif
            </div>

            <form action="{{ route('logout') }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to logout?');">
                @csrf
                <button type="submit" class="px-3 text-gray-400 font-bold lg:-mr-96 transition-colors duration-300 ease-in-out hover:text-red-700 cursor-pointer">
                    Logout
                </button>
            </form>


        </div>
    </nav>
    {{-- Closes the navigation bar. --}}

    <main class="py-8 w-screen min-h-screen lg:h-screen overflow-hidden">
        {{-- Main content area with vertical padding. --}}

        <div class="w-full h-5/6 container mx-auto">
            {{-- Centers content and sets max width. --}}

            @if (session('message'))
                {{-- Checks if a session 'message' exists. --}}

                <div class="bg-green-100 p-3 rounded mb-4">{{ session('message') }}</div>
                {{-- Displays the message in a styled green alert box. --}}
            @endif

            @if (session('error'))
                {{-- Checks if a session 'error' exists. --}}

                <div class="bg-red-100 p-3 rounded mb-4">{{ session('error') }}</div>
                {{-- Displays the error in a styled red alert box. --}}
            @endif

            @yield('content')
            {{-- Placeholder for child view content. --}}

        </div>
    </main>
    {{-- Closes the main content area. --}}
    <footer
        class="absolute bottom-0 w-full p-4 flex justify-center items-center  bg-cyan-600 shadow rounded-tl-full rounded-tr-full">
        <small class="text-white">&copy; 2023 MomoPay</small>
    </footer>

    @livewireScripts
    {{-- Loads Livewire's required JavaScript. --}}

    <script src="https://js.paystack.co/v1/inline.js"></script> {{-- optional --}}
    {{-- Loads Paystack's inline payment JavaScript library. --}}

</body>
{{-- Closes the body. --}}

</html>
{{-- Closes the HTML document. --}}
