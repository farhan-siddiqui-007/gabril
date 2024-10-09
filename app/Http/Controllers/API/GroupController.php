<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Helpers\Helper;
use Illuminate\Support\Facades\Validator;
class GroupController extends Controller
{
    /**
     * Fetch all groups
     */
    public function index(Request $request)
    {
        return response()->json(Group::where("organization_id",$request->organization_id)->get(), 200);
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
    public function store(Request $request, Helper $helper)
    {
        // Validate the request data
        $validatedData = Validator::make($request->all(), [
            'organization_id' => 'sometimes|required|exists:organizations,id',
            'name' => 'nullable|string',
            'description' => 'nullable|string',
            'status' => 'nullable|integer',
            'created_by' => 'required|exists:users,id', // Assuming 'created_by' references a user
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validation for image upload
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validation for image upload
        ]);

        if ($validatedData->fails()) {
            return response()->json($validatedData->errors(), 422);
        }
        // Handle file uploads for banner and avatar
        if ($request->hasFile('banner')) {
            $validatedData['banner'] = $helper->uploader($request, 'banner', 'uploads/organization_'.$request->organization_id.'/groups/banners');
        }
        // Handle file uploads for banner and avatar
        if ($request->hasFile('avatar')) {
            $validatedData['avatar'] = $helper->uploader($request, 'avatar', 'uploads/organization_'.$request->organization_id.'/groups/avatars');
        }

        // Create a new group using the validated data
        $group = Group::create($validatedData);

        return response()->json($group, 201); // HTTP 201 for Created
    }

    /**
     * Update an existing group
     */
    public function update(Request $request, $id, Helper $helper)
    {
        $group = Group::find($id);

        if (!$group) {
            return response()->json(['error' => 'Group not found'], 404);
        }

        // Validate the request data
        $validatedData = Validator::make($request->all(), [
            'organization_id' => 'sometimes|required|exists:organizations,id',
            'name' => 'nullable|string',
            'description' => 'nullable|string',
            'status' => 'nullable|integer',
            'created_by' => 'sometimes|required|exists:users,id', // Sometimes required for updates
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validation for image upload
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validation for image upload
        ]);

        if ($validatedData->fails()) {
            return response()->json($validatedData->errors(), 422);
        }
        // Handle file uploads for banner and avatar
        if ($request->hasFile('banner')) {
            $validatedData['banner'] = $helper->uploader($request, 'banner', 'uploads/organization_'.$request->organization_id.'/groups/banners');
        }
        // Handle file uploads for banner and avatar
        if ($request->hasFile('avatar')) {
            $validatedData['avatar'] = $helper->uploader($request, 'avatar', 'uploads/organization_'.$request->organization_id.'/groups/avatars');
        }

        // Update the group with validated data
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
