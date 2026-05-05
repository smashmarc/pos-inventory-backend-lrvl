<?php

namespace Database\Seeders;

use App\Enums\Role as RoleEnum;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // Category
            'category.viewAny',
            'category.view',
            'category.create',
            'category.update',
            'category.delete',

            // Product
            'product.viewAny',
            'product.view',
            'product.create',
            'product.update',
            'product.delete',

            // Supplier
            'supplier.viewAny',
            'supplier.view',
            'supplier.create',
            'supplier.update',
            'supplier.delete',

            // Stock
            'stock.viewAny',
            'stock.adjust',

            // Stock Movement
            'stock_movement.viewAny',
            'stock_movement.view',

            // Purchase Order
            'purchase_order.viewAny',
            'purchase_order.view',
            'purchase_order.create',
            'purchase_order.update',
            'purchase_order.delete',
            'purchase_order.submit',
            'purchase_order.approve',
            'purchase_order.send',
            'purchase_order.cancel',
            'purchase_order.confirm_supplier',
            'purchase_order.receive',
            'purchase_order.close',

            // Transaction
            'transaction.viewAny',
            'transaction.view',
            'transaction.create',
            'transaction.void',

            // Customer
            'customer.viewAny',
            'customer.view',
            'customer.create',
            'customer.update',
            'customer.delete',

            // Report
            'report.view',
            'report.export',

            // User
            'user.viewAny',
            'user.view',
            'user.create',
            'user.update',
            'user.delete',
            'user.deactivate',

            // Role management
            'role.viewAny',
            'role.view',
            'role.create',
            'role.update',
            'role.delete',
            'role.syncPermissions',

            // Permission management
            'permission.viewAny',
            'permission.view',
            'permission.create',
            'permission.update',
            'permission.delete',

            // Product Lot
            'product_lot.viewAny',
            'product_lot.view',
            'product_lot.create',
            'product_lot.update',
            'product_lot.delete',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $admin = Role::firstOrCreate(['name' => RoleEnum::Admin->value]);
        $admin->syncPermissions(Permission::all());

        $manager = Role::firstOrCreate(['name' => RoleEnum::Manager->value]);
        $manager->syncPermissions([
            'category.viewAny', 'category.view', 'category.create', 'category.update', 'category.delete',
            'product.viewAny', 'product.view', 'product.create', 'product.update', 'product.delete',
            'supplier.viewAny', 'supplier.view', 'supplier.create', 'supplier.update', 'supplier.delete',
            'stock.viewAny', 'stock.adjust',
            'stock_movement.viewAny', 'stock_movement.view',
            'purchase_order.viewAny', 'purchase_order.view', 'purchase_order.create', 'purchase_order.update',
            'purchase_order.submit', 'purchase_order.approve', 'purchase_order.send',
            'purchase_order.cancel', 'purchase_order.confirm_supplier',
            'purchase_order.receive', 'purchase_order.close',
            'report.view', 'report.export',
            'transaction.viewAny', 'transaction.view', 'transaction.create', 'transaction.void',
            'customer.viewAny', 'customer.view', 'customer.create', 'customer.update', 'customer.delete',
            'product_lot.viewAny', 'product_lot.view', 'product_lot.create', 'product_lot.update',
        ]);

        $staff = Role::firstOrCreate(['name' => RoleEnum::Staff->value]);
        $staff->syncPermissions([
            'product.viewAny', 'product.view',
            'supplier.viewAny', 'supplier.view',
            'stock.viewAny', 'stock.adjust',
            'stock_movement.viewAny', 'stock_movement.view',
            'purchase_order.viewAny', 'purchase_order.view',
            'transaction.viewAny', 'transaction.view', 'transaction.create',
            'customer.viewAny', 'customer.view',
        ]);
    }
}
