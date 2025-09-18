<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // 1. Create Roles
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'sanctum']);
        $superadminRole = Role::firstOrCreate(['name' => 'super admin', 'guard_name' => 'sanctum']);
        $customerRole = Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'sanctum']);

        // 2. Create Permissions (if they don't exist)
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

        $adminRole->syncPermissions(Permission::all());

        // Create admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password123'),

            ]
        );


        // Assign admin role
        if (!$admin->hasRole('admin')) {
            $admin->assignRole('admin');
            $admin->assignRole($adminRole);
        }

        $this->command->info('Admin user and roles created and assigned successfully!');

    }
}
