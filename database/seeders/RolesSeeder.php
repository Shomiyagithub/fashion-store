<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;

class RolesSeeder extends Seeder
{
    public function run()
    {
        // Create roles if they don't exist
        Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'sanctum']);
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'sanctum']);
        Role::firstOrCreate(['name' => 'super admin', 'guard_name' => 'sanctum']);

        // Find admin user
        $user = User::where('email', 'admin@gmail.com')->first();

        if ($user) {
            $user->assignRole('admin');
        }
    }
}
