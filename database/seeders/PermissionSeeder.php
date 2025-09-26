<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Enums\RoleEnum;
use App\Models\RolePermission;

class PermissionSeeder extends Seeder
{
    protected array $features = [
        'general' => ['view'],
        'lead' => ['create', 'update', 'delete', 'view'],
        'pipeline' => ['create', 'update', 'delete', 'view'],
        'agenda' => ['create', 'update', 'delete', 'view'],
        'quotation' => ['create', 'update', 'delete', 'view'],
        'agreement' => ['create', 'update', 'delete', 'view'],
        'invoice' => ['create', 'update', 'delete', 'view'],
        'cost' => ['create', 'update', 'delete', 'view'],
        'product' => ['create', 'update', 'delete', 'view'],
        'project' => ['create', 'update', 'delete', 'view'],
        'calculator' => ['create', 'update', 'delete', 'view'],
        'team' => ['create', 'update', 'delete', 'view'],
        'support' => ['create_ticket', 'view_ticket'],
        'company' => ['invite', 'update', 'view'],
    ];

    public function run(): void
    {
        foreach ($this->features as $feature => $actions) {
            foreach ($actions as $action) {
                $key = "{$feature}.{$action}";

                Permission::firstOrCreate(
                    ['name' => $key],
                    [
                        'id' => (string) Str::uuid(),
                        'description' => ucfirst($action) . ' ' . ucfirst($feature),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }

        $adminRole = Role::where('name', RoleEnum::Admin->value)->first();

        if ($adminRole) {
            $permissionIds = Permission::pluck('id');

            foreach ($permissionIds as $permissionId) {
                RolePermission::firstOrCreate(
                    [
                        'role_id' => $adminRole->id,
                        'permission_id' => $permissionId,
                    ],
                    [
                        'id' => (string) Str::uuid(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }
    }
}
