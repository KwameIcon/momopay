<div x-data="{ open: @entangle('show') }" x-show="open" x-cloak
     class="fixed inset-0 z-50 flex items-center justify-center">
    <div class="absolute inset-0 bg-black/40" @click="open = false"></div>

    <div class="bg-white rounded-lg shadow p-6 w-[min(92%,420px)] z-10">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold">Withdraw to MoMo</h3>
            <button @click="open = false" class="text-gray-500">&times;</button>
        </div>

        <form wire:submit.prevent="withdraw" class="space-y-4">
            <div>
                <label class="block text-sm text-gray-700">Amount (GHS)</label>
                <input wire:model="amount" type="number" step="0.01" min="1"
                    class="mt-1 w-full px-3 py-2 border rounded" />
                @error('amount') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="block text-sm text-gray-700">Mobile Number</label>
                <input wire:model="phone" placeholder="+23355xxxxxxx"
                    class="mt-1 w-full px-3 py-2 border rounded" />
                @error('phone') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="block text-sm text-gray-700">Provider</label>
                <select wire:model="provider" class="mt-1 w-full px-3 py-2 border rounded">
                    <option value="MTN">MTN</option>
                    <option value="VODAFONE">VODAFONE</option>
                    <option value="AIRTELTIGO">AIRTELTIGO</option>
                </select>
            </div>

            <div class="flex items-center justify-end gap-2">
                <button type="button" @click="open = false" class="px-4 py-2 border rounded">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-yellow-500 text-white rounded" wire:loading.attr="disabled">
                    <span wire:loading.remove>Withdraw</span>
                    <span wire:loading>Processing…</span>
                </button>
            </div>
        </form>
    </div>
</div>
