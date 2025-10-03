<?php

namespace App\Helpers;

use App\Enums\CompanyRoleEnum;
use Illuminate\Support\Str;

class CompanyRoleHelper
{
    public static function defaultRoles(): array
    {
        return [
            [
                'id' => (string) Str::uuid(),
                'name' => CompanyRoleEnum::Sales->value,
                'description' => 'Sales team with limited rights',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => (string) Str::uuid(),
                'name' => CompanyRoleEnum::Administrator->value,
                'description' => 'Administrator team with full rights',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => (string) Str::uuid(),
                'name' => CompanyRoleEnum::Owner->value,
                'description' => 'Owner team with full rights',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];
    }
}
