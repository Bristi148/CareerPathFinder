<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\GeoRegion;
use App\Models\Opportunity;
use App\Models\Report;
use App\Models\SuccessStory;
use App\Models\Application;
use App\Models\Notification;
use App\Models\AnalyticsReport;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Seeker User
        $user = User::firstOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'John Seeker',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );

        // 2. Create Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Sarah Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // 3. Create GeoRegions
        $europe = GeoRegion::firstOrCreate(['name' => 'Europe']);
        $usa = GeoRegion::firstOrCreate(['name' => 'North America']);
        $asia = GeoRegion::firstOrCreate(['name' => 'Asia']);
        $global = GeoRegion::firstOrCreate(['name' => 'Global']);

        // 4. Create Opportunities
        $erasmus = Opportunity::firstOrCreate(
            ['title' => 'Erasmus Mundus Joint Masters'],
            [
                'geo_region_id' => $europe->id,
                'type' => 'Scholarship',
                'country' => 'Germany/France',
                'funding_amount' => 24000.00,
                'deadline' => now()->addMonths(6)->toDateString(),
                'min_gpa' => 3.50,
                'required_field' => 'Computer Science, Engineering',
            ]
        );

        $fulbright = Opportunity::firstOrCreate(
            ['title' => 'Fulbright Foreign Student Program'],
            [
                'geo_region_id' => $usa->id,
                'type' => 'Scholarship',
                'country' => 'United States',
                'funding_amount' => 50000.00,
                'deadline' => now()->addMonths(3)->toDateString(),
                'min_gpa' => 3.70,
                'required_field' => 'Any Field',
            ]
        );

        $gsoc = Opportunity::firstOrCreate(
            ['title' => 'Google Summer of Code'],
            [
                'geo_region_id' => $global->id,
                'type' => 'Internship',
                'country' => 'Remote',
                'funding_amount' => 3000.00,
                'deadline' => now()->addMonths(2)->toDateString(),
                'min_gpa' => 2.00,
                'required_field' => 'Software Engineering',
            ]
        );

        // 5. Create Intelligence Reports (Feature 16)
        Report::firstOrCreate(
            ['opportunity_id' => $erasmus->id],
            [
                'acceptance_rate' => 3.50,
                'avg_gpa' => 3.85,
                'common_essay_prompts' => "1. Describe your academic interests and why this programme fits your career goals.\n2. Discuss a challenging technical problem you solved.",
                'interview_experiences' => "Technical panel interview focused on data structures and research interests. Language assessment was relaxed but thorough.",
            ]
        );

        Report::firstOrCreate(
            ['opportunity_id' => $fulbright->id],
            [
                'acceptance_rate' => 1.80,
                'avg_gpa' => 3.92,
                'common_essay_prompts' => "1. Personal Statement: narrative of career, research and academic achievements.\n2. Study/Research Objectives: details of program choice and project.",
                'interview_experiences' => "Bi-national committee interview covering impact of your study on your home country, cultural leadership, and academic preparedness.",
            ]
        );

        Report::firstOrCreate(
            ['opportunity_id' => $gsoc->id],
            [
                'acceptance_rate' => 12.00,
                'avg_gpa' => 3.40,
                'common_essay_prompts' => "Project proposal including implementation schedule, milestone tracking, and experience with technologies.",
                'interview_experiences' => "No official interview. Selected directly based on project proposal quality, git contributions, and communication with mentors.",
            ]
        );

        // 6. Create Success Stories (Feature 17)
        SuccessStory::firstOrCreate(
            [
                'opportunity_id' => $erasmus->id,
                'user_id' => $user->id,
            ],
            [
                'content' => "I was accepted in 2025! Focus heavily on your statement of purpose and make sure to align your background directly with the university tracks. Keep GPAs high and get recommendations early."
            ]
        );

        SuccessStory::firstOrCreate(
            [
                'opportunity_id' => $fulbright->id,
                'user_id' => $user->id,
            ],
            [
                'content' => "Be authentic in your personal statement. The committee values community leadership just as much as academic excellence. Be clear about what you will bring back to your home country."
            ]
        );

        // 7. Seed Applications (to demonstrate unlock vs lock)
        // User has submitted an outcome for GSoC -> GSoC Intelligence Report is UNLOCKED
        Application::firstOrCreate(
            [
                'user_id' => $user->id,
                'opportunity_id' => $gsoc->id,
            ],
            [
                'status' => 'Awarded',
                'submitted_date' => now()->subMonths(1)->toDateString(),
            ]
        );

        // User has only 'Interested' status for Erasmus -> Erasmus Report is LOCKED (unless they share outcome)
        Application::firstOrCreate(
            [
                'user_id' => $user->id,
                'opportunity_id' => $erasmus->id,
            ],
            [
                'status' => 'Interested',
                'submitted_date' => null,
            ]
        );

        // 8. Create Notifications (Feature 18)
        Notification::firstOrCreate(
            [
                'user_id' => $user->id,
                'message' => 'New opportunity matching your profile: Erasmus Mundus Joint Masters has been updated!',
            ],
            [
                'channel' => 'in-app',
                'sent_at' => now()->subHours(2),
                'is_read' => false,
            ]
        );

        Notification::firstOrCreate(
            [
                'user_id' => $user->id,
                'message' => 'Deadline reminder: Google Summer of Code application is due in 2 weeks.',
            ],
            [
                'channel' => 'in-app',
                'sent_at' => now()->subDays(1),
                'is_read' => false,
            ]
        );

        Notification::firstOrCreate(
            [
                'user_id' => $user->id,
                'message' => 'Your success story for Fulbright has been published.',
            ],
            [
                'channel' => 'in-app',
                'sent_at' => now()->subDays(3),
                'is_read' => true,
            ]
        );

        // 9. Create Analytics Reports (Feature 20)
        AnalyticsReport::firstOrCreate(
            [
                'admin_id' => $admin->id,
                'metric_name' => 'total_users',
            ],
            [
                'value' => 142.00,
                'period_start' => now()->subMonth()->toDateString(),
                'period_end' => now()->toDateString(),
            ]
        );

        AnalyticsReport::firstOrCreate(
            [
                'admin_id' => $admin->id,
                'metric_name' => 'total_applications',
            ],
            [
                'value' => 389.00,
                'period_start' => now()->subMonth()->toDateString(),
                'period_end' => now()->toDateString(),
            ]
        );

        AnalyticsReport::firstOrCreate(
            [
                'admin_id' => $admin->id,
                'metric_name' => 'application_success_rate',
            ],
            [
                'value' => 18.50, // 18.5%
                'period_start' => now()->subMonth()->toDateString(),
                'period_end' => now()->toDateString(),
            ]
        );
    }
}
