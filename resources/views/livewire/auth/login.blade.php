<div class="w-full space-y-8">

    <!-- Headline -->
    <h2 class="text-xl font-semibold text-gray-800 text-center">Welcome Back</h2>
    <p class="text-gray-500 text-sm text-center mb-6">Login to your account</p>

    <!-- Form -->
    <form action="#" method="POST" wire:submit.prevent="submit" class="space-y-4">

        {{-- loading message --}}
        <div wire:loading wire:animating wire:target="submit"
            class="w-full text-center p-4 mb-4 text-sm text-cyan-700 bg-blue-50 rounded-lg" role="alert">
            <span class="font-medium">Validating your credentials...</span>
        </div>

        {{-- validation messages --}}
        @if (session()->has('error'))
            <div wire:loading.remove x-data="{ visible: true }" x-init="setTimeout(() => { visible = false }, 5000)" x-show="visible"
                x-transition:leave.duration.500ms
                class="p-4 mb-4 text-sm text-center text-red-700 bg-red-100 rounded-lg" role="alert">
                <span class="font-medium">{{ session('error') }}</span>
            </div>
        @endif
        @if (session()->has('success'))
            <div class="p-4 mb-4 text-sm text-center text-green-700 bg-green-100 rounded-lg" role="alert">
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif





        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
            <input type="email" id="email" name="email" placeholder="you@example.com" wire:model="email"
                class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400 outline-none">
            @error('email')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
            <input type="password" id="password" name="password" placeholder="••••••••" wire:model="password"
                class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400 outline-none">
            @error('password')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <!-- Login Button -->
        <button type="submit"
            class="w-full bg-cyan-500 hover:bg-cyan-600 text-white font-semibold py-2.5 rounded-lg transition-colors">
            <span wire:loading.remove wire:target="submit">Login</span>
            <span wire:loading wire:target="submit">Logging in...</span>
        </button>
    </form>

    <!-- Links -->
    <div class="mt-4 flex justify-center text-sm">
        {{-- <a href="#" class="text-cyan-500 hover:underline">Forgot Password?</a> --}}
        <span>Don't have an account?</span>
        <a wire:navigate href="{{ route('register') }}" class="text-cyan-500 hover:underline hover:cursor-pointer ml-1">Sign
            Up</a>
    </div>
</div>
