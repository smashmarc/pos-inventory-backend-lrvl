<?php

namespace App\Policies;

use App\Models\PurchaseOrder;
use App\Models\User;

class PurchaseOrderPolicy extends Policy
{
    public function viewAny(User $user): bool
    {
        return $user->can('purchase_order.viewAny');
    }

    public function view(User $user, PurchaseOrder $_purchaseOrder): bool
    {
        return $user->can('purchase_order.view');
    }

    public function create(User $user): bool
    {
        return $user->can('purchase_order.create');
    }

    public function update(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->can('purchase_order.update') && $purchaseOrder->status === 'draft';
    }

    public function delete(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->can('purchase_order.delete') && $purchaseOrder->status === 'draft';
    }

    public function submitForApproval(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->can('purchase_order.submit') && $purchaseOrder->status === 'draft';
    }

    public function approve(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->can('purchase_order.approve') && $purchaseOrder->status === 'pending_approval';
    }

    public function send(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->can('purchase_order.send') && $purchaseOrder->status === 'draft';
    }

    public function cancel(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->can('purchase_order.cancel')
            && in_array($purchaseOrder->status, ['draft', 'pending_approval', 'sent', 'partial']);
    }

    public function confirmSupplier(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->can('purchase_order.update')
            && in_array($purchaseOrder->status, ['sent', 'partial']);
    }

    public function receive(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->can('purchase_order.receive')
            && in_array($purchaseOrder->status, ['sent', 'partial']);
    }

    public function close(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->can('purchase_order.close') && $purchaseOrder->status === 'received';
    }
}
