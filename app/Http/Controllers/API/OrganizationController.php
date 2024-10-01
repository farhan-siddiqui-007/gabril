<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Organization;
use Illuminate\Support\Facades\Auth;
use Hash;
use DB;
/**
 * @OA\Tag(
 *     name="Organizations",
 *     description="Organization management"
 * )
 */
class OrganizationController extends BaseController
{
     /**
     * @OA\Post(
     *     path="/organizations/register",
     *     tags={"Organizations"},
     *     summary="Register a new organization and user",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name", "email", "password", "password_confirmation", "organization_name", "organization_type"},
     *             @OA\Property(property="name", type="string", example="John Doe"),
     *             @OA\Property(property="email", type="string", format="email", example="johndoe@example.com"),
     *             @OA\Property(property="phone", type="string", example="+123456789"),
     *             @OA\Property(property="email_verified", type="integer", example=1),
     *             @OA\Property(property="password", type="string", example="password123"),
     *             @OA\Property(property="password_confirmation", type="string", example="password123"),
     *             @OA\Property(property="organization_name", type="string", example="Doe Enterprises"),
     *             @OA\Property(property="organization_type", type="integer", example=1),
     *             @OA\Property(property="address", type="string", example="123 Business St."),
     *             @OA\Property(property="contact_phone", type="string", example="+987654321"),
     *             @OA\Property(property="contact_email", type="string", format="email", example="contact@doeenterprises.com"),
     *             @OA\Property(property="state", type="string", example="California"),
     *             @OA\Property(property="city", type="string", example="Los Angeles"),
     *             @OA\Property(property="country", type="string", example="USA"),
     *             @OA\Property(property="zipcode", type="string", example="90001"),
     *             @OA\Property(property="website", type="string", example="https://doeenterprises.com"),
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Admin and organization created successfully",
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="error", type="string", example="Validation failed."),
     *             @OA\Property(property="errors", type="object")
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Registration failed",
     *         @OA\JsonContent(
     *             @OA\Property(property="error", type="string", example="Registration failed, please try again later.")
     *         )
     *     )
     * )
     */
    public function registration(Request $request)
    {
        // Validate the request input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:255',
            'email_verified' => 'required|in:1,0',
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
        ]);

        DB::beginTransaction();

        try {
            // 1. Create the user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'is_admin' => 1,
                'status' => $request->email_verified,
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
            $data['user'] = $user;
            $data['token'] =  $user->createToken('MyApp')->accessToken;
            $data['organization'] = $organization;
            // Send response
            return $this->sendResponse($data, 'Admin and organization created successfully. Kindly select a plan for your organization to continue.');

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
