<?php

namespace Database\Seeders;

use App\Models\CommunityGroup;
use App\Models\CommunityRule;
use Illuminate\Database\Seeder;

class CommunityGroupSeeder extends Seeder
{
    public function run(): void
    {
        $comunityGroup = [
            [
                'name' => 'General Discussion',
                'description' => 'A place for general topics and conversations.',
            ],
            [
                'name' => 'Work and personnel',
                'description' => 'Discuss work-related topics, share job opportunities, and network with professionals.',
            ],
            [
                'name' => 'Project showcases',
                'description' => 'Showcase your projects, get feedback, and inspire others with your work.',
            ],
            [
                'name' => 'Technical advice',
                'description' => 'Share and seek technical advice on various topics and challenges.',
            ],
            [
                'name' => 'Legal advice',
                'description' => 'Discuss legal matters, share resources, and seek advice from community members.',
            ],
            [
                'name' => 'Support questions',
                'description' => 'Get help and support for various issues and challenges you may face.',
            ],
        ];

        foreach ($comunityGroup as $group) {
            CommunityGroup::create($group);
        }

        $comunityRule = [
            [
                'title' => 'Respectvolle communicatie',
                'description' => 'Behandel alle leden met respect. Scheldwoorden, intimidatie, discriminatie of pesten wordt niet getolereerd.',
                'status' => true,
            ],
            [
                'title' => 'Geen spam of advertenties',
                'description' => 'Het plaatsen van spam, ongewenste advertenties of irrelevante links is niet toegestaan.',
                'status' => true,
            ],
            [
                'title' => 'Relevante inhoud',
                'description' => 'Houd berichten en discussies relevant voor de dakdekkersgemeenschap en het platform.',
                'status' => true,
            ],
            [
                'title' => 'Geen inbreuk op auteursrecht',
                'description' => 'Plaats alleen inhoud waarvoor je de rechten hebt of die je mag delen.',
                'status' => true,
            ],
        ];

        foreach ($comunityRule as $rule) {
            CommunityRule::create($rule);
        }
    }
}
