<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@handofgoodness.org'],
            [
                'name' => 'Admin',
                'password' => Hash::make('Admin@HandOfGoodness2024!'),
                'must_change_password' => false,
            ],
        );

        $superAdminRole = Role::where('name', User::ROLE_SUPER_ADMIN)->first();
        if ($superAdminRole && !$admin->roles()->where('roles.id', $superAdminRole->id)->exists()) {
            $admin->roles()->attach($superAdminRole->id);
        }
    }
}
