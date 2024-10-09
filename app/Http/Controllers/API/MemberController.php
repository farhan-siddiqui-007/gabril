<?php

namespace App\Http\Controllers\API;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MemberController extends Controller
{
    /**
     * Fetch all members
     */
    public function index(Request $request)
    {
        return response()->json(User::where("organization_id",$request->organization_id)->get(), 200);
    }

    /**
     * Fetch a specific member
     */
    public function show($id)
    {
        $member = User::find($id);

        if (!$member) {
            return response()->json(['error' => 'Member not found'], 404);
        }

        return response()->json($member, 200);
    }

    /**
     * Create a new member
     */
    public function store(Request $request)
    {
        $validatedData = Validator::make($request->all(), [
             'organization_id' => 'required|exists:organizations,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'status' => 'nullable|integer',
            'phone' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        if ($validatedData->fails()) {
            return response()->json($validatedData->errors(), 422);
        }
        $validatedData['password'] = bcrypt($validatedData['password']); // Hash the password

        $member = User::create($validatedData);

        return response()->json($member, 201); // HTTP 201 for created
    }

    /**
     * Update an existing member
     */
    public function update(Request $request, $id)
    {
        $member = User::find($id);

        if (!$member) {
            return response()->json(['error' => 'Member not found'], 404);
        }

        $validatedData = Validator::make($request->all(), [
             'organization_id' => 'required|exists:organizations,id',
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:users,email,' . $id,
            'status' => 'nullable|integer',
            'phone' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        if ($validatedData->fails()) {
            return response()->json($validatedData->errors(), 422);
        }
        if (!empty($validatedData['password'])) {
            $validatedData['password'] = bcrypt($validatedData['password']); // Re-hash password if updated
        }
        if ($request->hasFile('image')) {
            $validatedData['image'] = Helper::uploader($request,'image', 'uploaded/profile_image');
        }
        $member->update($validatedData);

        return response()->json($member, 200); // HTTP 200 for OK
    }

    /**
     * Delete a member
     */
    public function destroy($id)
    {
        $member = User::find($id);

        if (!$member) {
            return response()->json(['error' => 'Member not found'], 404);
        }

        $member->delete();

        return response()->json(['message' => 'Member deleted successfully'], 200);
    }
}
