<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use App\Http\Controllers\API\BaseController as BaseController;

class RoleController extends BaseController
{
    // List all roles
    public function index()
    {
        $roles = Role::all();
        return $this->sendResponse($roles, 'Roles retrieved successfully.');
    }

    // Create a new role
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:roles,name',
        ]);

        $role = Role::create(['name' => $request->name]);

        return $this->sendResponse($role, 'Role created successfully.');
    }

    // Show a specific role
    public function show($id)
    {
        $role = Role::find($id);

        if (!$role) {
            return $this->sendError('Role not found.');
        }

        return $this->sendResponse($role, 'Role retrieved successfully.');
    }

    // Update a role
    public function update(Request $request, $id)
    {
        $role = Role::find($id);

        if (!$role) {
            return $this->sendError('Role not found.');
        }

        $request->validate([
            'name' => 'required|string|unique:roles,name,' . $id,
        ]);

        $role->update(['name' => $request->name]);

        return $this->sendResponse($role, 'Role updated successfully.');
    }

    // Delete a role
    public function destroy($id)
    {
        $role = Role::find($id);

        if (!$role) {
            return $this->sendError('Role not found.');
        }

        $role->delete();

        return $this->sendResponse(null, 'Role deleted successfully.');
    }
}
