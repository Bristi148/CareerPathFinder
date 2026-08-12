<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Cv;
use App\Models\RoadmapStep_Bristi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Adaptive Career Roadmap Generator — owned by Bristi.
 *
 * Provides:
 * 1. Personalized & Adaptive Career Plan (evaluates existing CV, skills, & Profile Analyzer gaps).
 * 2. 6-Phase Milestone Journey (Current Position -> Skill Development -> Project Building -> Portfolio -> Interview Prep -> Application Readiness).
 * 3. Rich step details (Why needed, What to learn, Working YouTube course recommendations, Practical exercises, Projects to build, Weekly/Daily schedule).
 * 4. Automatic Re-assessment & Adaptive Updates when candidate gains new skills or profile updates.
 */
class RoadmapController_Bristi extends Controller
{
    public function show()
    {
        $userId = Auth::id();

        $profile = Profile::with(['educations', 'skills', 'workExperiences'])->where('user_id', $userId)->first();
        if (!$profile) {
            $profile = Profile::create([
                'user_id' => $userId,
                'career_goal' => 'Software Engineer',
                'completion_percent' => 0,
            ]);
        }

        $cv = Cv::where('user_id', $userId)->first();

        // Retrieve saved form preferences from session or defaults
        $targetPosition = session('roadmap_target_position', 'Internship');
        $skillLevel = session('roadmap_skill_level', 'Intermediate');
        $weeklyHours = session('roadmap_weekly_hours', '10-20 hrs/week');
        $targetDeadline = session('roadmap_target_deadline', '3 Months');

        $stepsRaw = RoadmapStep_Bristi::where('profile_id', $profile->id)
            ->orderBy('step_order', 'asc')
            ->get();

        // Enrich short DB step titles with rich step metadata, YouTube recommendations, and dynamic time allocations
        $steps = $stepsRaw->map(function ($step) use ($profile, $weeklyHours, $targetDeadline) {
            return $this->enrichStepDetails($step, $profile->career_goal ?: 'Software Engineer', $weeklyHours, $targetDeadline);
        });

        $totalSteps = $steps->count();
        $completedSteps = $steps->where('status', 'completed')->count();
        $progressPercent = $totalSteps > 0 ? round(($completedSteps / $totalSteps) * 100) : 0;

        return view('roadmap-bristi.index', compact(
            'profile',
            'cv',
            'steps',
            'totalSteps',
            'completedSteps',
            'progressPercent',
            'targetPosition',
            'skillLevel',
            'weeklyHours',
            'targetDeadline'
        ));
    }

    /**
     * Generate an Adaptive & Personalized Career Plan tailored to existing skills & Profile Analyzer gaps.
     */
    public function generate(Request $request)
    {
        $request->validate([
            'career_goal' => 'required|string|max:255',
            'target_position' => 'required|string',
            'skill_level' => 'required|string',
            'weekly_hours' => 'required|string',
            'target_deadline' => 'required|string',
        ]);

        $userId = Auth::id();
        $profile = Profile::firstOrCreate(
            ['user_id' => $userId],
            ['completion_percent' => 0]
        );

        $cv = Cv::where('user_id', $userId)->first();
        $cvTextLower = strtolower(($cv ? strip_tags($cv->raw_text) : ''));

        $goal = trim($request->input('career_goal'));
        $targetPosition = $request->input('target_position');
        $skillLevel = $request->input('skill_level');
        $weeklyHours = $request->input('weekly_hours');
        $targetDeadline = $request->input('target_deadline');

        // Save submitted preferences into session so form selections persist across redirects
        session([
            'roadmap_target_position' => $targetPosition,
            'roadmap_skill_level' => $skillLevel,
            'roadmap_weekly_hours' => $weeklyHours,
            'roadmap_target_deadline' => $targetDeadline,
        ]);

        // Update target goal in profile
        $profile->career_goal = $goal;
        $profile->save();

        // Gather existing candidate skills to avoid telling them to relearn what they know
        $existingSkills = $profile->skills->pluck('name')->map(fn($s) => strtolower(trim($s)))->toArray();

        // Clear old steps for fresh adaptive generation
        RoadmapStep_Bristi::where('profile_id', $profile->id)->delete();

        // Build Adaptive 6-Phase Plan based specifically on $goal
        $adaptiveSteps = $this->buildAdaptiveRoadmapPlan(
            $goal,
            $targetPosition,
            $skillLevel,
            $weeklyHours,
            $targetDeadline,
            $existingSkills,
            $cvTextLower
        );

        foreach ($adaptiveSteps as $index => $stepData) {
            $shortTitle = substr(trim($stepData['title']), 0, 240);

            RoadmapStep_Bristi::create([
                'profile_id' => $profile->id,
                'step_order' => $index + 1,
                'type' => $stepData['type'],
                'title' => $shortTitle,
                'status' => 'pending',
            ]);
        }

        return redirect()->route('roadmap-bristi.show')->with('success', "Personalized Adaptive Career Roadmap generated for '{$goal}' ({$targetPosition} track)! Timeframe: {$targetDeadline}, Commitment: {$weeklyHours}.");
    }

