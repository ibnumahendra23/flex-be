<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\WorkDay;
use Illuminate\Database\Seeder;

class WorkDaySeeder extends Seeder
{
    public function run(): void
    {
        $days = [
            'Maandag',
            'Dinsdag',
            'Woensdag',
            'Donderdag',
            'Vrijdag',
            'Zaterdag',
            'Zondag',
        ];

        foreach ($days as $day) {
            WorkDay::factory()->create([
                'name' => $day,
            ]);
        }
    }
}
