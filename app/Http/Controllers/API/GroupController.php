<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;

class GroupController extends Controller
{
    /**
     * Fetch all groups
     */
    public function index()
    {
        return response()->json(Group::all(), 200);
    }

    /**
     * Fetch a specific group
     */
    public function show($id)
    {
        $group = Group::find($id);

        if ($group) {
            return response()->json($group, 200);
        } else {
            return response()->json(['error' => 'Group not found'], 404);
        }
    }

    /**
     * Create a new group
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'organization_id' => 'required|exists:organizations,id',
            'name' => 'nullable|string',
            'description' => 'nullable|string',
            'status' => 'nullable|integer',
        ]);

        $group = Group::create($validatedData);

        return response()->json($group, 201); // HTTP 201 for Created
    }

    /**
     * Update an existing group
     */
    public function update(Request $request, $id)
    {
        $group = Group::find($id);

        if (!$group) {
            return response()->json(['error' => 'Group not found'], 404);
        }

        $validatedData = $request->validate([
            'organization_id' => 'sometimes|required|exists:organizations,id',
            'name' => 'nullable|string',
            'description' => 'nullable|string',
            'status' => 'nullable|integer',
        ]);

        $group->update($validatedData);

        return response()->json($group, 200); // HTTP 200 for OK
    }

    /**
     * Delete a group
     */
    public function destroy($id)
    {
        $group = Group::find($id);

        if (!$group) {
            return response()->json(['error' => 'Group not found'], 404);
        }

        $group->delete();

        return response()->json(['message' => 'Group deleted successfully'], 200); // HTTP 200 for OK
    }
}
