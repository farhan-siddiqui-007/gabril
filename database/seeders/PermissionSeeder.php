<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission; // Ensure you have the Permission model
use Illuminate\Support\Facades\DB;


class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $permissions = [
            // Post Permissions
            ['name' => 'create_post', 'description' => 'Create a new post'],
            ['name' => 'edit_post', 'description' => 'Edit an existing post'],
            ['name' => 'delete_post', 'description' => 'Delete a post'],
            ['name' => 'view_post', 'description' => 'View a post'],

            // Comment Permissions
            ['name' => 'create_comment', 'description' => 'Create a new comment'],
            ['name' => 'edit_comment', 'description' => 'Edit a comment'],
            ['name' => 'delete_comment', 'description' => 'Delete a comment'],
            ['name' => 'view_comment', 'description' => 'View a comment'],

            // Member Permissions
            ['name' => 'create_member', 'description' => 'Create a new member'],
            ['name' => 'edit_member', 'description' => 'Edit an existing member'],
            ['name' => 'delete_member', 'description' => 'Delete a member'],
            ['name' => 'view_member', 'description' => 'View a member'],
            ['name' => 'update_member_status', 'description' => 'Update the status of a member'],

            // Role Permissions
            ['name' => 'assign_roles', 'description' => 'Assign roles to users'],
            ['name' => 'edit_roles', 'description' => 'Edit roles of users'],
            ['name' => 'delete_roles', 'description' => 'Delete roles'],
            ['name' => 'view_roles', 'description' => 'View roles'],

            // General Permissions
            ['name' => 'manage_settings', 'description' => 'Manage application settings'],
            ['name' => 'view_dashboard', 'description' => 'View the application dashboard'],
            ['name' => 'view_transaction', 'description' => 'View transaction'],
            ['name' => 'make_transaction', 'description' => 'Make Transaction '],

            // Group Permissions
            ['name' => 'create_group', 'description' => 'Create a new group'],
            ['name' => 'edit_group', 'description' => 'Edit an existing group'],
            ['name' => 'delete_group', 'description' => 'Delete a group'],
            ['name' => 'view_group', 'description' => 'View a group'],
            ['name' => 'reset_group_code', 'description' => 'Reset the group code'],

            // Group Member Permissions
            ['name' => 'view_group_members', 'description' => 'View the members of a group'],
            ['name' => 'request_to_join_group', 'description' => 'Request to join a group'],
            ['name' => 'approve_group_join_request', 'description' => 'Approve a join request for a group'],
            ['name' => 'deny_group_join_request', 'description' => 'Deny a join request for a group'],
            ['name' => 'update_group_join_requests', 'description' => 'Update multiple join requests for a group'],
            ['name' => 'add_members_to_group', 'description' => 'Add new members to a group'],
            ['name' => 'generate_group_invite_link', 'description' => 'Generate an invite link for a group'],
            ['name' => 'generate_group_invite_code', 'description' => 'Generate an invite code for a group'],
            ['name' => 'make_group_member_admin', 'description' => 'Make a member an admin of the group'],
            ['name' => 'remove_group_member_admin', 'description' => 'Remove admin rights from a group member'],
            ['name' => 'remove_member_from_group', 'description' => 'Remove a member from the group'],
            ['name' => 'leave_group', 'description' => 'Allow a user to leave a group'],
        ];

        // Insert permissions into the database
        foreach ($permissions as $permission) {
            Permission::create([
                'name' => $permission['name'],
                'description' => $permission['description'],
            ]);
        }
    }
}
