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
 * Provides highly specific, non-generic, role-accurate 6-phase career journeys with curated course lists for ANY profession and track.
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
        $targetPosition = session('roadmap_target_position', 'Job');

        $stepsRaw = RoadmapStep_Bristi::where('profile_id', $profile->id)
            ->orderBy('step_order', 'asc')
            ->get();

        // Enrich step titles with phase names & valid course recommendations
        $steps = $stepsRaw->map(function ($step) use ($profile) {
            return $this->enrichStepDetails($step, $profile->career_goal ?: 'Software Engineer');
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
            'targetPosition'
        ));
    }

    /**
     * Generate a Role-Specific, Non-Generic Career Plan with Real Course Lists.
     */
    public function generate(Request $request)
    {
        $request->validate([
            'career_goal' => 'required|string|max:255',
            'target_position' => 'required|string',
        ]);

        $userId = Auth::id();
        $profile = Profile::firstOrCreate(
            ['user_id' => $userId],
            ['completion_percent' => 0]
        );

        $goal = trim($request->input('career_goal'));
        $targetPosition = trim($request->input('target_position'));

        // Save submitted preferences into session so form selections persist across redirects
        session([
            'roadmap_target_position' => $targetPosition,
        ]);

        // Update target goal in profile
        $profile->career_goal = $goal;
        $profile->save();

        // Clear old steps for fresh generation
        RoadmapStep_Bristi::where('profile_id', $profile->id)->delete();

        // Build Highly Specific & Role-Accurate 6-Phase Plan
        $adaptiveSteps = $this->buildAdaptiveRoadmapPlan($goal, $targetPosition);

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

        return redirect()->route('roadmap-bristi.show')->with('success', "Personalized Career Roadmap generated for '{$goal}' ({$targetPosition} track)!");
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
     * Preserved manual step addition.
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
     * Helper to assign Phase & Valid Course Recommendations.
     */
    private function enrichStepDetails($step, string $careerGoal)
    {
        $step->step_title = $step->title;

        // Assign phase title based on step order
        $step->phase = match((int) $step->step_order) {
            1 => 'Phase 1: Domain Mastery & Core Principles',
            2 => 'Phase 2: Applied Projects, Case Studies & Lab Work',
            3 => 'Phase 3: Portfolio, SOP & Document Setup',
            4 => 'Phase 4: Technical Assessments & Exam / Interview Prep',
            5 => 'Phase 5: Target Directory & Opportunity Alignment',
            6 => 'Phase 6: Application & Submission Execution',
            default => 'Phase ' . $step->step_order . ': Career Milestone',
        };

        // Create direct search links for YouTube course masterclasses
        $topic1 = urlencode($step->title . ' full course');
        $topic2 = urlencode($careerGoal . ' ' . $step->type . ' practical tutorial');

        $step->recommended_courses = [
            [
                'name' => $step->title . ' Masterclass',
                'url' => "https://www.youtube.com/results?search_query={$topic1}",
            ],
            [
                'name' => $careerGoal . ' Practical Video Course',
                'url' => "https://www.youtube.com/results?search_query={$topic2}",
            ],
        ];

        return $step;
    }

    /**
     * Highly Specific 6-Phase Career Plan Builder for EVERY profession & track.
     */
    private function buildAdaptiveRoadmapPlan($goal, $targetTrack)
    {
        $goalLower = strtolower(trim($goal));
        $trackLower = strtolower(trim($targetTrack));

        // Detection flags
        $isDevOps = str_contains($goalLower, 'devops') || str_contains($goalLower, 'cloud') || str_contains($goalLower, 'aws') || str_contains($goalLower, 'terraform') || str_contains($goalLower, 'sre');
        $isPharma = str_contains($goalLower, 'pharm') || str_contains($goalLower, 'drug') || str_contains($goalLower, 'apothecary');
        $isMicrobio = str_contains($goalLower, 'microbiol') || str_contains($goalLower, 'biotech') || str_contains($goalLower, 'biolog') || str_contains($goalLower, 'lab tech');
        $isEcon = str_contains($goalLower, 'econom') || str_contains($goalLower, 'finance') || str_contains($goalLower, 'account') || str_contains($goalLower, 'banking') || str_contains($goalLower, 'auditor');
        $isBba = str_contains($goalLower, 'bba') || str_contains($goalLower, 'business') || str_contains($goalLower, 'marketing') || str_contains($goalLower, 'management') || str_contains($goalLower, 'hr') || str_contains($goalLower, 'supply chain') || str_contains($goalLower, 'entrepreneur');
        $isArts = str_contains($goalLower, 'design') || str_contains($goalLower, 'writer') || str_contains($goalLower, 'journalism') || str_contains($goalLower, 'psychology') || str_contains($goalLower, 'law') || str_contains($goalLower, 'policy') || str_contains($goalLower, 'teacher') || str_contains($goalLower, 'educator');
        $isMlData = str_contains($goalLower, 'ml') || str_contains($goalLower, 'data') || str_contains($goalLower, 'ai') || str_contains($goalLower, 'machine learning') || str_contains($goalLower, 'analytics');
        $isCyber = str_contains($goalLower, 'cyber') || str_contains($goalLower, 'security');
        $isSoftware = str_contains($goalLower, 'software') || str_contains($goalLower, 'developer') || str_contains($goalLower, 'web') || str_contains($goalLower, 'full stack');

        $isHigherStudies = str_contains($trackLower, 'higher study') || str_contains($trackLower, 'studies');
        $isScholarship = str_contains($trackLower, 'scholarship');
        $isResearch = str_contains($trackLower, 'research');
        $isInternship = str_contains($trackLower, 'internship');
        $isCompetition = str_contains($trackLower, 'competition');

        // 1. DEVOPS & CLOUD ENGINEER
        if ($isDevOps) {
            if ($isHigherStudies) {
                return [
                    ['type' => 'Course', 'title' => 'Advanced Distributed Systems, Cloud Virtualization & Networking Theory'],
                    ['type' => 'Course', 'title' => 'Conduct Cloud Performance Benchmarking & Distributed System Research'],
                    ['type' => 'Course', 'title' => 'Write Statement of Purpose (SOP) & Distributed Systems Academic Resume'],
                    ['type' => 'Course', 'title' => 'Prepare for GRE Quantitative & TOEFL/IELTS Academic Language Test'],
                    ['type' => 'Scholarship', 'title' => 'Outreach to Cloud Computing & Distributed Systems Graduate Professors'],
                    ['type' => 'Internship', 'title' => 'Submit Applications for Master/PhD in Computer Systems & Cloud Computing'],
                ];
            } elseif ($isScholarship) {
                return [
                    ['type' => 'Course', 'title' => 'Cloud Infrastructure Security, Open-Source Contributions & Merit Academic Standing'],
                    ['type' => 'Course', 'title' => 'Draft Cloud Infrastructure Research Proposal & Sustainability Case Study'],
                    ['type' => 'Course', 'title' => 'Secure Academic Recommendation Letters & DAAD/Erasmus Motivation Essay'],
                    ['type' => 'Course', 'title' => 'Prepare for Cloud Research Scholarship Defense & Jury Interview'],
                    ['type' => 'Scholarship', 'title' => 'Target Erasmus Mundus & Global Tech Scholarships in Distributed Systems'],
                    ['type' => 'Internship', 'title' => 'Submit Formal Scholarship Applications for Cloud & DevOps Studies'],
                ];
            } else {
                return [
                    ['type' => 'Course', 'title' => 'Master Terraform Infrastructure as Code (IaC), AWS Architecture & Linux Admin'],
                    ['type' => 'Competition', 'title' => 'Build Production CI/CD Pipeline with Docker, Kubernetes & GitHub Actions'],
                    ['type' => 'Course', 'title' => 'Document Infrastructure Architecture Diagrams & GitHub Cloud Repositories'],
                    ['type' => 'Course', 'title' => 'Prepare for AWS Certified Solutions Architect & DevOps System Design Interview'],
                    ['type' => 'Scholarship', 'title' => 'Tailor Resume for Cloud Infrastructure & Site Reliability Engineer (SRE) Openings'],
                    ['type' => 'Internship', 'title' => 'DevOps Job Submissions & Cloud Architecture Technical Mock Interviews'],
                ];
            }
        }

        // 2. HEALTHCARE: PHARMACY
        if ($isPharma) {
            if ($isHigherStudies) {
                return [
                    ['type' => 'Course', 'title' => 'Clinical Pharmacology, Biopharmaceutics & Pharmacokinetics'],
                    ['type' => 'Course', 'title' => 'Systematic Review & Pharmaceutical Drug Formulation Methodology'],
                    ['type' => 'Course', 'title' => 'Crafting Statement of Purpose (SOP) & Pharmaceutical CV'],
                    ['type' => 'Course', 'title' => 'GRE Subject Test & IELTS Academic Language Mastery'],
                    ['type' => 'Scholarship', 'title' => 'Outreach to Graduate Faculty in Pharmacy & Clinical Research Labs'],
                    ['type' => 'Internship', 'title' => 'Graduate Admissions & University Fellowship Submissions'],
                ];
            } elseif ($isScholarship) {
                return [
                    ['type' => 'Course', 'title' => 'Pharmaceutical Quality Assurance & Regulatory Science Excellence'],
                    ['type' => 'Course', 'title' => 'Drafting Clinical Research Proposals & Bio-Safety Protocols'],
                    ['type' => 'Course', 'title' => 'Securing Academic References & DAAD/Erasmus Motivation Essay'],
                    ['type' => 'Course', 'title' => 'Scholarship Committee Defense & Research Presentation'],
                    ['type' => 'Scholarship', 'title' => 'Targeting Global Medical Grants & Pharmacy Scholarships'],
                    ['type' => 'Internship', 'title' => 'Formal Healthcare Scholarship Portal Submissions'],
                ];
            } else {
                return [
                    ['type' => 'Course', 'title' => 'Good Manufacturing Practice (GMP) & Drug Safety Verification'],
                    ['type' => 'Competition', 'title' => 'Pharmaceutical Quality Control & Cold-Chain Storage Audits'],
                    ['type' => 'Course', 'title' => 'Clinical Pharmacy Portfolio & Healthcare LinkedIn Branding'],
                    ['type' => 'Course', 'title' => 'Pharmacy Licensing Exam & Clinical Technical Interview Prep'],
                    ['type' => 'Scholarship', 'title' => 'Tailoring ATS Resume for Active Hospital & Pharmacy Jobs'],
                    ['type' => 'Internship', 'title' => 'Pharmacy Job Submissions & Clinical Technical Mock Interviews'],
                ];
            }
        }

        // 3. HEALTHCARE: MICROBIOLOGY
        if ($isMicrobio) {
            if ($isHigherStudies || $isScholarship) {
                return [
                    ['type' => 'Course', 'title' => 'Microbial Genomics, Advanced Immunology & Molecular Biology'],
                    ['type' => 'Course', 'title' => 'Fermentation Kinetics & Bio-Burden Research Methodology'],
                    ['type' => 'Course', 'title' => 'Writing SOP & Bio-Sciences Academic Research Resume'],
                    ['type' => 'Course', 'title' => 'IELTS Academic & Molecular Biology GRE Test Preparation'],
                    ['type' => 'Scholarship', 'title' => 'Targeting Bio-Tech Fellowships & University Research Grants'],
                    ['type' => 'Internship', 'title' => 'Graduate School Admissions & Lab Assistantship Applications'],
                ];
            } else {
                return [
                    ['type' => 'Course', 'title' => 'Aseptic Technique, Sterile Media Prep & Gram Stain Mastery'],
                    ['type' => 'Competition', 'title' => 'Sterile Bio-Assays & Contamination Root-Cause Analysis'],
                    ['type' => 'Course', 'title' => 'Bio-Safety Laboratory Notebooks & QC Portfolio Setup'],
                    ['type' => 'Course', 'title' => 'Quality Control Assays & Bio-Lab Technical Interview Prep'],
                    ['type' => 'Scholarship', 'title' => 'Aligning Profile for Active Bio-Tech & Industrial QC Openings'],
                    ['type' => 'Internship', 'title' => 'Microbiology Job Submissions & Laboratory Technical Interviews'],
                ];
            }
        }

        // 4. COMMERCE: ECONOMICS & FINANCE
        if ($isEcon) {
            if ($isHigherStudies || $isScholarship) {
                return [
                    ['type' => 'Course', 'title' => 'Micro/Macroeconomic Theory, Econometrics & Stata/R Analysis'],
                    ['type' => 'Course', 'title' => 'Formulating Empirical Economic Proposals & Literature Review'],
                    ['type' => 'Course', 'title' => 'Crafting Economics Statement of Purpose (SOP) & CV'],
                    ['type' => 'Course', 'title' => 'GRE Quantitative (165+) & IELTS Academic Exam Mastery'],
                    ['type' => 'Scholarship', 'title' => 'Targeting Erasmus Mundus, Fulbright & DAAD Economics Grants'],
                    ['type' => 'Internship', 'title' => 'Economics PhD/Master Admissions & Scholarship Submissions'],
                ];
            } else {
                return [
                    ['type' => 'Course', 'title' => 'Financial Modeling, Valuation, Excel & Econometric Data Analysis'],
                    ['type' => 'Competition', 'title' => 'Equity Research Case Study & Portfolio Valuation Model'],
                    ['type' => 'Course', 'title' => 'Financial Analyst Portfolio & Wall Street LinkedIn Setup'],
                    ['type' => 'Course', 'title' => 'CFA Level 1 Prep & Financial Modeling Technical Interviews'],
                    ['type' => 'Scholarship', 'title' => 'Tailoring ATS Resume for Investment Banking & Analyst Jobs'],
                    ['type' => 'Internship', 'title' => 'Finance Job Submissions & Wall Street Case Interviews'],
                ];
            }
        }

        // 5. COMMERCE: BBA & BUSINESS
        if ($isBba) {
            if ($isHigherStudies || $isScholarship) {
                return [
                    ['type' => 'Course', 'title' => 'Strategic Management, Global Business & Marketing Theory'],
                    ['type' => 'Course', 'title' => 'Formulating Business Research Proposals & Case Study Method'],
                    ['type' => 'Course', 'title' => 'Crafting Business School SOP & Executive Leadership Resume'],
                    ['type' => 'Course', 'title' => 'GMAT / GRE Quantitative & Verbal Exam Preparation'],
                    ['type' => 'Scholarship', 'title' => 'Targeting Top Business School Grants & MBA Fellowships'],
                    ['type' => 'Internship', 'title' => 'Business Master / MBA Admissions & Fellowship Submissions'],
                ];
            } else {
                return [
                    ['type' => 'Course', 'title' => 'Financial Modeling, Customer Acquisition (CAC/LTV) & Analytics'],
                    ['type' => 'Competition', 'title' => 'Real-World Business Turnaround Case Study & Market Strategy'],
                    ['type' => 'Course', 'title' => 'Executive Business Portfolio & Corporate LinkedIn Setup'],
                    ['type' => 'Course', 'title' => 'Business Case Study Interviews & Analytics Assessment Tests'],
                    ['type' => 'Scholarship', 'title' => 'Tailoring Resume for Corporate Business & Management Jobs'],
                    ['type' => 'Internship', 'title' => 'Corporate Job Submissions & Strategy Case Mock Interviews'],
                ];
            }
        }

        // 6. ARTS, SOCIAL SCIENCES & HUMANITIES
        if ($isArts) {
            if ($isHigherStudies || $isScholarship) {
                return [
                    ['type' => 'Course', 'title' => 'Qualitative & Quantitative Humanities Research Methods'],
                    ['type' => 'Course', 'title' => 'Critical Theory, Literature Review & Academic Writing'],
                    ['type' => 'Course', 'title' => 'Writing Humanities Statement of Purpose (SOP) & Academic Resume'],
                    ['type' => 'Course', 'title' => 'IELTS Academic & GRE General Exam Preparation'],
                    ['type' => 'Scholarship', 'title' => 'Targeting Global Humanities Fellowships & University Grants'],
                    ['type' => 'Internship', 'title' => 'Humanities Master/PhD Admissions & Grant Submissions'],
                ];
            } else {
                return [
                    ['type' => 'Course', 'title' => 'Visual Design Principles, UX Research & Figma Prototyping'],
                    ['type' => 'Competition', 'title' => 'Building Client Case Studies & Design Portfolio Project'],
                    ['type' => 'Course', 'title' => 'Behance / Dribbble Portfolio & Professional LinkedIn Setup'],
                    ['type' => 'Course', 'title' => 'Creative Portfolio Review & Practical Design Interview Prep'],
                    ['type' => 'Scholarship', 'title' => 'Tailoring Resume for Agency & Creative Studio Jobs'],
                    ['type' => 'Internship', 'title' => 'Creative Job Submissions & Portfolio Review Interviews'],
                ];
            }
        }

        // 7. ENGINEERING & CSE: ML & DATA
        if ($isMlData) {
            if ($isHigherStudies) {
                return [
                    ['type' => 'Course', 'title' => 'Advanced Neural Networks, Mathematical Optimization & Probabilistic AI'],
                    ['type' => 'Course', 'title' => 'Draft Machine Learning Research Paper in LaTeX & Evaluate Benchmarks'],
                    ['type' => 'Course', 'title' => 'Write Artificial Intelligence Statement of Purpose (SOP) & CV'],
                    ['type' => 'Course', 'title' => 'Prepare for GRE Quantitative (165+) & IELTS Academic Test'],
                    ['type' => 'Scholarship', 'title' => 'Outreach to AI & Computer Vision Lab Professors at Target Universities'],
                    ['type' => 'Internship', 'title' => 'Submit Applications for MS / PhD in Artificial Intelligence & Data Science'],
                ];
            } else {
                return [
                    ['type' => 'Course', 'title' => 'Deep Learning, PyTorch & Applied Data Pipeline Mastery'],
                    ['type' => 'Competition', 'title' => 'Deploying Machine Learning Model API with Docker & FastAPI'],
                    ['type' => 'Course', 'title' => 'GitHub ML Repositories, Readme Docs & Kaggle Portfolio Setup'],
                    ['type' => 'Course', 'title' => 'Data Structures, System Architecture & SQL Interview Prep'],
                    ['type' => 'Scholarship', 'title' => 'Aligning Resume for Active AI & Data Science Listings'],
                    ['type' => 'Internship', 'title' => 'Production ML Job Submissions & Technical Mock Interviews'],
                ];
            }
        }

        // 8. ENGINEERING & CSE: CYBERSECURITY
        if ($isCyber) {
            if ($isHigherStudies) {
                return [
                    ['type' => 'Course', 'title' => 'Applied Cryptography, Threat Intelligence & Network Security Theory'],
                    ['type' => 'Course', 'title' => 'Conduct Malware Analysis & Cryptographic Protocol Research'],
                    ['type' => 'Course', 'title' => 'Write Cybersecurity Statement of Purpose (SOP) & Academic CV'],
                    ['type' => 'Course', 'title' => 'Prepare for GRE General & IELTS Academic Test'],
                    ['type' => 'Scholarship', 'title' => 'Contact Professors at Information Security Research Centers'],
                    ['type' => 'Internship', 'title' => 'Submit Applications for Master/PhD in Cybersecurity'],
                ];
            } else {
                return [
                    ['type' => 'Course', 'title' => 'Network Security Analysis, Wireshark & Penetration Testing'],
                    ['type' => 'Competition', 'title' => 'Vulnerability Assessment & Incident Response Room Labs'],
                    ['type' => 'Course', 'title' => 'Security Advisory Reports & GitHub Security Portfolio Setup'],
                    ['type' => 'Course', 'title' => 'Security Certification Prep (CompTIA Security+ / CEH)'],
                    ['type' => 'Scholarship', 'title' => 'Aligning Profile for Active Cybersecurity & SOC Openings'],
                    ['type' => 'Internship', 'title' => 'Cybersecurity Job Submissions & SOC Technical Interviews'],
                ];
            }
        }

        // 9. SOFTWARE ENGINEER / FULL STACK
        if ($isSoftware) {
            if ($isHigherStudies) {
                return [
                    ['type' => 'Course', 'title' => 'Advanced Algorithms, Operating System Kernels & Formal Verification'],
                    ['type' => 'Course', 'title' => 'Conduct Software Architecture Research & Benchmarking Analysis'],
                    ['type' => 'Course', 'title' => 'Write Computer Science Statement of Purpose (SOP) & Technical CV'],
                    ['type' => 'Course', 'title' => 'Prepare for GRE Quantitative & IELTS Academic Test'],
                    ['type' => 'Scholarship', 'title' => 'Identify CS Graduate Programs & Outreach to CS Professors'],
                    ['type' => 'Internship', 'title' => 'Submit Computer Science Master / PhD Graduate Applications'],
                ];
            } else {
                return [
                    ['type' => 'Course', 'title' => 'Microservices Architecture, RESTful APIs, Next.js & PostgreSQL'],
                    ['type' => 'Competition', 'title' => 'Build Scalable Full-Stack Capstone Project with Docker & Redis'],
                    ['type' => 'Course', 'title' => 'Optimize GitHub Repositories, Technical Readme Docs & Resume'],
                    ['type' => 'Course', 'title' => 'Master Data Structures, LeetCode Algorithms & System Design'],
                    ['type' => 'Scholarship', 'title' => 'Tailor Resume for Active Full-Stack & Software Engineer Jobs'],
                    ['type' => 'Internship', 'title' => 'Software Engineer Job Submissions & Coding Mock Interviews'],
                ];
            }
        }

        // 10. UNIVERSAL DYNAMIC AI GENERATOR FOR ANY OTHER PROFESSION / TRACK
        if ($isHigherStudies) {
            return [
                ['type' => 'Course', 'title' => "Advanced Theoretical Foundations & Core Methodologies in {$goal}"],
                ['type' => 'Course', 'title' => "Conduct Academic Literature Review & Methodological Synthesis in {$goal}"],
                ['type' => 'Course', 'title' => "Drafting Statement of Purpose (SOP) & Academic CV for {$goal}"],
                ['type' => 'Course', 'title' => "Prepare for Graduate Entrance Exams (GRE / IELTS / GMAT)"],
                ['type' => 'Scholarship', 'title' => "Outreach to Graduate Faculty & Research Labs in {$goal}"],
                ['type' => 'Internship', 'title' => "Graduate Admissions & University Assistantship Submissions for {$goal}"],
            ];
        } else {
            return [
                ['type' => 'Course', 'title' => "Master Core Professional Standards & Industry Best Practices in {$goal}"],
                ['type' => 'Competition', 'title' => "Build Real-World Portfolio Projects & Practical Case Studies for {$goal}"],
                ['type' => 'Course', 'title' => "Optimize Professional Portfolio, ATS Resume & LinkedIn Profile for {$goal}"],
                ['type' => 'Course', 'title' => "Master Technical Assessments & Practical Interview Preparation for {$goal}"],
                ['type' => 'Scholarship', 'title' => "Align Profile & Tailor ATS Resume for Active {$goal} Openings"],
                ['type' => 'Internship', 'title' => "Submit Job Applications & Conduct Technical Mock Interviews for {$goal}"],
            ];
        }
    }
}
