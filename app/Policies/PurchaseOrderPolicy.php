<?php

namespace App\Policies;

use App\Models\PurchaseOrder;
use App\Models\User;
use App\Support\Abilities;

class PurchaseOrderPolicy extends Policy
{
    public function viewAny(User $user): bool
    {
        return $user->can(Abilities::PURCHASE_ORDER_VIEW_ANY);
    }

    public function view(User $user, PurchaseOrder $_purchaseOrder): bool
    {
        return $user->can(Abilities::PURCHASE_ORDER_VIEW);
    }

    public function create(User $user): bool
    {
        return $user->can(Abilities::PURCHASE_ORDER_CREATE);
    }

    public function update(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->can(Abilities::PURCHASE_ORDER_UPDATE) && $purchaseOrder->status === 'draft';
    }

    public function delete(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->can(Abilities::PURCHASE_ORDER_DELETE) && $purchaseOrder->status === 'draft';
    }

    public function submitForApproval(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->can(Abilities::PURCHASE_ORDER_SUBMIT) && $purchaseOrder->status === 'draft';
    }

    public function approve(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->can(Abilities::PURCHASE_ORDER_APPROVE) && $purchaseOrder->status === 'pending_approval';
    }

    public function send(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->can(Abilities::PURCHASE_ORDER_SEND) && $purchaseOrder->status === 'draft';
    }

    public function cancel(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->can(Abilities::PURCHASE_ORDER_CANCEL)
            && in_array($purchaseOrder->status, ['draft', 'pending_approval', 'sent', 'partial']);
    }

    public function confirmSupplier(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->can(Abilities::PURCHASE_ORDER_CONFIRM_SUPPLIER)
            && in_array($purchaseOrder->status, ['sent', 'partial']);
    }

    public function receive(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->can(Abilities::PURCHASE_ORDER_RECEIVE)
            && in_array($purchaseOrder->status, ['sent', 'partial']);
    }

    public function close(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->can(Abilities::PURCHASE_ORDER_CLOSE) && $purchaseOrder->status === 'received';
    }
}
