<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Enums\RoleEnum;
use App\Models\CompanyRolePermission;
use App\Models\CompanyUserRole;
use App\Models\RolePermission;

class PermissionSeeder extends Seeder
{
    protected array $permissionOwner = [
        'Leads' => [],
        'Pipeline' => [],
        'Planning' => ['Agenda', 'Day Planning'],
        'Sale' => ['Quotation', 'WorkAgreement', 'Invoice', 'Expand', 'Products'],
        'Project' => ['Project Overview', 'Project Calculator'],
        'Help' => ['Faq', 'Support', 'Request Idea'],
        'settings' => [
            'Company',
            'Team',
            'User Overview',
            'User Invitation Overview',
            'Role',
            'Agenda',
            'Account',
            'Standard Attachment',
            'Email Template',
            'Signature',
            'Subscription',
            'Employee Agreement',
            'Reputation Management',
            'Webhooks',
        ],
    ];

    protected array $adminModules = [
        'leads',
        'pipeline',
        'planning.agenda',
        'planning.day_planning',
        'sale.quotation',
        'sale.workagreement',
        'sale.invoice',
        'sale.expand',
        'sale.products',
        'project.project_overview',
        'project.project_calculator',
        'help.faq',
        'help.support',
        'help.request_idea',
        'settings.company',
        'settings.team',
        'settings.user_overview',
        'settings.user_invitation_overview',
        'settings.role',
        'settings.agenda',
        'settings.account',
        'settings.standard_attachment',
        'settings.email_template',
        'settings.signature',
        'settings.employee_agreement',
        'settings.reputation_management',
    ];

    protected array $salesModules = [
        'leads',
        'pipeline',
        'planning.agenda',
        'planning.day_planning',
        'sale.quotation',
        'sale.workagreement',
        'sale.invoice',
        'sale.expand',
        'sale.products',
        'project.project_overview',
        'project.project_calculator',
        'help.faq',
        'help.support',
        'help.request_idea',
        'settings.account',
    ];

    protected array $actions = ['create', 'read', 'update', 'delete'];

    public function run(): void
    {
        foreach ($this->permissionOwner as $parent => $children) {
            $parentKey = strtolower(str_replace(' ', '_', $parent));

            if (empty($children)) {
                // parent tanpa child -> punya action
                $this->createPermissions($parentKey, ucfirst($parent));
            } else {
                // parent dengan child -> hanya child yang punya action
                foreach ($children as $child) {
                    $childKey = strtolower(str_replace(' ', '_', $child));
                    $fullKey  = $parentKey . '.' . $childKey;

                    $this->createPermissions($fullKey, ucfirst($child));
                }
            }
        }

        $roles = CompanyUserRole::get();

        foreach ($roles as $role) {
            // owner dapat semua permission
            if ($role->name === 'owner') {
                $allPermissions = Permission::all();

                foreach ($allPermissions as $permission) {
                    CompanyRolePermission::create([
                        'id' => (string) Str::uuid(),
                        'company_user_role_id' => $role->id,
                        'permission_id' => $permission->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            // administrator dapat semua permission kecuali
            if ($role->name === 'administrator') {
                foreach ($this->adminModules as $module) {
                    // Ambil semua permission yang match module + action
                    $permissions = Permission::where('name', 'like', "{$module}.%")->get();

                    foreach ($permissions as $permission) {
                        // Cek apakah sudah ada agar tidak duplicate
                        $exists = CompanyRolePermission::where('company_user_role_id', $role->id)
                            ->where('permission_id', $permission->id)
                            ->exists();

                        if (! $exists) {
                            CompanyRolePermission::create([
                                'id' => (string) Str::uuid(),
                                'company_user_role_id' => $role->id,
                                'permission_id' => $permission->id,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }
                    }
                }
            }

            // sales dapat permission terbatas
            if ($role->name === 'sales') {
                foreach ($this->salesModules as $module) {
                    // Ambil semua permission dari module, tapi exclude delete
                    $permissions = Permission::where('name', 'like', "{$module}.%")
                        ->where('name', 'not like', "%.delete")
                        ->get();

                    foreach ($permissions as $permission) {
                        $exists = CompanyRolePermission::where('company_user_role_id', $role->id)
                            ->where('permission_id', $permission->id)
                            ->exists();

                        if (! $exists) {
                            CompanyRolePermission::create([
                                'id' => (string) Str::uuid(),
                                'company_user_role_id' => $role->id,
                                'permission_id' => $permission->id,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }
                    }
                }
            }
        };
    }

    private function createPermissions(string $key, string $label): void
    {
        foreach ($this->actions as $action) {
            $permissionName = "{$key}.{$action}";

            // firstOrCreate biar idempotent (tidak duplicate)
            Permission::firstOrCreate(
                ['name' => $permissionName, 'description' => "{$label} " . ucfirst($action)],
                ['id' => (string) Str::uuid(), 'created_at' => now(), 'updated_at' => now()],
            );
        }
    }
}
