<?php

namespace App\Livewire;

use App\Models\Transaction;
use Illuminate\Support\Env;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Livewire\Component;

class WithdrawModal extends Component
{
    public $show = false;
    public $amount;
    public $phone;
    public $provider = 'MTN';

    protected $listeners = ['openWithdrawModal' => 'open'];

    public function open()
    {
        $this->resetValidation();
        $this->reset(['amount', 'phone']);
        $this->show = true;
    }

    public function close()
    {
        $this->show = false;
    }

    public function withdraw()
    {
        $this->validate([
            'amount' => 'required|numeric|min:1',
            'phone' => 'required|string',
            'provider' => 'required|string',
        ]);

        $user = Auth::user();

        if ($user->balance < $this->amount) {
            session()->flash('error', 'Insufficient balance.');
            return;
        }

        $reference = 'WD_' . Str::upper(Str::random(10));
        $amountInPesewas = (int) round($this->amount * 100);

        DB::beginTransaction();
        try {
            // Create (or retrieve) transfer recipient
            $recipientResp = Http::withToken(config('services.paystack.secret'))
                ->post(config('services.paystack.base_url') . '/transferrecipient', [
                    'type' => 'mobile_money',
                    'name' => $user->name,
                    'account_number' => $this->phone,
                    'bank_code' => $this->provider,
                    'currency' => 'GHS',
                ]);

            $recipient = $recipientResp->json();

            if (! $recipientResp->successful() || ! data_get($recipient, 'status')) {
                DB::rollBack();
                session()->flash('error', data_get($recipient, 'message', 'Unable to create recipient'));
                return;
            }

            $recipientCode = data_get($recipient, 'data.recipient_code');

            // Initiate transfer from Paystack balance
            $transferResp = Http::withToken(config('services.paystack.secret'))
                ->post(config('services.paystack.base_url') . '/transfer', [
                    'source' => 'balance',
                    'amount' => $amountInPesewas,
                    'recipient' => $recipientCode,
                    'reference' => $reference,
                    'reason' => 'Wallet withdrawal',
                ]);

            $transfer = $transferResp->json();

            if (! $transferResp->successful() || ! data_get($transfer, 'status')) {
                DB::rollBack();
                session()->flash('error', data_get($transfer, 'message', 'Unable to initiate transfer'));
                return;
            }

            // create transaction and deduct balance (reserve)
            Transaction::create([
                'reference' => $reference,
                'user_id' => $user->id,
                'amount' => $this->amount,
                'type' => 'withdraw',
                'status' => 'pending',
                'meta' => [
                    'transfer' => data_get($transfer, 'data'),
                    'recipient' => data_get($recipient, 'data'),
                ],
            ]);

            // deduct immediately to reserve funds
            $user->balance = $user->balance - $this->amount;
            $user->save();

            DB::commit();

            $this->show = false;
            session()->flash('success', 'Withdrawal initiated; check transaction history for updates.');
        } catch (\Throwable $e) {
            DB::rollBack();
            session()->flash('error', 'Error initiating withdrawal: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.withdraw-modal');
    }
}
