<div
    class="w-[min(90%,600px)] m-auto flex flex-col items-center justify-center gap-5 p-6 bg-white shadow rounded-lg overflow-y-scroll scrollbar-hide">
    {{-- Main container --}}
    <h1 class="text-2xl font-bold mb-6">MomoPay Wallet Demo</h1>

    {{-- Balance Card --}}
    <div
        class="flex flex-col items-center justify-center gap-6 w-11/12 min-h-[300px] p-2 border border-black/5 rounded-lg">
        <div class="p-4 rounded w-full text-center">
            <h2 class="text-lg font-semibold">Account Balance</h2>
            <p class="text-3xl font-bold text-cyan-600">GHS {{ number_format($balance, 2) }}</p>
        </div>

        {{-- Action Buttons --}}
        <div class="flex justify-center space-x-4 mb-6">
            {{-- Deposit --}}
            <button x-data @click="$dispatch('openDepositModal')"
                class="bg-cyan-600 text-white px-6 py-2 rounded transition-colors duration-300 ease-in-out hover:bg-cyan-700 cursor-pointer">
                Deposit Money
            </button>

            {{-- Withdraw --}}
            <button x-data @click="$dispatch('openWithdrawModal')"
                class="bg-yellow-500 text-white px-6 py-2 rounded transition-colors duration-300 ease-in-out hover:bg-yellow-600 cursor-pointer">
                Withdraw Money
            </button>

        </div>
    </div>

    {{-- Recent Transactions --}}
    <div class="w-11/12">
        <h3 class="text-lg font-semibold mb-3">Recent Transactions</h3>
        <table class="w-full border border-gray-200 rounded-lg">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-2 text-left">Reference</th>
                    <th class="p-2 text-left">Type</th>
                    <th class="p-2 text-left">Amount</th>
                    <th class="p-2 text-left">Status</th>
                    <th class="p-2 text-left">Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transactions as $tx)
                    <tr class="border-b">
                        <td class="p-2">{{ $tx->reference }}</td>
                        <td class="p-2">{{ ucfirst($tx->type) }}</td>
                        <td class="p-2">GHS {{ number_format($tx->amount, 2) }}</td>
                        <td class="p-2">
                            <span
                                class="@if ($tx->status === 'success') text-green-600 @elseif($tx->status === 'failed') text-red-600 @else text-gray-500 @endif font-semibold">
                                {{ ucfirst($tx->status) }}
                            </span>
                        </td>
                        <td class="p-2">{{ $tx->created_at->format('M d, Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-4 text-center text-gray-500">No transactions yet</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Deposit & Withdraw Modals --}}
    @livewire('deposit-modal')
    @livewire('withdraw-modal')
</div>
