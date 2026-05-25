<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Permission;

class PermissionController extends Controller
{
    /**
     * Returns the full list of available permissions, grouped by section.
     * Used by frontend to display the permissions picker when creating/editing a role.
     */
    public function index()
    {
        $permissions = Permission::orderBy('group')->orderBy('name')->get();

        $grouped = $permissions
            ->groupBy('group')
            ->map(fn ($items, $group) => [
                'group' => $group,
                'permissions' => $items->map(fn ($p) => [
                    'id' => $p->id,
                    'name' => $p->name,
                    'display_name' => $p->display_name,
                    'description' => $p->description,
                ])->values(),
            ])
            ->values();

        return [
            'data' => $grouped,
            'flat' => $permissions->pluck('name')->values(),
        ];
    }
}
