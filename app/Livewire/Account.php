<?php

namespace App\Livewire;

use Livewire\Component;

class Account extends Component
{
    public int $balance = 0;
    public $transactions = [];

    

    public function render()
    {
        return view('livewire.account', [
            'balance' => $this->balance,
            'transactions' => $this->transactions,
        ]);
    }
}
