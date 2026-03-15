<?php

namespace App\Livewire;

use App\Models\WalletTransaction;

class WalletTransactionLivewire extends BaseLivewireComponent
{

    //
    public $model = WalletTransaction::class;

    public function render()
    {
        return view('livewire.wallet-transactions');
    }


}
