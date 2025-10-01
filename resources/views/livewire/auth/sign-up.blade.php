<div class="w-full space-y-8">
    <h2 class="text-xl font-semibold text-gray-800 text-center">Create Account</h2>
    <p class="text-gray-500 text-sm text-center mb-6">Sign up to get started</p>

    <form wire:submit="submit" class="space-y-4">

        {{-- message --}}
        <div wire:loading wire:animating wire:target="submit" class="w-full text-center p-4 mb-4 text-sm text-cyan-700 bg-blue-100 rounded-lg" role="alert">
            <span class="font-medium">Processing your registration...</span>
        </div>

        @if (session()->has('success'))
            <div wire:loading.remove class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg" role="alert">
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        @if (session()->has('error'))
            <div wire:loading.remove x-data="{ visible: true }" x-init="setTimeout(() => { visible = false }, 5000)" x-show="visible" x-transition:leave.duration.500ms
                class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg" role="alert">
                <span class="font-medium">{{ session('error') }}</span>
            </div>
        @endif

        <div>
            <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
            <input wire:model="name" type="text" id="name" name="name" placeholder="John Doe"
                class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400 outline-none">
            @error('name')
                <span class="text-red-500 text-xs">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
            <input wire:model="email" type="email" id="email" name="email" placeholder="you@example.com"
                class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400 outline-none">
            @error('email')
                <span class="text-red-500 text-xs">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
            <input wire:model="password" type="password" id="password" name="password" placeholder="••••••••"
                class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400 outline-none">
            @error('password')
                <span class="text-red-500 text-xs">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm Password</label>
            <input wire:model="password_confirmation" type="password" id="password_confirmation"
                name="password_confirmation" placeholder="••••••••"
                class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400 outline-none">
            @error('password_confirmation')
                <span class="text-red-500 text-xs">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" wire:loading.attr="disabled" wire:target="submit"
            class="w-full bg-cyan-500 hover:bg-cyan-600 text-white font-semibold py-2.5 rounded-lg transition-colors hover:cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center">
            <span wire:loading.remove target="submit">Sign Up</span>
            <div wire:loading wire:target="submit" class="flex flex-row items-center justify-center gap-2">
                <span class = "w-fit">Processing...</span>
            </div>
        </button>
    </form>

    <div class="mt-4 text-center text-sm">
        <p class="text-gray-600">Already have an account?
            <a wire:navigate href="{{ route('login') }}" class="text-cyan-500 hover:underline font-medium">Login</a>
        </p>
    </div>
</div>
