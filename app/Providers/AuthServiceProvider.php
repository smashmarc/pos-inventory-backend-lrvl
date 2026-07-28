<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductLot;
use App\Models\PurchaseOrder;
use App\Models\Report;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\Transaction;
use App\Enums\Role;
use App\Models\User;
use App\Policies\CategoryPolicy;
use App\Policies\ProductLotPolicy;
use App\Policies\ProductPolicy;
use App\Policies\PurchaseOrderPolicy;
use App\Policies\ReportPolicy;
use App\Policies\StockMovementPolicy;
use App\Policies\StockPolicy;
use App\Policies\SupplierPolicy;
use App\Policies\TransactionPolicy;
use App\Policies\PermissionPolicy;
use App\Policies\RolePolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Spatie\Permission\Models\Permission as SpatiePermission;
use Spatie\Permission\Models\Role as SpatieRole;

class AuthServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Admin bypasses every gate and policy check
        Gate::before(function (User $user, string $ability): ?bool {
            return $user->hasRole(Role::Admin->value) ? true : null;
        });

        Gate::policy(Category::class, CategoryPolicy::class);
        Gate::policy(Product::class, ProductPolicy::class);
        Gate::policy(ProductLot::class, ProductLotPolicy::class);
        Gate::policy(Supplier::class, SupplierPolicy::class);
        Gate::policy(Stock::class, StockPolicy::class);
        Gate::policy(StockMovement::class, StockMovementPolicy::class);
        Gate::policy(PurchaseOrder::class, PurchaseOrderPolicy::class);
        Gate::policy(Report::class, ReportPolicy::class);
        Gate::policy(Transaction::class, TransactionPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(SpatieRole::class, RolePolicy::class);
        Gate::policy(SpatiePermission::class, PermissionPolicy::class);
    }
}
