<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            [
                'name'         => 'James Mwangi',
                'role'         => 'CEO & Co-Founder',
                'bio'          => 'James brings over 10 years of technology leadership experience, previously leading engineering teams at major Kenyan tech firms.',
                'social_links' => ['linkedin' => 'https://linkedin.com/in/jamesmwangi', 'twitter' => 'https://twitter.com/jamesmwangi'],
                'order'        => 1,
            ],
            [
                'name'         => 'Amina Hassan',
                'role'         => 'Lead Developer',
                'bio'          => 'Amina specializes in full-stack development with expertise in Laravel, React, and cloud architecture.',
                'social_links' => ['linkedin' => 'https://linkedin.com/in/aminahassan', 'github' => 'https://github.com/aminahassan'],
                'order'        => 2,
            ],
            [
                'name'         => 'Brian Ochieng',
                'role'         => 'UI/UX Designer',
                'bio'          => 'Brian creates user-centered designs that blend aesthetics with functionality, with a keen eye for detail.',
                'social_links' => ['linkedin' => 'https://linkedin.com/in/brianochieng'],
                'order'        => 3,
            ],
            [
                'name'         => 'Grace Wanjiku',
                'role'         => 'Project Manager',
                'bio'          => 'Grace ensures every project is delivered on time and within budget, keeping clients informed at every step.',
                'social_links' => ['linkedin' => 'https://linkedin.com/in/gracewanjiku'],
                'order'        => 4,
            ],
        ];

        foreach ($members as $member) {
            TeamMember::firstOrCreate(['name' => $member['name']], $member);
        }
    }
}