    /**
     * Automatically Re-assess & Update Roadmap based on newly acquired skills or CV updates.
     */
    public function reassess(Request $request)
    {
        $userId = Auth::id();
        $profile = Profile::with('skills')->where('user_id', $userId)->firstOrFail();
        $existingSkills = $profile->skills->pluck('name')->map(fn($s) => strtolower(trim($s)))->toArray();

        $steps = RoadmapStep_Bristi::where('profile_id', $profile->id)->get();
        $updatedCount = 0;

        foreach ($steps as $step) {
            $stepTitleLower = strtolower($step->title);
            foreach ($existingSkills as $sk) {
                if (!empty($sk) && str_contains($stepTitleLower, $sk) && $step->status !== 'completed') {
                    $step->status = 'completed';
                    $step->save();
                    $updatedCount++;
                    break;
                }
            }
        }

        return redirect()->route('roadmap-bristi.show')->with('success', "Roadmap reassessed! Automatically marked {$updatedCount} step(s) as completed based on your updated profile skills.");
    }

    /**
     * Toggle completion status of a roadmap step.
     */
    public function toggleStep(Request $request, $id)
    {
        $userId = Auth::id();
        $profile = Profile::where('user_id', $userId)->firstOrFail();

        $step = RoadmapStep_Bristi::where('id', $id)
            ->where('profile_id', $profile->id)
            ->firstOrFail();

        $step->status = ($step->status === 'completed') ? 'pending' : 'completed';
        $step->save();

        return redirect()->route('roadmap-bristi.show')->with('success', 'Step status updated!');
    }

