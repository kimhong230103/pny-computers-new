<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // First, get the super-admin role and assign ALL permissions to it
        $superAdminRole = DB::table('roles')->where('slug', 'super-admin')->first();
        if ($superAdminRole) {
            // Get all permissions
            $allPermissions = DB::table('permissions')->pluck('id')->toArray();
            
            // Delete existing super-admin permissions first
            DB::table('role_permissions')->where('role_id', $superAdminRole->id)->delete();
            
            // Assign all permissions to super-admin
            foreach ($allPermissions as $permissionId) {
                DB::table('role_permissions')->updateOrInsert(
                    [
                        'role_id' => $superAdminRole->id,
                        'permission_id' => $permissionId,
                    ],
                    [
                        'role_id' => $superAdminRole->id,
                        'permission_id' => $permissionId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }

        // Other roles with specific permissions
        $rolePermissions = [
            ['role_name' => 'admin', 'permissions' => [
                // User Management
                'Read User', 'Create User', 'Update User', 'Delete User', 
                // Role Management
                'Read Role', 'Create Role', 'Update Role', 'Delete Role', 
                // Permission Management
                'Read Permission', 'Create Permission', 'Update Permission', 'Delete Permission', 
                // Role Permission Management
                'Read Role Permission', 'Create Role Permission', 'Update Role Permission', 'Delete Role Permission', 
                // Team Management
                'Read Teams', 'Create Teams', 'Update Teams', 'Delete Teams', 
                // Category Management
                'Read Category', 'Create Category', 'Update Category', 'Delete Category',
                // Brand Management
                'Read Brand', 'Create Brand', 'Update Brand', 'Delete Brand',
                // Category Brand Management
                'Read Category Brand', 'Create Category Brand', 'Update Category Brand', 'Delete Category Brand',
                // Product Management
                'Read Product', 'Create Product', 'Update Product', 'Delete Product',
                // Content Management
                'Read Content', 'Create Content', 'Update Content', 'Delete Content',
                // Banner Management
                'Read Banner', 'Create Banner', 'Update Banner', 'Delete Banner',
                // Setting Management
                'Read Setting', 'Create Setting', 'Update Setting', 'Delete Setting',
                // Dashboard & Reports
                'Read Dashboard', 'Read Report'
            ]],
        ];

        foreach ($rolePermissions as $rp) {
            $role = DB::table('roles')->where('slug', $rp['role_name'])->first();
            if ($role) {
                foreach ($rp['permissions'] as $permName) {
                    $permission = DB::table('permissions')->where('name', $permName)->first();
                    if ($permission) {
                        DB::table('role_permissions')->updateOrInsert(
                            [
                                'role_id' => $role->id,
                                'permission_id' => $permission->id,
                            ],
                            [
                                'role_id' => $role->id,
                                'permission_id' => $permission->id,
                            ]
                        );
                    }
                }
            }
        }
    }
}
