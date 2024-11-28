<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Http\Request;

class UserRoleAssignmentController extends Controller
{
    // Assign role to a user
    public function assignRole(Request $request, $userId)
    {
        $request->validate([
            'role' => 'required|string',
        ]);

        $user = User::findOrFail($userId);
        $role = Role::findByName($request->role);

        $user->assignRole($role);

        return response()->json(['message' => 'Role assigned successfully']);
    }

    // Remove role from a user
    public function removeRole(Request $request, $userId)
    {
        $request->validate([
            'role' => 'required|string',
        ]);

        $user = User::findOrFail($userId);
        $role = Role::findByName($request->role);

        $user->removeRole($role);

        return response()->json(['message' => 'Role removed successfully']);
    }

    // Assign permission to a user
    public function assignPermission(Request $request, $userId)
    {
        $request->validate([
            'permission' => 'required|string',
        ]);

        $user = User::findOrFail($userId);
        $permission = Permission::findByName($request->permission);

        $user->givePermissionTo($permission);

        return response()->json(['message' => 'Permission assigned successfully']);
    }

    // Remove permission from a user
    public function removePermission(Request $request, $userId)
    {
        $request->validate([
            'permission' => 'required|string',
        ]);

        $user = User::findOrFail($userId);
        $permission = Permission::findByName($request->permission);

        $user->revokePermissionTo($permission);

        return response()->json(['message' => 'Permission removed successfully']);
    }
}
