<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User; // Ensure you import the User model

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create roles
        $adminRole = Role::create(['name' => 'admin', 'guard_name' => 'api']);
        $editorRole = Role::create(['name' => 'member', 'guard_name' => 'api']);
        $viewerRole = Role::create(['name' => 'group_admin', 'guard_name' => 'api']);

        // Get all permissions
        $permissions = Permission::all();

        // Assign permissions to the roles
        $adminRole->givePermissionTo($permissions); // Admin gets all permissions
        $editorRole->givePermissionTo('group_management','leave_group', 'view_group_members', 'view_group'); // Editor gets limited permissions
        $viewerRole->givePermissionTo('group_management','leave_group','remove_member_from_group','make_group_member_admin','generate_group_invite_code','generate_group_invite_link','add_members_to_group','update_group_join_requests','view_group_members','reset_group_code','edit_group'); // Viewer gets only 'view_post'

    }
}
