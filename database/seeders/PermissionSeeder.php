<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permission;
use App\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            // Customer permissions
            ['name' => 'view_customers', 'description' => 'View customers'],
            ['name' => 'create_customers', 'description' => 'Create customers'],
            ['name' => 'edit_customers', 'description' => 'Edit customers'],
            ['name' => 'delete_customers', 'description' => 'Delete customers'],

            // Deal permissions
            ['name' => 'view_deals', 'description' => 'View deals'],
            ['name' => 'create_deals', 'description' => 'Create deals'],
            ['name' => 'edit_deals', 'description' => 'Edit deals'],
            ['name' => 'delete_deals', 'description' => 'Delete deals'],

            // Task permissions
            ['name' => 'view_tasks', 'description' => 'View tasks'],
            ['name' => 'create_tasks', 'description' => 'Create tasks'],
            ['name' => 'edit_tasks', 'description' => 'Edit tasks'],
            ['name' => 'delete_tasks', 'description' => 'Delete tasks'],

            // Contact permissions
            ['name' => 'view_contacts', 'description' => 'View contacts'],
            ['name' => 'create_contacts', 'description' => 'Create contacts'],
            ['name' => 'edit_contacts', 'description' => 'Edit contacts'],
            ['name' => 'delete_contacts', 'description' => 'Delete contacts'],

            // Dashboard permissions
            ['name' => 'view_dashboard', 'description' => 'View dashboard'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission['name']],
                ['description' => $permission['description']]
            );
        }

        // Assign permissions to roles
        $adminRole = Role::where('name', 'admin')->first();
        $managerRole = Role::where('name', 'manager')->first();
        $userRole = Role::where('name', 'user')->first();
        $viewerRole = Role::where('name', 'viewer')->first();

        if ($adminRole) {
            $adminRole->permissions()->sync(Permission::pluck('id')->toArray());
        }

        if ($managerRole) {
            $managerPermissions = Permission::where('name', '!=', 'delete_customers')
                ->where('name', '!=', 'delete_deals')
                ->where('name', '!=', 'delete_tasks')
                ->where('name', '!=', 'delete_contacts')
                ->pluck('id')
                ->toArray();
            $managerRole->permissions()->sync($managerPermissions);
        }

        if ($userRole) {
            $userPermissions = Permission::whereIn('name', [
                'view_customers', 'create_customers', 'edit_customers',
                'view_deals', 'create_deals', 'edit_deals',
                'view_tasks', 'create_tasks', 'edit_tasks',
                'view_contacts', 'create_contacts', 'edit_contacts',
                'view_dashboard'
            ])->pluck('id')->toArray();
            $userRole->permissions()->sync($userPermissions);
        }

        if ($viewerRole) {
            $viewerPermissions = Permission::whereIn('name', [
                'view_customers', 'view_deals', 'view_tasks', 'view_contacts', 'view_dashboard'
            ])->pluck('id')->toArray();
            $viewerRole->permissions()->sync($viewerPermissions);
        }
    }
}
