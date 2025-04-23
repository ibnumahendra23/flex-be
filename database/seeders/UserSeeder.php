<?php

namespace Database\Seeders;

use App\Enums\RoleEnum;
use App\Models\Role;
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
        // Hanya jalankan ini di local/dev
        if (!App::environment('production')) {
            User::factory()->verified()->create([
                'name'  => 'Ibnu Mahendra',
                'email' => 'ibnumahendra23@gmail.com',
                'language' => 'en',
                'role_id' => Role::where('name', RoleEnum::Admin->value)->first()->id,
            ]);
        }

        User::factory()->verified()->create([
            'name'  => 'Frenzo',
            'email' => 'frenzo@example.com',
            'language' => 'nl',
            'role_id' => Role::where('name', RoleEnum::Company->value)->first()->id,
        ]);
    }
}
