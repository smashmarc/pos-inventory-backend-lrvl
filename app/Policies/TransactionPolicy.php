<?php

namespace App\Policies;

use App\Models\Transaction;
use App\Models\User;

class TransactionPolicy extends Policy
{
    public function viewAny(User $user): bool
    {
        return $user->can('transaction.viewAny');
    }

    public function view(User $user, Transaction $transaction): bool
    {
        return $user->can('transaction.view');
    }

    public function create(User $user): bool
    {
        return $user->can('transaction.create');
    }

    public function void(User $user, Transaction $transaction): bool
    {
        return $user->can('transaction.void');
    }
}
