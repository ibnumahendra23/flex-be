<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lead;

class LeadSeeder extends Seeder
{
    public function run(): void
    {
        // Lead::factory()
        //     ->count(60)
        //     ->sequence(fn($sequence) => [
        //         'created_at' => now()->subDays($sequence->index),
        //         'updated_at' => now()->subDays($sequence->index),
        //     ])
        //     ->create();
    }
}
