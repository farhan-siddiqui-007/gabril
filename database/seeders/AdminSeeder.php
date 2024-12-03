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
        $adminRole = Role::create(['name' => 'admin']);
        $editorRole = Role::create(['name' => 'member']);
        $viewerRole = Role::create(['name' => 'group_admin']);

        // Get all permissions
        $permissions = Permission::all();

        // Assign permissions to the roles
        $adminRole->givePermissionTo($permissions); // Admin gets all permissions
        $editorRole->givePermissionTo('create_post', 'edit_post', 'view_post'); // Editor gets limited permissions
        $viewerRole->givePermissionTo('view_post'); // Viewer gets only 'view_post'

        // Create an admin user
        $adminUser = User::create([
            'name' => 'Admin User',
            'email' => 'admin@gmail.com',  // Change this to the desired admin email
            'password' => bcrypt('123'), // Ensure you use a secure password
        ]);

        // Assign the admin role to the user
        $adminUser->assignRole('admin');
    }
}
