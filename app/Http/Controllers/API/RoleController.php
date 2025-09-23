<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\API\BaseController as BaseController;

class RoleController extends BaseController
{
    // List all roles
    public function index(Request $request)
    {
        // Check if user has permission to manage roles
        if (!auth()->user()->can('manage_roles')) {
            return $this->sendError('Insufficient permissions. You need manage_roles permission.', [], 403);
        }

        $roles = Role::where('organization_id',$request->organization_id)->orWhere('organization_id',null)->get();
        return $this->sendResponse($roles, 'Roles retrieved successfully.');
    }

    // Create a new role
    public function store(Request $request)
    {
        // Check if user has permission to manage roles
        if (!auth()->user()->can('manage_roles')) {
            return $this->sendError('Insufficient permissions. You need manage_roles permission.', [], 403);
        }

        $validatedData = Validator::make($request->all(), [
            'organization_id' => 'required|exists:organizations,id',
            'name' => 'required|string|unique:roles,name,NULL,id,organization_id,' . $request->organization_id,
        ]);

        if ($validatedData->fails()) {
            return $this->sendError('Validation Error.', $validatedData->errors(), 422);
        }
        $role = Role::create(['name' => $request->name,'organization_id' => $request->organization_id,'guard_name'=>'web']);

        return $this->sendResponse($role, 'Role created successfully.');
    }

    // Show a specific role
    public function show($id)
    {
        // Check if user has permission to manage roles
        if (!auth()->user()->can('manage_roles')) {
            return $this->sendError('Insufficient permissions. You need manage_roles permission.', [], 403);
        }

        $role = Role::find($id);

        if (!$role) {
            return $this->sendError('Role not found.');
        }

        return $this->sendResponse($role, 'Role retrieved successfully.');
    }

    // Update a role
    public function update(Request $request, $id)
    {
        // Check if user has permission to manage roles
        if (!auth()->user()->can('manage_roles')) {
            return $this->sendError('Insufficient permissions. You need manage_roles permission.', [], 403);
        }

        $role = Role::find($id);

        if (!$role) {
            return $this->sendError('Role not found.');
        }

        $validatedData = Validator::make($request->all(), [
            'organization_id' => 'required|exists:organizations,id',
            'name' => 'required|string|unique:roles,name,' . $id . ',id,organization_id,' . $request->organization_id,
        ]);

        if ($validatedData->fails()) {
            return $this->sendError('Validation Error.', $validatedData->errors(), 422);
        }
        $role->update(['name' => $request->name,'guard_name'=>'web']);

        return $this->sendResponse($role, 'Role updated successfully.');
    }

    // Delete a role
    public function destroy($id)
    {
        // Check if user has permission to manage roles
        if (!auth()->user()->can('manage_roles')) {
            return $this->sendError('Insufficient permissions. You need manage_roles permission.', [], 403);
        }

        $role = Role::find($id);

        if (!$role) {
            return $this->sendError('Role not found.');
        }

        $role->delete();

        return $this->sendResponse(null, 'Role deleted successfully.');
    }
}
