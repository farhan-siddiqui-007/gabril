<?php

namespace App\Http\Controllers\API;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\API\BaseController;
use Illuminate\Support\Facades\Validator;
use App\Helpers\Helper;
use App\Mail\MemberMail;
use App\Models\OrderDetail;
use Illuminate\Support\Facades\Mail;

class IndividualMemberController extends BaseController
{
    /**
     * Fetch all members
     */
    public function index(Request $request)
    {
        $authUser = $request->user();
        $members = User::where("organization_id", $authUser->organization_id)->get();
        return $this->sendResponse($members, 'Members retrieved successfully.');
    }

    /**
     * Fetch all members
     */
    public function deleted_index(Request $request)
    {
        $authUser = $request->user();
        $members = User::onlyTrashed()->where("organization_id", $authUser->organization_id)->get();
        return $this->sendResponse($members, 'Members retrieved successfully.');
    }

    public function restore($id, Request $request)
    {
        $authUser = $request->user();
        if (!$authUser->is_admin) {
            return $this->sendError('Unauthorized. Only organization leaders can perform this action.', [], 403);
        }

        $member = User::onlyTrashed()->find($id);

        if (!$member) {
            return $this->sendError('Member not found', [], 404);
        }

        $member->restore();
        return $this->sendResponse($member, 'Member restored successfully.');
    }
    /**
     * Delete a member
     */
    public function hard_destroy($id, Request $request)
    {
        $authUser = $request->user();
        if (!$authUser->is_admin) {
            return $this->sendError('Unauthorized. Only organization leaders can perform this action.', [], 403);
        }

        $member = User::onlyTrashed()->find($id);

        if (!$member) {
            return $this->sendError('Member not found', [], 404);
        }

        $member->forceDelete();
        return $this->sendResponse($member, 'Member deleted successfully.');
    }
    /**
     * Fetch a specific member
     */
    public function show($id)
    {
        $member = User::find($id);

        if (!$member) {
            return $this->sendError('Member not found', [], 404);
        }

        return $this->sendResponse($member, 'Member retrieved successfully.');
    }

    /**
     * Create a new member
     */
    public function store(Request $request,Helper $helper)
    {
        $authUser = $request->user();
        if (!$authUser->is_admin) {
            return $this->sendError('Unauthorized. Only organization leaders can perform this action.', [], 403);
        }

        // $stripe = new \Stripe\StripeClient(config('services.stripe.secret'));

        try {
            // Get first active subscription

            // $subscriptions = $stripe->subscriptions->all([
            //     'customer' => $authUser->organization->cid_stripe,
            //     'status' => 'active',
            //     'limit' => 1
            // ]);

            $organization = $authUser->organization;
            if (!$organization || empty($organization->cid_stripe)) {
               return $this->sendError('No active subscription found.', [], 403);
            }
            // $subscription = $subscriptions->first();

            // if (!$subscription) {
            //     return $this->sendError('No active Stripe subscription found.', [], 403);
            // }

            // Find matching order details
            // $orderDetails = OrderDetail::where('st_subscription_id', $subscription->id)->first();

            $orderDetails = OrderDetail::whereHas('order', function ($q) use ($organization) {
                    $q->where('organization_id', $organization->id);
                })->latest()->first();

            if (!$orderDetails) {
                return $this->sendError('No matching subscription found in local database.', [], 404);
            }

            // Count members in the organization
            $allMembersCount = User::where('organization_id', $authUser->organization_id)->count();

            // Check if member limit exceeded
            if ($allMembersCount >= $orderDetails->quantity) {
                return $this->sendError('Member limit exceeded. You cannot create more members.', ['member_limit_exceeded' => true] , 403);
            }

        } catch (\Throwable $e) {
            return $this->sendError('Stripe error: ' . $e->getMessage(), [], 500);
        }

        // Validate input
        $validatedData = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'status' => 'nullable|integer',
            'phone' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240',
        ]);

        if ($validatedData->fails()) {
            return $this->sendError('Validation Error', $validatedData->errors(), 422);
        }

        $data = $validatedData->validated();
        $data['password'] = bcrypt($request->password);
        $data['organization_id'] = $authUser->organization_id;
        $data['is_individual'] = 1;
        $data['individual_parent_id'] = $authUser->id;
        if ($request->hasFile('image')) {
            $data['image'] = $helper->uploader($request, 'image', 'uploaded/profile_image');
        }
        $member = User::create($data);
        $member->assignRole('member');
        Mail::to($request->email)->send(new MemberMail($request->name,$request->email,$request->password));

        return $this->sendResponse($member, 'Member created successfully.', 201);
    }

    /**
     * Update an existing member
     */
    public function update(Request $request, $id, Helper $helper)
    {
        $authUser = $request->user();
        if (!$authUser->is_admin) {
            return $this->sendError('Unauthorized. Only organization leaders can perform this action.', [], 403);
        }

        $member = User::find($id);

        if (!$member) {
            return $this->sendError('Member not found', [], 404);
        }
        // Validate input
        $validatedData = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'status' => 'nullable|integer',
            'phone' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240',
        ]);

        if ($validatedData->fails()) {
            return $this->sendError('Validation Error', $validatedData->errors(), 422);
        }

        $data = $validatedData->validated();
        if (!empty($request->password)) {
            $data['password'] = bcrypt($request->password);
        }

        if ($request->hasFile('image')) {
            $data['image'] = $helper->uploader($request, 'image', 'uploaded/profile_image');
        }

        $member->update($data);

        return $this->sendResponse($member, 'Member updated successfully.');
    }

    /**
     * Delete a member
     */
    public function destroy($id, Request $request)
    {
        $authUser = $request->user();
        if (!$authUser->is_admin) {
            return $this->sendError('Unauthorized. Only organization leaders can perform this action.', [], 403);
        }

        $member = User::find($id);

        if (!$member) {
            return $this->sendError('Member not found', [], 404);
        }

        // $member->delete();
        $member->forceDelete();

        return $this->sendResponse([], 'Member deleted successfully.');
    }
    /**
     * Update the status of a user.
     */
    public function updateUserStatus(Request $request)
    {
        $authUser = $request->user();
        if (!$authUser->is_admin) {
            return $this->sendError('Unauthorized. Only organization leaders can perform this action.', [], 403);
        }
        $request->validate([
            'id' => 'required|integer|exists:users,id',
            'status' => 'required',
        ]);
        $user = User::find($request->id);
        $user->status = $request->status;
        $user->save();
        return $this->sendResponse([$user], 'Member status updated successfully.');
    }
}
