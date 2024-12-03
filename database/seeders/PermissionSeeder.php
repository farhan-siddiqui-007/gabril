<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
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
            ['name' => 'create_post'],
            ['name' => 'edit_post'],
            ['name' => 'delete_post'],
            ['name' => 'view_post'],

            // Comment Permissions
            ['name' => 'create_comment'],
            ['name' => 'edit_comment'],
            ['name' => 'delete_comment'],
            ['name' => 'view_comment'],

            // Member Permissions
            ['name' => 'create_member'],
            ['name' => 'edit_member'],
            ['name' => 'delete_member'],
            ['name' => 'view_member'],
            ['name' => 'update_member_status'],

            // Role Permissions
            ['name' => 'assign_roles'],
            ['name' => 'edit_roles'],
            ['name' => 'delete_roles'],
            ['name' => 'view_roles'],

            // General Permissions
            ['name' => 'manage_settings'],
            ['name' => 'view_dashboard'],
            ['name' => 'view_transaction'],
            ['name' => 'make_transaction'],

            // Group Permissions
            ['name' => 'create_group'],
            ['name' => 'edit_group'],
            ['name' => 'delete_group'],
            ['name' => 'view_group'],
            ['name' => 'reset_group_code'],

            // Group Member Permissions
            ['name' => 'view_group_members'],
            ['name' => 'request_to_join_group'],
            ['name' => 'approve_group_join_request'],
            ['name' => 'deny_group_join_request'],
            ['name' => 'update_group_join_requests'],
            ['name' => 'add_members_to_group'],
            ['name' => 'generate_group_invite_link'],
            ['name' => 'generate_group_invite_code'],
            ['name' => 'make_group_member_admin'],
            ['name' => 'remove_group_member_admin'],
            ['name' => 'remove_member_from_group'],
            ['name' => 'leave_group'],
        ];


        // Insert permissions into the database
        foreach ($permissions as $permission) {
            Permission::create([
                'name' => $permission['name'],
                // 'guard' => 'api'
            ]);
        }
    }
}
