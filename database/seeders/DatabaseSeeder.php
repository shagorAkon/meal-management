<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Define permissions
        $permissions = [
            'manage_messes' => 'Manage Messes (SaaS Admin)',
            'manage_members' => 'Manage Mess Members',
            'manage_meals' => 'Manage Daily Meals',
            'manage_expenses' => 'Manage Bazaar & Expenses',
            'view_reports' => 'View Meal Rate & Reports',
            'manage_notices' => 'Manage Mess Notices',
            'manage_complaints' => 'Resolve Mess Complaints',
            'manage_inventory' => 'Manage Pantry Inventory',
        ];

        $permissionModels = [];
        foreach ($permissions as $slug => $name) {
            $permissionModels[$slug] = Permission::firstOrCreate(
                ['slug' => $slug],
                ['name' => $name]
            );
        }

        // 2. Define roles
        $roles = [
            'super_admin' => [
                'name' => 'Super Admin',
                'permissions' => ['manage_messes', 'manage_members', 'manage_meals', 'manage_expenses', 'view_reports', 'manage_notices', 'manage_complaints', 'manage_inventory'],
            ],
            'admin' => [
                'name' => 'System Admin',
                'permissions' => ['manage_messes'],
            ],
            'manager' => [
                'name' => 'Mess Manager',
                'permissions' => ['manage_members', 'manage_meals', 'manage_expenses', 'view_reports', 'manage_notices', 'manage_complaints', 'manage_inventory'],
            ],
            'assistant_manager' => [
                'name' => 'Assistant Manager',
                'permissions' => ['manage_meals', 'manage_expenses', 'view_reports', 'manage_notices', 'manage_complaints', 'manage_inventory'],
            ],
            'member' => [
                'name' => 'General Member',
                'permissions' => ['view_reports'],
            ],
        ];

        foreach ($roles as $slug => $data) {
            $role = Role::firstOrCreate(
                ['slug' => $slug],
                ['name' => $data['name']]
            );

            // Sync permissions
            $syncIds = array_map(function ($pSlug) use ($permissionModels) {
                return $permissionModels[$pSlug]->id;
            }, $data['permissions']);

            $role->permissions()->sync($syncIds);
        }
    }
}
