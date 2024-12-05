<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Http\Request;

class UserRoleAssignmentController extends BaseController
{
    // Assign role to a user
    public function assignRole(Request $request, $userId)
    {
        $request->validate([
            'role' => 'required|string',
        ]);

        $user = User::find($userId);

        if (!$user) {
            return $this->sendError('User not found.');
        }

        $role = Role::findByName($request->role);

        if (!$role) {
            return $this->sendError('Role not found.');
        }

        $user->assignRole($role);

        return $this->sendResponse(null, 'Role assigned successfully.');
    }

    // Remove role from a user
    public function removeRole(Request $request, $userId)
    {
        $request->validate([
            'role' => 'required|string',
        ]);

        $user = User::find($userId);

        if (!$user) {
            return $this->sendError('User not found.');
        }

        $role = Role::findByName($request->role);

        if (!$role) {
            return $this->sendError('Role not found.');
        }

        $user->removeRole($role);

        return $this->sendResponse(null, 'Role removed successfully.');
    }

    // Assign permission to a user
    public function assignPermission(Request $request, $userId)
    {
        $request->validate([
            'permission' => 'required|string',
        ]);

        $user = User::find($userId);

        if (!$user) {
            return $this->sendError('User not found.');
        }

        $permission = Permission::findByName($request->permission);

        if (!$permission) {
            return $this->sendError('Permission not found.');
        }

        $user->givePermissionTo($permission);

        return $this->sendResponse(null, 'Permission assigned successfully.');
    }

    // Remove permission from a user
    public function removePermission(Request $request, $userId)
    {
        $request->validate([
            'permission' => 'required|string',
        ]);

        $user = User::find($userId);

        if (!$user) {
            return $this->sendError('User not found.');
        }

        $permission = Permission::findByName($request->permission);

        if (!$permission) {
            return $this->sendError('Permission not found.');
        }

        $user->revokePermissionTo($permission);

        return $this->sendResponse(null, 'Permission removed successfully.');
    }
}
