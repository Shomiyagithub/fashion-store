<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
             'view products',
             'create products',
             'edit products',
             'delete products',
             'view orders',
             'manage orders',
             'view users',
             'edit users',

        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'sanctum']);
        }

        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'sanctum']);
        $admin->syncPermissions(Permission::all());

        $customer = Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'sanctum']);
        $customer->givePermissionTo(['view products','view orders']);

        $superAdmin = Role::firstOrCreate(['name' => 'super admin', 'guard_name' => 'sanctum']);
        $superAdmin->syncPermissions(Permission::all());

    }
}
