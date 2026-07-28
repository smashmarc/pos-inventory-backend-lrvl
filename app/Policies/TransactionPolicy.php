<?php

namespace App\Policies;

use App\Models\Transaction;
use App\Models\User;
use App\Support\Abilities;

class TransactionPolicy extends Policy
{
    public function viewAny(User $user): bool
    {
        return $user->can(Abilities::TRANSACTION_VIEW_ANY);
    }

    public function view(User $user, Transaction $transaction): bool
    {
        return $user->can(Abilities::TRANSACTION_VIEW);
    }

    public function create(User $user): bool
    {
        return $user->can(Abilities::TRANSACTION_CREATE);
    }

    public function void(User $user, Transaction $transaction): bool
    {
        return $user->can(Abilities::TRANSACTION_VOID);
    }
}
