<?php

namespace Database\Seeders;

use App\Enums\Role as RoleEnum;
use App\Support\Abilities;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = Abilities::all();

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $admin = Role::firstOrCreate(['name' => RoleEnum::Admin->value]);
        $admin->syncPermissions(Permission::all());

        $manager = Role::firstOrCreate(['name' => RoleEnum::Manager->value]);
        $manager->syncPermissions([
            Abilities::CATEGORY_VIEW_ANY, Abilities::CATEGORY_VIEW, Abilities::CATEGORY_CREATE, Abilities::CATEGORY_UPDATE, Abilities::CATEGORY_DELETE,
            Abilities::PRODUCT_VIEW_ANY, Abilities::PRODUCT_VIEW, Abilities::PRODUCT_CREATE, Abilities::PRODUCT_UPDATE, Abilities::PRODUCT_DELETE,
            Abilities::SUPPLIER_VIEW_ANY, Abilities::SUPPLIER_VIEW, Abilities::SUPPLIER_CREATE, Abilities::SUPPLIER_UPDATE, Abilities::SUPPLIER_DELETE,
            Abilities::STOCK_VIEW_ANY, Abilities::STOCK_ADJUST,
            Abilities::STOCK_MOVEMENT_VIEW_ANY, Abilities::STOCK_MOVEMENT_VIEW,
            Abilities::PURCHASE_ORDER_VIEW_ANY, Abilities::PURCHASE_ORDER_VIEW, Abilities::PURCHASE_ORDER_CREATE, Abilities::PURCHASE_ORDER_UPDATE,
            Abilities::PURCHASE_ORDER_SUBMIT, Abilities::PURCHASE_ORDER_APPROVE, Abilities::PURCHASE_ORDER_SEND,
            Abilities::PURCHASE_ORDER_CANCEL, Abilities::PURCHASE_ORDER_CONFIRM_SUPPLIER,
            Abilities::PURCHASE_ORDER_RECEIVE, Abilities::PURCHASE_ORDER_CLOSE,
            Abilities::REPORT_VIEW, Abilities::REPORT_EXPORT,
            Abilities::TRANSACTION_VIEW_ANY, Abilities::TRANSACTION_VIEW, Abilities::TRANSACTION_CREATE, Abilities::TRANSACTION_VOID,
            Abilities::CUSTOMER_VIEW_ANY, Abilities::CUSTOMER_VIEW, Abilities::CUSTOMER_CREATE, Abilities::CUSTOMER_UPDATE, Abilities::CUSTOMER_DELETE,
            Abilities::PRODUCT_LOT_VIEW_ANY, Abilities::PRODUCT_LOT_VIEW, Abilities::PRODUCT_LOT_CREATE, Abilities::PRODUCT_LOT_UPDATE,
        ]);

        $staff = Role::firstOrCreate(['name' => RoleEnum::Staff->value]);
        $staff->syncPermissions([
            Abilities::PRODUCT_VIEW_ANY, Abilities::PRODUCT_VIEW,
            Abilities::SUPPLIER_VIEW_ANY, Abilities::SUPPLIER_VIEW,
            Abilities::STOCK_VIEW_ANY, Abilities::STOCK_ADJUST,
            Abilities::STOCK_MOVEMENT_VIEW_ANY, Abilities::STOCK_MOVEMENT_VIEW,
            Abilities::PURCHASE_ORDER_VIEW_ANY, Abilities::PURCHASE_ORDER_VIEW,
            Abilities::TRANSACTION_VIEW_ANY, Abilities::TRANSACTION_VIEW, Abilities::TRANSACTION_CREATE,
            Abilities::CUSTOMER_VIEW_ANY, Abilities::CUSTOMER_VIEW,
        ]);
    }
}
