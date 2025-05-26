<?php

namespace Database\Seeders;

use App\Enums\RoleEnum;
use App\Models\Company;
use App\Models\CompanyTeam;
use App\Models\CompanyTeamUser;
use App\Models\CompanyUser;
use App\Models\CompanyAddress;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    // public function run(): void
    // {
    //     $users = User::factory()->count(10)->create();
    //     $companies = Company::factory()->count(5)->create();

    //     foreach ($companies as $company) {
    //         CompanyAddress::factory()->create([
    //             'company_id' => $company->id,
    //         ]);
    //     }

    //     foreach ($users as $index => $user) {
    //         $assignedCompanies = $companies->random(rand(1, 2));

    //         foreach ($assignedCompanies as $key => $company) {
    //             $companyUser = CompanyUser::factory()->create([
    //                 'company_id' => $company->id,
    //                 'user_id' => $user->id,
    //                 'is_owner' => $key === 0,
    //                 'is_main' => $key === 0,
    //                 'joined_at' => now(),
    //             ]);

    //             // Assign a role to the user in the company
    //             $role = Role::where('name', $key === 0 ? RoleEnum::Company->value : RoleEnum::Employee->value)->first();
    //             $user->role()->associate($role);
    //             $user->save();

    //             $teams = CompanyTeam::where('company_id', $company->id)->get();
    //             if ($teams->count() === 0) {
    //                 $teams = CompanyTeam::factory()->count(2)->create([
    //                     'company_id' => $company->id,
    //                 ]);
    //             }

    //             CompanyTeamUser::factory()->create([
    //                 'company_team_id' => $teams->random()->id,
    //                 'company_user_id' => $companyUser->id,
    //             ]);
    //         }
    //     }
    // }
}
