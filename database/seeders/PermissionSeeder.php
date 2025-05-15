<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Enums\RoleEnum;

class PermissionSeeder extends Seeder
{
    protected array $features = [
        'general' => ['view'],
        'lead' => ['create', 'update', 'delete', 'view'],
        'invoice' => ['create', 'update', 'delete', 'view'],
        'company' => ['invite', 'update', 'view'],
        'project' => ['create', 'update', 'delete', 'view'],
        'team' => ['create', 'update', 'delete', 'view'],
        'community' => ['view'],
        'support' => ['create_ticket', 'view_ticket'],
    ];

    public function run(): void
    {
        $permissions = [];

        foreach ($this->features as $feature => $actions) {
            foreach ($actions as $action) {
                $key = "{$feature}.{$action}";
                $permissions[] = [
                    'id' => (string) Str::uuid(),
                    'name' => $key,
                    'description' => ucfirst($action) . ' ' . ucfirst($feature),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        Permission::insert($permissions);

        // Assign all permissions to Admin role
        $adminRole = Role::where('name', RoleEnum::Admin->value)->first();
        $allPermissionIds = Permission::pluck('id')->toArray();

        $adminRole->permissions()->syncWithoutDetaching($allPermissionIds);
    }
}
