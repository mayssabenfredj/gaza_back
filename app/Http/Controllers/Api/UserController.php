<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $q = User::query()->with('roles:id,name,display_name');

        if ($request->filled('search')) {
            $s = trim($request->search);
            $q->where(fn ($x) => $x
                ->where('name', 'like', "%{$s}%")
                ->orWhere('email', 'like', "%{$s}%"));
        }

        if ($request->filled('role')) {
            $role = $request->role;
            $q->whereHas('roles', fn ($r) => $r->where('name', $role));
        }

        $limit = (int) $request->get('limit', 20);
        $data = $q->orderByDesc('created_at')->paginate($limit);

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
        return User::with('roles:id,name,display_name')->findOrFail($id);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email',
            // Password is optional; if omitted, the user is created with the
            // default temporary password and must change it on first login.
            'password' => 'nullable|string|min:8',
            'roles' => 'array',
            'roles.*' => 'string|exists:roles,name',
        ]);

        $rawPassword = $data['password'] ?? User::DEFAULT_TEMP_PASSWORD;
        $mustChange = empty($data['password']);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($rawPassword),
            'must_change_password' => $mustChange,
        ]);

        if (!empty($data['roles'])) {
            $user->syncRolesByName($data['roles']);
        }

        $user->load('roles:id,name,display_name');

        return [
            'user' => $user,
            // Surface the temporary password once to the admin who created the
            // account so it can be communicated to the new user.
            'temporary_password' => $mustChange ? User::DEFAULT_TEMP_PASSWORD : null,
            'must_change_password' => $mustChange,
        ];
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'name' => 'sometimes|required|string|max:150',
            'email' => ['sometimes', 'required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => 'sometimes|nullable|string|min:8',
            'roles' => 'array',
            'roles.*' => 'string|exists:roles,name',
        ]);

        if (isset($data['name'])) $user->name = $data['name'];
        if (isset($data['email'])) $user->email = $data['email'];
        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
            // An admin-set password is considered temporary by default; the user
            // will be forced to change it on their next login.
            $user->must_change_password = true;
        }
        $user->save();

        // Prevent removing the last super-admin
        if (array_key_exists('roles', $data) && $user->isSuperAdmin() && !in_array(User::ROLE_SUPER_ADMIN, $data['roles'], true)) {
            $superAdminsCount = User::whereHas('roles', fn ($r) => $r->where('name', User::ROLE_SUPER_ADMIN))->count();
            if ($superAdminsCount <= 1) {
                return response()->json([
                    'message' => 'You cannot remove the super-admin role from the last super admin.',
                ], 422);
            }
        }

        if (array_key_exists('roles', $data)) {
            $user->syncRolesByName($data['roles']);
        }

        return $user->load('roles:id,name,display_name');
    }

    public function destroy(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if ($request->user() && $request->user()->id === $user->id) {
            return response()->json([
                'message' => 'You cannot delete your own account.',
            ], 422);
        }

        if ($user->isSuperAdmin()) {
            $superAdminsCount = User::whereHas('roles', fn ($r) => $r->where('name', User::ROLE_SUPER_ADMIN))->count();
            if ($superAdminsCount <= 1) {
                return response()->json([
                    'message' => 'You cannot delete the last super admin.',
                ], 422);
            }
        }

        $user->delete();
        return ['message' => 'User deleted successfully'];
    }
}
