<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        $q = Role::query()->with('permissions:id,name,display_name,group');

        if ($request->filled('search')) {
            $s = trim($request->search);
            $q->where(fn ($x) => $x
                ->where('name', 'like', "%{$s}%")
                ->orWhere('display_name', 'like', "%{$s}%"));
        }

        $limit = (int) $request->get('limit', 20);
        $data = $q->orderBy('is_system', 'desc')->orderBy('name')->paginate($limit);

        return [
            'data' => $data->items(),
            'meta' => [
                'total' => $data->total(),
                'page' => $data->currentPage(),
                'limit' => $limit,
                'totalPages' => $data->lastPage(),
            ],
        ];
    }

    public function show($id)
    {
        return Role::with('permissions:id,name,display_name,group')->findOrFail($id);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100|unique:roles,name',
            'display_name' => 'required|string|max:150',
            'description' => 'nullable|string|max:255',
            'permissions' => 'array',
            'permissions.*' => 'string|exists:permissions,name',
        ]);

        $role = Role::create([
            'name' => $data['name'],
            'display_name' => $data['display_name'],
            'description' => $data['description'] ?? null,
            'is_system' => false,
        ]);

        if (!empty($data['permissions'])) {
            $role->syncPermissionsByName($data['permissions']);
        }

        return $role->load('permissions:id,name,display_name,group');
    }

    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:100', Rule::unique('roles', 'name')->ignore($role->id)],
            'display_name' => 'sometimes|required|string|max:150',
            'description' => 'nullable|string|max:255',
            'permissions' => 'array',
            'permissions.*' => 'string|exists:permissions,name',
        ]);

        // Protect immutable name of system roles, but allow editing display_name/description/permissions
        if ($role->is_system && isset($data['name']) && $data['name'] !== $role->name) {
            return response()->json([
                'message' => 'The name of a system role cannot be changed.',
            ], 422);
        }

        $role->fill(collect($data)->except('permissions')->all())->save();

        if (array_key_exists('permissions', $data)) {
            // Super-admin always keeps all permissions implicitly; still allow assignment for consistency
            $role->syncPermissionsByName($data['permissions']);
        }

        return $role->load('permissions:id,name,display_name,group');
    }

    public function destroy($id)
    {
        $role = Role::findOrFail($id);

        if ($role->is_system) {
            return response()->json([
                'message' => 'System roles cannot be deleted.',
            ], 422);
        }

        $role->delete();
        return ['message' => 'Role deleted successfully'];
    }
}
