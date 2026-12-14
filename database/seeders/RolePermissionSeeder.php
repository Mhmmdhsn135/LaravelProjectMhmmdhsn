<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        DB::transaction(function () {

            $permissions = [
                'dashboard.view',
                'products.view',
                'products.create',
                'products.update',
                'products.delete',
                'categories.view',
                'categories.manage',
                'inventory.view',
                'inventory.manage',
                'orders.view',
                'orders.manage',
                'orders.update-status',
                'payments.view',
                'payments.manage',
                'payments.refund',
                'wallets.view',
                'wallets.manage',
                'wallets.adjust',
                'users.view',
                'users.manage',
                'reports.view',
                'support.view',
                'support.manage',
                'settings.manage',
                'roles.manage',
            ];

            foreach ($permissions as $permission) {
                Permission::findOrCreate($permission, 'web');
            }

            $roles = [
                'super_admin',
                'product_manager',
                'order_manager',
                'finance_manager',
                'support_manager',
                'customer',
            ];

            foreach ($roles as $role) {
                Role::findOrCreate($role, 'web');
            }

            Role::findByName('super_admin', 'web')
                ->syncPermissions($permissions);

            Role::findByName('product_manager', 'web')
                ->syncPermissions([
                    'dashboard.view',
                    'products.view',
                    'products.create',
                    'products.update',
                    'products.delete',
                    'categories.view',
                    'categories.manage',
                    'inventory.view',
                    'inventory.manage',
                ]);

            Role::findByName('order_manager', 'web')
                ->syncPermissions([
                    'dashboard.view',
                    'orders.view',
                    'orders.manage',
                    'orders.update-status',
                    'inventory.view',
                ]);

            Role::findByName('finance_manager', 'web')
                ->syncPermissions([
                    'dashboard.view',
                    'payments.view',
                    'payments.manage',
                    'payments.refund',
                    'wallets.view',
                    'wallets.manage',
                    'wallets.adjust',
                    'reports.view',
                ]);

            Role::findByName('support_manager', 'web')
                ->syncPermissions([
                    'dashboard.view',
                    'support.view',
                    'support.manage',
                    'users.view',
                    'orders.view',
                ]);

            Role::findByName('customer', 'web')
                ->syncPermissions([]);
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
