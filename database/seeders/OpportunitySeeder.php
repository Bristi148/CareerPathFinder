<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Profile;
use App\Models\Education;
use App\Models\Skill;
use App\Models\WorkExperience;
use App\Models\RoadmapStep_Bristi;
use App\Models\Cv;
use App\Models\GeoRegion;
use App\Models\Opportunity;
use App\Models\Collection;
use App\Models\Application;
use App\Models\Document;
use App\Models\Task;
use App\Models\Report;
use App\Models\SuccessStory;
use Carbon\Carbon;

class OpportunitySeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed User
        $user = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Nusrat Jahan',
                'password' => bcrypt('password'),
                'role' => 'user',
            ]
        );

        // 2. Seed Profile
        $profile = Profile::firstOrCreate(
            ['user_id' => $user->id],
            [
                'career_goal' => 'Become a leading AI Research Scientist and apply for prestigious global MS/PhD programs.',
                'language_proficiency' => 'English (Fluent - IELTS 8.5), German (Basic A2)',
                'completion_percent' => 85,
            ]
        );

        // 3. Seed Educations
        Education::firstOrCreate(
            ['profile_id' => $profile->id, 'institution' => 'University of Washington'],
            [
                'degree' => 'B.S. in Computer Science',
                'gpa' => 3.92,
                'start_date' => '2022-09-01',
                'end_date' => '2026-06-15',
            ]
        );

        // 4. Seed Skills
        Skill::firstOrCreate(['profile_id' => $profile->id, 'name' => 'Python / PyTorch'], ['level' => 'Advanced']);
        Skill::firstOrCreate(['profile_id' => $profile->id, 'name' => 'Laravel & Full-stack'], ['level' => 'Advanced']);
        Skill::firstOrCreate(['profile_id' => $profile->id, 'name' => 'Research Writing & LaTeX'], ['level' => 'Advanced']);
        Skill::firstOrCreate(['profile_id' => $profile->id, 'name' => 'Data Structures & Algorithms'], ['level' => 'Intermediate']);

        // 5. Seed Work Experience
        WorkExperience::firstOrCreate(
            ['profile_id' => $profile->id, 'company' => 'AI Robotics Lab'],
            [
                'role' => 'Undergraduate Research Assistant',
                'start_date' => '2024-01-15',
                'end_date' => '2025-05-30',
            ]
        );

        // 6. Seed Geo Regions
        $regions = [
            'North America' => GeoRegion::firstOrCreate(['name' => 'North America']),
            'Europe' => GeoRegion::firstOrCreate(['name' => 'Europe']),
            'Asia' => GeoRegion::firstOrCreate(['name' => 'Asia']),
            'Global' => GeoRegion::firstOrCreate(['name' => 'Global']),
        ];

        // 7. Seed Opportunities
        $oppsData = [
            [
                'title' => 'Fulbright Foreign Student Scholarship 2026',
                'type' => 'Scholarship',
                'geo_region_id' => $regions['North America']->id,
                'country' => 'United States',
                'funding_amount' => 65000.00,
                'deadline' => Carbon::now()->addDays(45)->toDateString(),
                'min_gpa' => 3.50,
                'required_field' => 'All Graduate Fields',
            ],
            [
                'title' => 'Stanford Knight-Hennessy Scholars Program',
                'type' => 'Dream University',
                'geo_region_id' => $regions['North America']->id,
                'country' => 'United States',
                'funding_amount' => 85000.00,
                'deadline' => Carbon::now()->addDays(60)->toDateString(),
                'min_gpa' => 3.70,
                'required_field' => 'Computer Science / Engineering',
            ],
            [
                'title' => 'Google Summer Software Engineering Internship 2026',
                'type' => 'Summer Internship',
                'geo_region_id' => $regions['North America']->id,
                'country' => 'United States',
                'funding_amount' => 25000.00,
                'deadline' => Carbon::now()->addDays(20)->toDateString(),
                'min_gpa' => 3.30,
                'required_field' => 'Software Engineering / Computer Science',
            ],
            [
                'title' => 'DAAD Master Studies Scholarship in Germany',
                'type' => 'Scholarship',
                'geo_region_id' => $regions['Europe']->id,
                'country' => 'Germany',
                'funding_amount' => 30000.00,
                'deadline' => Carbon::now()->addDays(35)->toDateString(),
                'min_gpa' => 3.40,
                'required_field' => 'STEM / Informatics',
            ],
            [
                'title' => 'MIT EECS Graduate Fellowship',
                'type' => 'Dream University',
                'geo_region_id' => $regions['North America']->id,
                'country' => 'United States',
                'funding_amount' => 75000.00,
                'deadline' => Carbon::now()->addDays(75)->toDateString(),
                'min_gpa' => 3.80,
                'required_field' => 'EECS / AI',
            ],
            [
                'title' => 'Rhodes Scholarship at Oxford University',
                'type' => 'Scholarship',
                'geo_region_id' => $regions['Europe']->id,
                'country' => 'United Kingdom',
                'funding_amount' => 70000.00,
                'deadline' => Carbon::now()->addDays(90)->toDateString(),
                'min_gpa' => 3.75,
                'required_field' => 'Any Discipline',
            ],
            [
                'title' => 'Microsoft Research Undergraduate Internship',
                'type' => 'Summer Internship',
                'geo_region_id' => $regions['North America']->id,
                'country' => 'United States',
                'funding_amount' => 24000.00,
                'deadline' => Carbon::now()->addDays(15)->toDateString(),
                'min_gpa' => 3.50,
                'required_field' => 'AI / Systems / Robotics',
            ],
            [
                'title' => 'Tokyo Tech MEXT University Recommendation Scholarship',
                'type' => 'Scholarship',
                'geo_region_id' => $regions['Asia']->id,
                'country' => 'Japan',
                'funding_amount' => 40000.00,
                'deadline' => Carbon::now()->addDays(50)->toDateString(),
                'min_gpa' => 3.40,
                'required_field' => 'Information Science / Engineering',
            ],
        ];

        $createdOpps = [];
        foreach ($oppsData as $oData) {
            $opp = Opportunity::updateOrCreate(['title' => $oData['title']], $oData);
            $createdOpps[$oData['title']] = $opp;

            Report::updateOrCreate(
                ['opportunity_id' => $opp->id],
                ['acceptance_rate' => rand(8, 25) + 0.5, 'avg_gpa' => 3.75]
            );
        }

        // 8. Seed Named Personal Folders / Collections (Feature 11)
        $folders = [
            'Scholarships' => Collection::firstOrCreate(['user_id' => $user->id, 'name' => 'Scholarships']),
            'Dream Universities' => Collection::firstOrCreate(['user_id' => $user->id, 'name' => 'Dream Universities']),
            'Summer Internships' => Collection::firstOrCreate(['user_id' => $user->id, 'name' => 'Summer Internships']),
            'High Priority 2026' => Collection::firstOrCreate(['user_id' => $user->id, 'name' => 'High Priority 2026']),
        ];

        // Attach opportunities to folders (collection_opportunity pivot table)
        $folders['Scholarships']->opportunities()->syncWithoutDetaching([
            $createdOpps['Fulbright Foreign Student Scholarship 2026']->id,
            $createdOpps['DAAD Master Studies Scholarship in Germany']->id,
            $createdOpps['Tokyo Tech MEXT University Recommendation Scholarship']->id,
        ]);

        $folders['Dream Universities']->opportunities()->syncWithoutDetaching([
            $createdOpps['Stanford Knight-Hennessy Scholars Program']->id,
            $createdOpps['MIT EECS Graduate Fellowship']->id,
            $createdOpps['Rhodes Scholarship at Oxford University']->id,
        ]);

        $folders['Summer Internships']->opportunities()->syncWithoutDetaching([
            $createdOpps['Google Summer Software Engineering Internship 2026']->id,
            $createdOpps['Microsoft Research Undergraduate Internship']->id,
        ]);

        $folders['High Priority 2026']->opportunities()->syncWithoutDetaching([
            $createdOpps['Stanford Knight-Hennessy Scholars Program']->id,
            $createdOpps['Fulbright Foreign Student Scholarship 2026']->id,
        ]);

        // 9. Seed Applications across Kanban Stages (Feature 12)
        $appsData = [
            [
                'opp' => 'Stanford Knight-Hennessy Scholars Program',
                'status' => 'Under Review',
                'submitted_date' => Carbon::now()->subDays(12)->toDateString(),
            ],
            [
                'opp' => 'Google Summer Software Engineering Internship 2026',
                'status' => 'Interview',
                'submitted_date' => Carbon::now()->subDays(20)->toDateString(),
            ],
            [
                'opp' => 'Fulbright Foreign Student Scholarship 2026',
                'status' => 'Applied',
                'submitted_date' => Carbon::now()->subDays(3)->toDateString(),
            ],
            [
                'opp' => 'Tokyo Tech MEXT University Recommendation Scholarship',
                'status' => 'Awarded',
                'submitted_date' => Carbon::now()->subDays(60)->toDateString(),
            ],
            [
                'opp' => 'Rhodes Scholarship at Oxford University',
                'status' => 'Interested',
                'submitted_date' => null,
            ],
            [
                'opp' => 'Microsoft Research Undergraduate Internship',
                'status' => 'Rejected',
                'submitted_date' => Carbon::now()->subDays(45)->toDateString(),
            ],
        ];

        foreach ($appsData as $aData) {
            $opp = $createdOpps[$aData['opp']] ?? null;
            if (!$opp) continue;

            $app = Application::updateOrCreate(
                ['user_id' => $user->id, 'opportunity_id' => $opp->id],
                [
                    'status' => $aData['status'],
                    'submitted_date' => $aData['submitted_date'],
                ]
            );

            // 10. Seed Documents with Version History (Feature 13)
            Document::updateOrCreate(
                ['application_id' => $app->id, 'name' => 'Resume / CV - Technical Focus'],
                ['file_path' => 'documents/resume_v2.pdf', 'version_number' => 2]
            );

            Document::updateOrCreate(
                ['application_id' => $app->id, 'name' => 'Statement of Purpose (SOP) - Final Draft'],
                ['file_path' => 'documents/sop_v3.pdf', 'version_number' => 3]
            );

            Document::updateOrCreate(
                ['application_id' => $app->id, 'name' => 'Prof. Henderson Recommendation Letter (LOR)'],
                ['file_path' => 'documents/lor_henderson.pdf', 'version_number' => 1]
            );

            Document::updateOrCreate(
                ['application_id' => $app->id, 'name' => 'Official Academic Transcript (GPA 3.92)'],
                ['file_path' => 'documents/transcript_official.pdf', 'version_number' => 1]
            );

            // 11. Seed Deadline Buffer Tasks (Feature 15)
            Task::autoScheduleForApplication($app);
        }

        // Mark some tasks completed for realistic progress assistant
        Task::where('buffer_days', 28)->update(['completed' => true]);
        Task::where('buffer_days', 21)->limit(3)->update(['completed' => true]);
    }
}
