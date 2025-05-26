<?php

namespace Database\Seeders;

use App\Enums\RoleEnum;
use App\Models\Role;
use Illuminate\Database\Seeder;


class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles =  [
            RoleEnum::Admin->value,
            RoleEnum::Company->value,
            RoleEnum::Employee->value,
            RoleEnum::Customer->value,
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }
    }
}
