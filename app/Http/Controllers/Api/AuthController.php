<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function signIn(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required|string']);
        $user = User::where('email', $data['email'])->first();
        if (!$user || !Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Invalid email or password'], 401);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return [
            'access_token' => $token,
            'user' => $this->serializeUser($user),
        ];
    }

    public function me(Request $request)
    {
        return $this->serializeUser($request->user());
    }

    public function changePassword(Request $request)
    {
        $data = $request->validate([
            'currentPassword' => 'required|string',
            'newPassword' => 'required|string|min:8|different:currentPassword',
        ]);

        $user = $request->user();
        if (!Hash::check($data['currentPassword'], $user->password)) {
            return response()->json(['message' => 'Current password is incorrect'], 422);
        }

        $user->password = Hash::make($data['newPassword']);
        $user->must_change_password = false;
        $user->save();
        return ['message' => 'Password updated successfully'];
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return ['message' => 'Logged out successfully'];
    }

    private function serializeUser(User $user): array
    {
        $user->load('roles:id,name,display_name');

        return [
            'id' => $user->id,
            'email' => $user->email,
            'name' => $user->name,
            'created_at' => $user->created_at,
            'roles' => $user->roles->map(fn ($r) => [
                'id' => $r->id,
                'name' => $r->name,
                'display_name' => $r->display_name,
            ])->values(),
            'permissions' => $user->getAllPermissionNames(),
            'is_super_admin' => $user->isSuperAdmin(),
            'must_change_password' => (bool) $user->must_change_password,
        ];
    }
}
