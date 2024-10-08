<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    /**
     * Fetch all members
     */
    public function index()
    {
        return response()->json(User::all(), 200);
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
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6',
            'organization_id' => 'nullable|exists:organizations,id',
            'status' => 'nullable|integer',
            'is_admin' => 'nullable|integer',
            'phone' => 'nullable|string',
            'device_token' => 'nullable|string',
            'image' => 'nullable|string',
        ]);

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

        $validatedData = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6',
            'organization_id' => 'nullable|exists:organizations,id',
            'status' => 'nullable|integer',
            'is_admin' => 'nullable|integer',
            'phone' => 'nullable|string',
            'device_token' => 'nullable|string',
            'image' => 'nullable|string',
        ]);

        if (!empty($validatedData['password'])) {
            $validatedData['password'] = bcrypt($validatedData['password']); // Re-hash password if updated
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
