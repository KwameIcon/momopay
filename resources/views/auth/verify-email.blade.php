<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Verify Email</title>
    @vite('resources/css/app.css')
    <!-- Load Alpine.js for dynamic functionality -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @livewireStyles
</head>

<body
    class="antialiased w-screen h-screen flex items-center justify-center bg-gray-100 selection:bg-cyan-500 selection:text-white">

    <div x-data="{
        isVerified: new URLSearchParams(window.location.search).get('verified') === '1',
        countdown: 5,
        init() {
            if (this.isVerified) {
                // Start countdown and redirection only if verification was successful
                let timer = setInterval(() => {
                    this.countdown--;
                    if (this.countdown <= 0) {
                        clearInterval(timer);
                        window.location.href = '{{ route('login') }}'; // Redirect to login
                    }
                }, 1000);
            }
        }
    }" class="w-full max-w-md p-8 space-y-6 bg-white shadow-xl rounded-xl">

        <div class="text-center">
            <h2 class="text-2xl font-bold text-gray-900"
                x-text="isVerified ? 'Verification Successful!' : 'Verify Your Email Address'">
                Verify Your Email Address
            </h2>
        </div>

        <!-- Flash Messages (Combined Success/Error/Resent) -->
        <template x-if="!isVerified">
            <div class="p-4 mb-4 text-center text-sm text-green-700 bg-green-100 border border-green-200 rounded-lg"
                role="alert">
                Email verification link has been sent to your email address.
            </div>
        </template>

        <!-- Dynamic Content Area -->
        <div class="text-sm text-gray-600 space-y-4 text-center">

            <!-- State 2: Verification Successful -->
            <template x-if="isVerified">
                <div>
                    <p class="text-green-600 font-semibold text-lg mb-4">
                        🎉 Success! Your email has been verified.
                    </p>
                    <p>
                        You will be automatically redirected to the login page in <span class="font-bold text-cyan-600"
                            x-text="countdown">5</span> seconds.
                    </p>
                    <p class="mt-4">
                        <a href="{{ route('login') }}" class="text-cyan-600 hover:text-cyan-700 hover:underline">
                            Click here to log in now.
                        </a>
                    </p>
                </div>
            </template>

            <!-- State 1 & 3: Waiting for verification / Resend option -->
            <template x-if="!isVerified">
                <div>
                    <p class="text-center">
                        Free to close this tab and click the verification link to activate your account.
                    </p>

                </div>
            </template>
        </div>

    </div>

    @livewireScripts
</body>

</html>
