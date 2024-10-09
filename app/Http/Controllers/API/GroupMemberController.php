<?php

namespace App\Http\Controllers\API;

use App\Models\GroupMember;
use App\Models\Group;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class GroupMemberController extends BaseController
{
    /**
     * Fetch all members of a group.
     */
    public function index($groupId)
    {
        $group = Group::find($groupId);

        if (!$group) {
            return $this->sendError('Group not found', [], 404);
        }

        $members = $group->members()->where('status', 1)->get(); // Only retrieve active members
        return $this->sendResponse($members, 'Active group members retrieved successfully.');
    }

    /**
     * Handle a request to join a group (Pending status initially).
     */
    public function requestToJoin(Request $request)
    {
        $validatedData = Validator::make($request->all(), [
            'organization_id' => 'required|exists:organizations,id',
            'group_id' => 'required|exists:groups,id',
            'user_id' => 'required|exists:users,id',
        ]);

        if ($validatedData->fails()) {
            return $this->sendError('Validation Error.', $validatedData->errors(), 422);
        }

        $data = $validatedData->validated();
        $data['status'] = 0; // Pending status

        $existingMember = GroupMember::where('group_id', $data['group_id'])
                                     ->where('user_id', $data['user_id'])
                                     ->first();

        if ($existingMember) {
            return $this->sendError('User has already requested to join this group or is already a member.', [], 409);
        }

        $groupMember = GroupMember::create($data);

        return $this->sendResponse($groupMember, 'Join request sent successfully.');
    }

    /**
     * Approve a join request.
     */
    public function approveJoinRequest($groupId, $userId)
    {
        $groupMember = GroupMember::where('group_id', $groupId)->where('user_id', $userId)->first();

        if (!$groupMember) {
            return $this->sendError('Join request not found', [], 404);
        }

        if ($groupMember->status != 0) {
            return $this->sendError('This request has already been processed.', [], 400);
        }

        $groupMember->update(['status' => 1]); // Approve and make the user active

        return $this->sendResponse($groupMember, 'Join request approved and user is now active.');
    }

    /**
     * Deny a join request.
     */
    public function denyJoinRequest($groupId, $userId)
    {
        $groupMember = GroupMember::where('group_id', $groupId)->where('user_id', $userId)->first();

        if (!$groupMember) {
            return $this->sendError('Join request not found', [], 404);
        }

        if ($groupMember->status != 0) {
            return $this->sendError('This request has already been processed.', [], 400);
        }

        $groupMember->delete(); // Deny the request by deleting the record

        return $this->sendResponse([], 'Join request denied successfully.');
    }

    /**
     * Mark a member as inactive.
     */
    public function deactivateMember($groupId, $userId)
    {
        $groupMember = GroupMember::where('group_id', $groupId)->where('user_id', $userId)->first();

        if (!$groupMember) {
            return $this->sendError('Group member not found', [], 404);
        }

        if ($groupMember->status == 2) {
            return $this->sendError('User is already inactive.', [], 400);
        }

        $groupMember->update(['status' => 2]); // Set status to inactive

        return $this->sendResponse($groupMember, 'Member has been marked as inactive.');
    }

    /**
     * Mark a member as active.
     */
    public function activateMember($groupId, $userId)
    {
        $groupMember = GroupMember::where('group_id', $groupId)->where('user_id', $userId)->first();

        if (!$groupMember) {
            return $this->sendError('Group member not found', [], 404);
        }

        if ($groupMember->status == 1) {
            return $this->sendError('User is already active.', [], 400);
        }

        $groupMember->update(['status' => 1]); // Set status to active

        return $this->sendResponse($groupMember, 'Member has been marked as active.');
    }
}
