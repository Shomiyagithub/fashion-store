<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // Admin is stored in users table
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // Make sure roles exist before assigning
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'sanctum']);

        // Optional: permissions for admin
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
                'password' => bcrypt('password123'),
            ]
        );

        // Assign admin role
        if (!$admin->hasRole('admin')) {
            $admin->assignRole($adminRole);
        }

        $this->command->info('Admin user created successfully!');
    }
}
