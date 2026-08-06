<?php

namespace Database\Seeders;

use App\Models\Opportunity;
use Illuminate\Database\Seeder;

class OpportunitySeeder extends Seeder
{
    public function run(): void
    {
        $opportunities = [
            [
                'title' => 'Women in Tech Scholarship',
                'type' => 'Scholarship',
                'organization' => 'Global Tech Foundation',
                'description' => 'A fully funded scholarship for women entering undergraduate computing programs.',
                'location' => 'Remote',
                'deadline' => '2026-10-30',
                'link' => 'https://example.com/scholarship',
            ],
            [
                'title' => 'Summer Data Science Internship',
                'type' => 'Internship',
                'organization' => 'Northwind Labs',
                'description' => 'A paid internship for students interested in machine learning and analytics.',
                'location' => 'New York, USA',
                'deadline' => '2026-09-15',
                'link' => 'https://example.com/internship',
            ],
            [
                'title' => 'Product Designer Role',
                'type' => 'Job',
                'organization' => 'Brightpath Studio',
                'description' => 'Join a collaborative team shaping digital experiences for international clients.',
                'location' => 'Hybrid',
                'deadline' => '2026-08-20',
                'link' => 'https://example.com/job',
            ],
            [
                'title' => 'Climate Innovation Fellowship',
                'type' => 'Fellowship',
                'organization' => 'Green Futures Initiative',
                'description' => 'Support early-career leaders building climate-focused community solutions.',
                'location' => 'London, UK',
                'deadline' => '2026-11-05',
                'link' => 'https://example.com/fellowship',
            ],
            [
                'title' => 'Community Health Research Grant',
                'type' => 'Grant',
                'organization' => 'Health Equity Alliance',
                'description' => 'Funding opportunity for researchers developing community-led health interventions.',
                'location' => 'Remote',
                'deadline' => '2026-12-10',
                'link' => 'https://example.com/grant',
            ],
            [
                'title' => 'AI Prompt Design Competition',
                'type' => 'Competition',
                'organization' => 'Open Innovation Hub',
                'description' => 'Build a strong prompt-based AI solution and compete for cash prizes.',
                'location' => 'Online',
                'deadline' => '2026-08-31',
                'link' => 'https://example.com/competition',
            ],
            [
                'title' => 'Leadership and Career Growth Bootcamp',
                'type' => 'Training Program',
                'organization' => 'Career Leap Academy',
                'description' => 'A practical training program covering communication, strategy, and career planning.',
                'location' => 'Online',
                'deadline' => '2026-09-01',
                'link' => 'https://example.com/training',
            ],
        ];

        foreach ($opportunities as $opportunity) {
            Opportunity::updateOrCreate(
                ['title' => $opportunity['title']],
                $opportunity
            );
        }
    }
}
