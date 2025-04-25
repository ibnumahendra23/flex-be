<?php

namespace Database\Seeders;

use App\Enums\RoleEnum;
use App\Models\Dashboard\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        if (!App::environment('production')) {
            User::factory()->verified()->create([
                'name'  => 'Ibnu Mahendra',
                'email' => 'ibnumahendra23@gmail.com',
                'language' => 'en',
                'global_role_id' => Role::where('name', RoleEnum::Admin->value)->first()->id,
            ]);
        }

        User::factory()->verified()->create([
            'name'  => 'Frenzo',
            'email' => 'frenzo@gmail.com',
            'language' => 'nl',
            'global_role_id' => Role::where('name', RoleEnum::Company->value)->first()->id,
        ]);
    }
}
