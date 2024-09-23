<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Organization;
use Illuminate\Support\Facades\Auth;
use Hash;
use DB;

class OrganizationController extends BaseController
{
//     public function registration(Request $request)
// {
//     // Validate the request input
//     $request->validate([
//         'name' => 'required|string|max:255',
//         'email' => 'required|string|email|max:255|unique:users',
//         'phone' => 'nullable|string|max:255',
//         'email_verified' => 'required|in:1',
//         'password' => 'required|string|min:6|confirmed',
//         'organization_name' => 'required|string|max:255',
//         'organization_type' => 'required|integer',
//         'address' => 'nullable|string|max:255',
//         'contact_phone' => 'nullable|string|max:255',
//         'contact_email' => 'nullable|string|email|max:255',
//         'state' => 'nullable|string|max:255',
//         'city' => 'nullable|string|max:255',
//         'country' => 'nullable|string|max:255',
//         'zipcode' => 'nullable|string|max:255',
//         'website' => 'nullable|string|max:255',
//         // 'expires_at' => 'nullable|date',
//     ],[
//         'email_verified.in'=> "Kindly verify your email address"
//     ]);

//     // 1. Create the user
//     $user = User::create([
//         'name' => $request->name,
//         'email' => $request->email,
//         'phone' => $request->phone,
//         'is_admin' => 1,
//         'status' => 1,
//         'email_verified_at' => time(), //add timestamp
//         'password' => Hash::make($request->password),
//     ]);

//     // 2. Create the organization with all the data
//     $organization = Organization::create([
//         'name' => $request->organization_name,
//         'organization_type' => $request->organization_type,
//         'address' => $request->address,
//         'contact_phone' => $request->contact_phone,
//         'contact_email' => $request->contact_email,
//         'state' => $request->state,
//         'city' => $request->city,
//         'country' => $request->country,
//         'zipcode' => $request->zipcode,
//         'website' => $request->website,
//         'admin_id' => $user->id, // Assuming the user is the admin
//         // 'expires_at' => $request->expires_at,
//     ]);

//     // 3. Update the user with organization_id
//     $user->organization_id = $organization->id;
//     $user->save();

//     // Send response
//     return $this->sendResponse($user, 'Admin and organization created successfully,Kindly select plan for your organization to continue.');
// }
    public function registration(Request $request)
    {
        // Validate the request input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:255',
            'email_verified' => 'required|in:1',
            'password' => 'required|string|min:6|confirmed',
            'organization_name' => 'required|string|max:255',
            'organization_type' => 'required|integer',
            'address' => 'nullable|string|max:255',
            'contact_phone' => 'nullable|string|max:255',
            'contact_email' => 'nullable|string|email|max:255',
            'state' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'zipcode' => 'nullable|string|max:255',
            'website' => 'nullable|string|max:255',
        ], [
            'email_verified.in' => "Kindly verify your email address"
        ]);

        DB::beginTransaction();

        try {
            // 1. Create the user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'is_admin' => 1,
                'status' => 1,
                'email_verified_at' => now(), // Timestamp with Carbon
                'password' => Hash::make($request->password),
            ]);

            // 2. Create the organization with all the data
            $organization = Organization::create([
                'name' => $request->organization_name,
                'organization_type' => $request->organization_type,
                'address' => $request->address,
                'contact_phone' => $request->contact_phone,
                'contact_email' => $request->contact_email,
                'state' => $request->state,
                'city' => $request->city,
                'country' => $request->country,
                'zipcode' => $request->zipcode,
                'website' => $request->website,
                'admin_id' => $user->id, // Assuming the user is the admin
            ]);

            // 3. Update the user with organization_id
            $user->organization_id = $organization->id;
            $user->save();

            // Commit the transaction
            DB::commit();
            $user['organization'] = $organization;
            // Send response
            return $this->sendResponse($user, 'Admin and organization created successfully. Kindly select a plan for your organization to continue.');

        } catch (\Exception $e) {
            // Rollback the transaction in case of error
            DB::rollBack();

            // Log the error (optional)
            \Log::error('User/Organization Creation Failed: ' . $e->getMessage());

            // Return an error response
            return $this->sendError('Registration failed, please try again later.', 500);
        }
    }
}