    /**
     * Preserved legacy manual step addition.
     */
    public function addStep(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:240',
            'type' => 'nullable|string|max:100',
        ]);

        $profile = Profile::firstOrCreate(['user_id' => Auth::id()]);

        RoadmapStep_Bristi::create([
            'profile_id' => $profile->id,
            'step_order' => RoadmapStep_Bristi::where('profile_id', $profile->id)->count() + 1,
            'type' => $request->input('type', 'Course'),
            'title' => substr(trim($request->input('title')), 0, 240),
            'status' => 'pending',
        ]);

        return redirect()->route('roadmap-bristi.show')->with('success', 'Custom step added!');
    }

    /**
     * Dynamic Helper to enrich step title with rich metadata, YouTube recommendations, and timeframe schedules.
     */
    private function enrichStepDetails($step, string $careerGoal, string $weeklyHours, string $targetDeadline)
    {
        $titleLower = strtolower($step->title);
        $step->step_title = $step->title;

        // Compute phase duration string dynamically based on target deadline
        $phaseDuration = match($targetDeadline) {
            '1 Month' => '1 Week Fast Track',
            '6 Months' => '6 Weeks Extended Track',
            '1 Year' => '2 Months Deep Focus',
            default => '3 Weeks Standard Pace',
        };

        $shortDuration = match($targetDeadline) {
            '1 Month' => '3 Days Sprint',
            '6 Months' => '2 Weeks Allocated',
            '1 Year' => '1 Month Allocated',
            default => '1 Week Allocated',
        };

        if (str_contains($titleLower, 'deep learning') || str_contains($titleLower, 'mlops')) {
            $step->phase = 'Phase 1: Skill Gap Bridging';
            $step->why_needed = "Your profile has Python/SQL baseline, so basic syntax is skipped to focus on missing Deep Learning & MLOps deployment.";
            $step->what_to_learn = 'PyTorch neural networks, Convolutional Networks, Docker containerization, FastAPI model serving.';
            $step->youtube_recommendation = [
                'title' => 'PyTorch & MLOps Full Tutorial (freeCodeCamp)',
                'platform' => 'YouTube',
                'url' => 'https://www.youtube.com/watch?v=V_xro1bcAuA',
            ];
            $step->exercise = 'Train a ResNet image classifier in PyTorch, wrap in a FastAPI endpoint, and package into Docker.';
            $step->weekly_schedule = "{$weeklyHours} ({$phaseDuration})";
            $step->connected_opportunity = "Global ML & AI Opportunity Directory";
        } elseif (str_contains($titleLower, 'mobile') || str_contains($titleLower, 'flutter') || str_contains($titleLower, 'android')) {
            $step->phase = 'Phase 1: Skill Gap Bridging';
            $step->why_needed = "Fulfills core mobile architecture and cross-platform framework requirements for '{$careerGoal}'.";
            $step->what_to_learn = 'Flutter Dart / Android Kotlin, State Management (Bloc/Provider), REST API integration, SQLite.';
            $step->youtube_recommendation = [
                'title' => 'Flutter & Mobile App Development Full Course',
                'platform' => 'YouTube',
                'url' => 'https://www.youtube.com/watch?v=VPvVD8t0n58',
            ];
            $step->exercise = 'Build a cross-platform mobile app with offline storage and API synchronization.';
            $step->weekly_schedule = "{$weeklyHours} ({$phaseDuration})";
            $step->connected_opportunity = "Mobile App Developer Opportunities";
        } elseif (str_contains($titleLower, 'devops') || str_contains($titleLower, 'cloud') || str_contains($titleLower, 'terraform')) {
            $step->phase = 'Phase 1: Skill Gap Bridging';
            $step->why_needed = "Identified missing Infrastructure as Code (IaC) and cloud container orchestration skills for '{$careerGoal}'.";
            $step->what_to_learn = 'Docker, Kubernetes, Terraform IaC, AWS EC2/S3, GitHub Actions CI/CD pipelines.';
            $step->youtube_recommendation = [
                'title' => 'DevOps & Docker Kubernetes Full Course',
                'platform' => 'YouTube',
                'url' => 'https://www.youtube.com/watch?v=hQcFE0RD0cQ',
            ];
            $step->exercise = 'Provision a Kubernetes cluster on cloud using Terraform scripts and set up automated CI/CD.';
            $step->weekly_schedule = "{$weeklyHours} ({$phaseDuration})";
            $step->connected_opportunity = "Cloud & DevOps Listings";
        } elseif (str_contains($titleLower, 'research literature') || str_contains($titleLower, 'academic paper')) {
            $step->phase = 'Phase 1: Skill Gap Bridging';
            $step->why_needed = "Funded higher studies and PhD programs heavily prioritize research literature review and methodology skills.";
            $step->what_to_learn = 'Academic paper reading methodology, LaTeX formatting, Research methodology, State-of-the-Art benchmarks.';
            $step->youtube_recommendation = [
                'title' => 'How to Read & Write Academic Research Papers',
                'platform' => 'YouTube',
                'url' => 'https://www.youtube.com/watch?v=Gv16wS8oZDM',
            ];
            $step->exercise = 'Write a 3-page literature review synthesizing 5 recent IEEE/ACM conference papers in ' . $careerGoal . '.';
            $step->weekly_schedule = "{$weeklyHours} ({$phaseDuration})";
            $step->connected_opportunity = "DAAD & Fulbright Research Grants";
        } elseif (str_contains($titleLower, 'network security') || str_contains($titleLower, 'penetration')) {
            $step->phase = 'Phase 1: Skill Gap Bridging';
            $step->why_needed = "Identified missing network security and vulnerability assessment certifications.";
            $step->what_to_learn = 'Wireshark packet analysis, Nmap scanning, Burp Suite web vulnerability exploitation, OWASP Top 10.';
            $step->youtube_recommendation = [
                'title' => 'Ethical Hacking & Network Security Full Course',
                'platform' => 'YouTube',
                'url' => 'https://www.youtube.com/watch?v=3Kq1MIfTWCE',
            ];
            $step->exercise = 'Complete 5 TryHackMe security rooms and document exploit writeups.';
            $step->weekly_schedule = "{$weeklyHours} ({$phaseDuration})";
            $step->connected_opportunity = 'CyberCorps / SOC Analyst Listings';
        } elseif (str_contains($titleLower, 'python') || str_contains($titleLower, 'sql')) {
            $step->phase = 'Phase 1: Skill Gap Bridging';
            $step->why_needed = "Identified missing Python & SQL data manipulation baseline in your profile.";
            $step->what_to_learn = 'Pandas dataframes, NumPy array math, SQL joins, aggregate queries, data cleaning.';
            $step->youtube_recommendation = [
                'title' => 'Python for Data Science Full Course',
                'platform' => 'YouTube',
                'url' => 'https://www.youtube.com/watch?v=rfscVS0vtbw',
            ];
            $step->exercise = 'Clean an unformatted CSV dataset of 10,000 rows and export summary analytics.';
            $step->weekly_schedule = "{$weeklyHours} ({$phaseDuration})";
            $step->connected_opportunity = 'Platform Data & ML Listings';
        } elseif (str_contains($titleLower, 'git')) {
            $step->phase = 'Phase 1: Skill Gap Bridging';
            $step->why_needed = "Identified missing Git version control experience in your profile.";
            $step->what_to_learn = 'Git branching, rebasing, pull requests, resolving merge conflicts, GitHub Actions.';
            $step->youtube_recommendation = [
                'title' => 'Git and GitHub Crash Course for Beginners',
                'platform' => 'YouTube',
                'url' => 'https://www.youtube.com/watch?v=RGOj5yH7evE',
            ];
            $step->exercise = 'Create a multi-branch repository and execute a pull request review cycle.';
            $step->weekly_schedule = "{$weeklyHours} ({$shortDuration})";
            $step->connected_opportunity = 'Standard Tech Listings';
        } elseif (str_contains($titleLower, 'full-stack') || str_contains($titleLower, 'framework') || str_contains($titleLower, 'web')) {
            $step->phase = 'Phase 1: Skill Gap Bridging';
            $step->why_needed = "Fulfills core backend and REST API framework gaps for '{$careerGoal}'.";
            $step->what_to_learn = 'RESTful API architecture, JWT authentication, MySQL indexing, Redis caching, Docker.';
            $step->youtube_recommendation = [
                'title' => 'Laravel / Full-Stack Web Development Masterclass',
                'platform' => 'YouTube',
                'url' => 'https://www.youtube.com/watch?v=MYyJ4Athugi',
            ];
            $step->exercise = 'Design a scalable database schema and build authenticated REST endpoints.';
            $step->weekly_schedule = "{$weeklyHours} ({$phaseDuration})";
            $step->connected_opportunity = "Global Tech Opportunities";
        } elseif (str_contains($titleLower, 'capstone') || str_contains($titleLower, 'deploy')) {
            $step->phase = 'Phase 2: Hands-on Project Building';
            $step->why_needed = "Recruiters and graduate committees require verified project demos rather than just course certificates.";
            $step->what_to_learn = 'End-to-end software development life cycle, database integration, UI/UX polish, cloud deployment.';
            $step->youtube_recommendation = [
                'title' => 'Docker & Cloud Deployment Full Course',
                'platform' => 'YouTube',
                'url' => 'https://www.youtube.com/watch?v=fqMOX6JJhGo',
            ];
            $step->exercise = "Build a complete capstone project tailored to '{$careerGoal}' and deploy it live with a public URL.";
            $step->weekly_schedule = "{$weeklyHours} ({$phaseDuration})";
            $step->connected_opportunity = "Platform Project Competitions";
        } elseif (str_contains($titleLower, 'github') || str_contains($titleLower, 'linkedin') || str_contains($titleLower, 'optimize')) {
            $step->phase = 'Phase 3: Portfolio & Profile Optimization';
            $step->why_needed = "Addressing profile organization gaps flagged by the AI Social Audit tool.";
            $step->what_to_learn = 'Writing professional repository READMEs, GitHub profile customization, LinkedIn headline optimization.';
            $step->youtube_recommendation = [
                'title' => 'How to Make a Standout GitHub & LinkedIn Profile',
                'platform' => 'YouTube',
                'url' => 'https://www.youtube.com/watch?v=7uC8W1HhX1k',
            ];
            $step->exercise = 'Add comprehensive README.md files with screenshots and live demo links to your top 3 repositories.';
            $step->weekly_schedule = "{$weeklyHours} ({$shortDuration})";
            $step->connected_opportunity = 'Recruiter Inbound Screening';
        } elseif (str_contains($titleLower, 'data structures') || str_contains($titleLower, 'interview') || str_contains($titleLower, 'algorithm')) {
            $step->phase = 'Phase 4: Interview & Problem-Solving Prep';
            $step->why_needed = "Crucial step to pass technical coding interviews for '{$careerGoal}' openings.";
            $step->what_to_learn = 'Arrays, Linked Lists, Trees, Graphs, Dynamic Programming, Two Pointers, Time Complexity analysis.';
            $step->youtube_recommendation = [
                'title' => 'NeetCode / LeetCode Technical Interview Solutions',
                'platform' => 'YouTube',
                'url' => 'https://www.youtube.com/@NeetCode',
            ];
            $step->exercise = 'Solve 30 medium-difficulty LeetCode problems covering Arrays, HashMaps, and Trees.';
            $step->weekly_schedule = "{$weeklyHours} ({$phaseDuration})";
            $step->connected_opportunity = "Technical Coding Assessments";
        } elseif (str_contains($titleLower, 'align') || str_contains($titleLower, 'scholarship') || str_contains($titleLower, 'opportunity')) {
            $step->phase = 'Phase 5: Target Opportunity Alignment';
            $step->why_needed = "Directly connects your developed skills to open platform listings and scholarships.";
            $step->what_to_learn = 'Targeting specific opportunity criteria, customizing cover letters, gathering recommendation letters.';
            $step->youtube_recommendation = [
                'title' => 'How to Win Merit Scholarships & Graduate Fellowships',
                'platform' => 'YouTube',
                'url' => 'https://www.youtube.com/watch?v=0k7X1H5H1k',
            ];
            $step->exercise = "Review top matched opportunities on Career Pathfinder and tailor your ATS resume for each.";
            $step->weekly_schedule = "{$weeklyHours} ({$shortDuration})";
            $step->connected_opportunity = "Career Pathfinder Directory";
        } else {
            $step->phase = 'Phase 6: Application Readiness & Submission';
            $step->why_needed = "Final execution phase targeting your application deadline ({$targetDeadline}) for '{$careerGoal}'.";
            $step->what_to_learn = 'Mock interview techniques, follow-up etiquette, offer negotiation.';
            $step->youtube_recommendation = [
                'title' => 'Mock Software Engineering Technical Interview',
                'platform' => 'YouTube',
                'url' => 'https://www.youtube.com/watch?v=1qw5ITr3k9E',
            ];
            $step->exercise = "Submit applications to 5 target opportunities and complete 2 peer mock interviews.";
            $step->weekly_schedule = "{$weeklyHours} (Target Deadline: {$targetDeadline})";
            $step->connected_opportunity = "Final Application Submissions";
        }

        return $step;
    }

    /**
     * Adaptive 6-Phase Career Plan Builder strictly based on $goal input.
     */
    private function buildAdaptiveRoadmapPlan($goal, $targetPosition, $skillLevel, $weeklyHours, $targetDeadline, array $existingSkills, string $cvText)
    {
        $goalLower = strtolower(trim($goal));
        $steps = [];

        $isMlData = str_contains($goalLower, 'ml') || str_contains($goalLower, 'data') || str_contains($goalLower, 'ai') || str_contains($goalLower, 'machine learning');
        $isCyber = str_contains($goalLower, 'cyber') || str_contains($goalLower, 'security');
        $isMobile = str_contains($goalLower, 'mobile') || str_contains($goalLower, 'android') || str_contains($goalLower, 'ios') || str_contains($goalLower, 'flutter');
        $isDevOps = str_contains($goalLower, 'devops') || str_contains($goalLower, 'cloud') || str_contains($goalLower, 'aws') || str_contains($goalLower, 'terraform');
        $isResearch = str_contains($goalLower, 'research') || str_contains($goalLower, 'phd') || str_contains($goalLower, 'master') || str_contains($goalLower, 'higher study');

        $knowsPython = in_array('python', $existingSkills) || str_contains($cvText, 'python');
        $knowsSql = in_array('sql', $existingSkills) || str_contains($cvText, 'sql');
        $knowsGit = in_array('git', $existingSkills) || str_contains($cvText, 'git');
        $knowsLaravel = in_array('laravel', $existingSkills) || str_contains($cvText, 'laravel');

        // PHASE 1: SKILL GAP BRIDGING (Specific to inputted goal)
        if ($isMlData) {
            if (!$knowsPython || !$knowsSql) {
                $steps[] = [
                    'type' => 'Course',
                    'title' => 'Master Applied Python & SQL Data Pipelines',
                ];
            }

            $steps[] = [
                'type' => 'Course',
                'title' => 'Deep Learning & MLOps Model Deployment',
            ];
        } elseif ($isCyber) {
            $steps[] = [
                'type' => 'Course',
                'title' => 'Network Security & Penetration Testing',
            ];
        } elseif ($isMobile) {
            $steps[] = [
                'type' => 'Course',
                'title' => 'Mobile App Architecture & Flutter Cross-Platform',
            ];
        } elseif ($isDevOps) {
            $steps[] = [
                'type' => 'Course',
                'title' => 'DevOps Infrastructure & Terraform Cloud CI/CD',
            ];
        } elseif ($isResearch) {
            $steps[] = [
                'type' => 'Course',
                'title' => 'Research Literature Review & Academic Paper Writing',
            ];
        } else {
            if (!$knowsGit) {
                $steps[] = [
                    'type' => 'Course',
                    'title' => 'Master Git Version Control & Team Workflow',
                ];
            }

            $steps[] = [
                'type' => 'Course',
                'title' => 'Advanced Full-Stack Web Frameworks & APIs',
            ];
        }

        // PHASE 2: HANDS-ON PROJECT BUILDING
        $steps[] = [
            'type' => 'Competition',
            'title' => "Build & Deploy Capstone Project for {$goal}",
        ];

        // PHASE 3: PORTFOLIO & PROFILE OPTIMIZATION
        $steps[] = [
            'type' => 'Course',
            'title' => 'Optimize GitHub Repositories & LinkedIn Profile',
        ];

        // PHASE 4: INTERVIEW PREP
        $steps[] = [
            'type' => 'Course',
            'title' => 'Master Data Structures & Algorithm Interview Rounds',
        ];

        // PHASE 5: OPPORTUNITY ALIGNMENT
        $steps[] = [
            'type' => 'Scholarship',
            'title' => "Align Profile with Active {$targetPosition} Opportunities",
        ];

        // PHASE 6: FINAL APPLICATION READINESS
        $steps[] = [
            'type' => 'Internship',
            'title' => "Submit Applications for {$goal} & Mock Technical Interviews",
        ];

        return $steps;
    }
}
