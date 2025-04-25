<?php

namespace Database\Seeders\Dashboard;

use App\Models\Dashboard\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = ['Company', 'Employee', 'Customer', 'Admin'];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }
    }
}
