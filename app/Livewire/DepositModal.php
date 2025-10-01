<?php

namespace App\Livewire;

use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Livewire\Component;
use Illuminate\Support\Str;

class DepositModal extends Component
{

    public $show = false;
    public $amount;
    public $phone;
    public $provider = 'MTN'; // default provider

    protected $listeners = ['openDepositModal' => 'open'];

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

    public function deposit()
    {
        $this->validate([
            'amount' => 'required|numeric|min:1',
            'phone' => 'required|string',
            'provider' => 'required|string',
        ]);

        $reference = 'DEP_' . Str::upper(Str::random(10));
        $amountInPesewas = (int) round($this->amount * 100); // Paystack expects smallest unit

        // Initialize transaction with Paystack
        $payload = [
            'amount' => $amountInPesewas,
            'email' => Auth::user()->email,
            'currency' => 'GHS',
            'reference' => $reference,
            'channels' => ['mobile_money'],
            'mobile_money' => [
                'phone' => $this->phone,
                'provider' => $this->provider,
            ],
            'metadata' => [
                'user_id' => Auth::id(),
                'purpose' => 'wallet_deposit',
            ],
        ];

        $response = Http::withToken(config('services.paystack.secret'))
            ->post(config('services.paystack.base_url') . '/transaction/initialize', $payload);

        $data = $response->json();

        if ($response->successful() && data_get($data, 'status')) {
            // create pending transaction
            Transaction::create([
                'reference' => $reference,
                'user_id' => Auth::id(),
                'amount' => $this->amount,
                'type' => 'deposit',
                'status' => 'pending',
                'meta' => $data['data'] ?? null,
            ]);

            $this->show = false;
            session()->flash('success', 'Please authorize the payment on your phone.');

            // If Paystack returned an authorization_url, redirect user there (common for some flows)
            if (isset($data['data']['authorization_url'])) {
                return $this->redirect($data['data']['authorization_url'], navigate: true);
            }

            // otherwise rely on webhook to confirm the charge
            return;
        }

        session()->flash('error', data_get($data, 'message', 'Unable to initialize deposit'));
    }

    public function render()
    {
        return view('livewire.deposit-modal');
    }
}
