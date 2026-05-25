<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolesSeeder extends Seeder
{
    public function run()
    {
        $allPermissions = Permission::pluck('name')->all();

        $roles = [
            [
                'name' => 'super-admin',
                'display_name' => 'Super Admin',
                'description' => 'Full system access. Has all permissions implicitly.',
                'is_system' => true,
                'permissions' => $allPermissions,
            ],
            [
                'name' => 'admin',
                'display_name' => 'Administrator',
                'description' => 'Manages content and donations, but cannot manage users/roles.',
                'is_system' => true,
                'permissions' => array_values(array_filter($allPermissions, fn ($p) => !str_starts_with($p, 'users.') && !str_starts_with($p, 'roles.'))),
            ],
            [
                'name' => 'editor',
                'display_name' => 'Content Editor',
                'description' => 'Manages campaigns, team and gallery content.',
                'is_system' => true,
                'permissions' => [
                    'dashboard.view',
                    'campaigns.view', 'campaigns.create', 'campaigns.update', 'campaigns.reorder',
                    'team.view', 'team.create', 'team.update',
                    'gallery.view', 'gallery.create', 'gallery.update', 'gallery.reorder',
                    'partners.view', 'partners.create', 'partners.update', 'partners.reorder',
                    'settings.view',
                    'files.upload',
                ],
            ],
            [
                'name' => 'viewer',
                'display_name' => 'Viewer',
                'description' => 'Read-only access to the dashboard.',
                'is_system' => true,
                'permissions' => array_values(array_filter($allPermissions, fn ($p) => str_ends_with($p, '.view'))),
            ],
        ];

        foreach ($roles as $r) {
            $role = Role::updateOrCreate(
                ['name' => $r['name']],
                [
                    'display_name' => $r['display_name'],
                    'description' => $r['description'],
                    'is_system' => $r['is_system'],
                ]
            );
            $role->syncPermissionsByName($r['permissions']);
        }
    }
}
