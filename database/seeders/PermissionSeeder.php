<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            // Users
            ['name' => 'Read User', 'slug' => 'read-user', 'group_name' => 'User Management', 'description' => 'Read users'],
            ['name' => 'Create User', 'slug' => 'create-user', 'group_name' => 'User Management', 'description' => 'Create users'],
            ['name' => 'Update User', 'slug' => 'update-user', 'group_name' => 'User Management', 'description' => 'Update users'],
            ['name' => 'Delete User', 'slug' => 'delete-user', 'group_name' => 'User Management', 'description' => 'Delete users'],
            // Roles
            ['name' => 'Read Role', 'slug' => 'read-role', 'group_name' => 'Role Management', 'description' => 'Read roles'],
            ['name' => 'Create Role', 'slug' => 'create-role', 'group_name' => 'Role Management', 'description' => 'Create roles'],
            ['name' => 'Update Role', 'slug' => 'update-role', 'group_name' => 'Role Management', 'description' => 'Update roles'],
            ['name' => 'Delete Role', 'slug' => 'delete-role', 'group_name' => 'Role Management', 'description' => 'Delete roles'],
            // Permissions
            ['name' => 'Read Permission', 'slug' => 'read-permission', 'group_name' => 'Permission Management', 'description' => 'Read permissions'],
            ['name' => 'Create Permission', 'slug' => 'create-permission', 'group_name' => 'Permission Management', 'description' => 'Create permissions'],
            ['name' => 'Update Permission', 'slug' => 'update-permission', 'group_name' => 'Permission Management', 'description' => 'Update permissions'],
            ['name' => 'Delete Permission', 'slug' => 'delete-permission', 'group_name' => 'Permission Management', 'description' => 'Delete permissions'],
            // Role Permissions
            ['name' => 'Read Role Permission', 'slug' => 'read-role-permission', 'group_name' => 'Role Permission Management', 'description' => 'Read role permissions'],
            ['name' => 'Create Role Permission', 'slug' => 'create-role-permission', 'group_name' => 'Role Permission Management', 'description' => 'Create role permissions'],
            ['name' => 'Update Role Permission', 'slug' => 'update-role-permission', 'group_name' => 'Role Permission Management', 'description' => 'Update role permissions'],
            ['name' => 'Delete Role Permission', 'slug' => 'delete-role-permission', 'group_name' => 'Role Permission Management', 'description' => 'Delete role permissions'],
            // Teams
            ['name' => 'Read Teams', 'slug' => 'read-teams', 'group_name' => 'Team Management', 'description' => 'Read teams'],
            ['name' => 'Create Teams', 'slug' => 'create-teams', 'group_name' => 'Team Management', 'description' => 'Create teams'],
            ['name' => 'Update Teams', 'slug' => 'update-teams', 'group_name' => 'Team Management', 'description' => 'Update teams'],
            ['name' => 'Delete Teams', 'slug' => 'delete-teams', 'group_name' => 'Team Management', 'description' => 'Delete teams'],
            // Settings
            ['name' => 'Read Setting', 'slug' => 'read-settings', 'group_name' => 'Settings', 'description' => 'Read settings'],
            ['name' => 'Create Setting', 'slug' => 'create-settings', 'group_name' => 'Settings', 'description' => 'Create settings'],
            ['name' => 'Update Setting', 'slug' => 'update-settings', 'group_name' => 'Settings', 'description' => 'Update settings'],
            ['name' => 'Delete Setting', 'slug' => 'delete-settings', 'group_name' => 'Settings', 'description' => 'Delete settings'],
            // Dashboard
            ['name' => 'Read Dashboard', 'slug' => 'read-dashboard', 'group_name' => 'Dashboard', 'description' => 'Access dashboard'],
            // Categories
            ['name' => 'Read Category', 'slug' => 'read-category', 'group_name' => 'Category Management', 'description' => 'Read categories'],
            ['name' => 'Create Category', 'slug' => 'create-category', 'group_name' => 'Category Management', 'description' => 'Create categories'],
            ['name' => 'Update Category', 'slug' => 'update-category', 'group_name' => 'Category Management', 'description' => 'Update categories'],
            ['name' => 'Delete Category', 'slug' => 'delete-category', 'group_name' => 'Category Management', 'description' => 'Delete categories'],
            // Brands
            ['name' => 'Read Brand', 'slug' => 'read-brand', 'group_name' => 'Brand Management', 'description' => 'Read brands'],
            ['name' => 'Create Brand', 'slug' => 'create-brand', 'group_name' => 'Brand Management', 'description' => 'Create brands'],
            ['name' => 'Update Brand', 'slug' => 'update-brand', 'group_name' => 'Brand Management', 'description' => 'Update brands'],
            ['name' => 'Delete Brand', 'slug' => 'delete-brand', 'group_name' => 'Brand Management', 'description' => 'Delete brands'],
            // Category Brands
            ['name' => 'Read Category Brand', 'slug' => 'read-category-brand', 'group_name' => 'Category Brand Management', 'description' => 'Read category brands'],
            ['name' => 'Create Category Brand', 'slug' => 'create-category-brand', 'group_name' => 'Category Brand Management', 'description' => 'Create category brands'],
            ['name' => 'Update Category Brand', 'slug' => 'update-category-brand', 'group_name' => 'Category Brand Management', 'description' => 'Update category brands'],
            ['name' => 'Delete Category Brand', 'slug' => 'delete-category-brand', 'group_name' => 'Category Brand Management', 'description' => 'Delete category brands'],
            // Products
            ['name' => 'Read Product', 'slug' => 'read-product', 'group_name' => 'Product Management', 'description' => 'Read products'],
            ['name' => 'Create Product', 'slug' => 'create-product', 'group_name' => 'Product Management', 'description' => 'Create products'],
            ['name' => 'Update Product', 'slug' => 'update-product', 'group_name' => 'Product Management', 'description' => 'Update products'],
            ['name' => 'Delete Product', 'slug' => 'delete-product', 'group_name' => 'Product Management', 'description' => 'Delete products'],
            // Contents
            ['name' => 'Read Content', 'slug' => 'read-content', 'group_name' => 'Content Management', 'description' => 'Read contents'],
            ['name' => 'Create Content', 'slug' => 'create-content', 'group_name' => 'Content Management', 'description' => 'Create contents'],
            ['name' => 'Update Content', 'slug' => 'update-content', 'group_name' => 'Content Management', 'description' => 'Update contents'],
            ['name' => 'Delete Content', 'slug' => 'delete-content', 'group_name' => 'Content Management', 'description' => 'Delete contents'],
            // Banners
            ['name' => 'Read Banner', 'slug' => 'read-banner', 'group_name' => 'Banner Management', 'description' => 'Read banners'],
            ['name' => 'Create Banner', 'slug' => 'create-banner', 'group_name' => 'Banner Management', 'description' => 'Create banners'],
            ['name' => 'Update Banner', 'slug' => 'update-banner', 'group_name' => 'Banner Management', 'description' => 'Update banners'],
            ['name' => 'Delete Banner', 'slug' => 'delete-banner', 'group_name' => 'Banner Management', 'description' => 'Delete banners'],
            // Settings
            ['name' => 'Read Setting', 'slug' => 'read-setting', 'group_name' => 'Setting Management', 'description' => 'Read settings'],
            ['name' => 'Create Setting', 'slug' => 'create-setting', 'group_name' => 'Setting Management', 'description' => 'Create settings'],
            ['name' => 'Update Setting', 'slug' => 'update-setting', 'group_name' => 'Setting Management', 'description' => 'Update settings'],
            ['name' => 'Delete Setting', 'slug' => 'delete-setting', 'group_name' => 'Setting Management', 'description' => 'Delete settings'],
            // Reports
            ['name' => 'Read Report', 'slug' => 'read-report', 'group_name' => 'Reporting', 'description' => 'Read reports'],
        ];

        foreach ($permissions as $permission) {
            DB::table('permissions')->updateOrInsert(
                ['slug' => $permission['slug']],
                $permission
            );
        }
    }
}
