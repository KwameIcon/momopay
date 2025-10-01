<div {{ $attributes->merge(['id' => $attributes->get('id', 'toast-placeholder')]) }}
    x-data="{ show: false, message: '', type: '' }" x-init="$watch('show', value => { if (value) setTimeout(() => show = false, 2500) });

Livewire.on('notify', (msg, msgType) => {
    message = msg;
    type = msgType;
    show = true;
});" x-show="show || @js($isLoading)"
    class="fixed top-6 right-6 z-50 transition-all duration-300 ease-out space-y-2">
    <!-- Loader -->
    <div x-show="@js($isLoading)"
        class="flex items-center bg-white shadow-xl rounded-lg px-4 py-3 border border-cyan-400">
        <svg class="animate-spin h-6 w-6 text-cyan-500" xmlns="http://www.w3.org/2000/svg" fill="none"
            viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
            </circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
        </svg>
        <span class="ml-2 text-cyan-500 font-medium">Processing...</span>
    </div>

    <!-- Success/Error Message -->
    <div x-show="message"
        :class="type === 'success' ? 'bg-green-100 border-green-400 text-green-700' : 'bg-red-100 border-red-400 text-red-700'"
        class="flex items-center shadow-xl rounded-lg px-4 py-3 border">
        <span x-text="message"></span>
    </div>
</div>

<script>
    document.addEventListener('livewire:load', function() {
        Livewire.hook('message.processed', (message, component) => {
            if (component.serverMemo.data.session) {
                const sessionData = component.serverMemo.data.session;

                if (sessionData.success) {
                    Livewire.dispatch('notify', sessionData.success, 'success');
                    component.serverMemo.data.session.success = null;
                }

                if (sessionData.error) {
                    Livewire.dispatch('notify', sessionData.error, 'error');
                    component.serverMemo.data.session.error = null;
                }
            }
        });
    });
</script>
