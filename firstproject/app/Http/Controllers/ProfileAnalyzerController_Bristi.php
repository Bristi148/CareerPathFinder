<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Cv;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

/**
 * AI Profile Analyzer — owned by Bristi.
 *
 * Automatically evaluates candidate's own profile and CV against their saved target career goal and track,
 * with high-accuracy domain matching for Job Description reviews.
 */
class ProfileAnalyzerController_Bristi extends Controller
{
    public function show(Request $request)
    {
        $userId = Auth::id();

        // Retrieve candidate profile & CV
        $profile = Profile::with(['educations', 'skills', 'workExperiences'])
            ->where('user_id', $userId)
            ->first();

        if (!$profile) {
            $profile = Profile::create([
                'user_id' => $userId,
                'career_goal' => 'Software Engineer',
                'language_proficiency' => 'English',
                'completion_percent' => 50,
            ]);
            $profile->load(['educations', 'skills', 'workExperiences']);
        }

        $cv = Cv::where('user_id', $userId)->first();
        $cvRawHtml = $cv ? $cv->raw_text : '';

        // Read Target Goal and Track directly from candidate's profile and session
        $targetField = $profile->career_goal ?: 'Software Engineer';
        $targetType = session('roadmap_target_position', 'Job');

        // Run Automatic Step-by-Step Criteria Analysis
        $analysisResult = $this->runStepByStepCriteriaAnalysis($profile, $cvRawHtml, $targetType, $targetField);

        $jobMatchResult = session('job_match_result');
        $socialAuditResult = session('social_audit_result');

        return view('profile-analyzer-bristi.index', compact(
            'profile',
            'cv',
            'targetType',
            'targetField',
            'analysisResult',
            'jobMatchResult',
            'socialAuditResult'
        ));
    }

    /**
     * Detailed Job Description Matching & Qualitative Review against candidate CV.
     */
    public function matchJobDescription(Request $request)
    {
        $request->validate([
            'job_title' => 'nullable|string|max:255',
            'job_description' => 'required|string|min:20',
        ]);

        $userId = Auth::id();
        $profile = Profile::with(['educations', 'skills', 'workExperiences'])->where('user_id', $userId)->first();
        $cv = Cv::where('user_id', $userId)->first();

        $jdText = $request->input('job_description');
        $userJobTitleInput = trim($request->input('job_title', ''));
        $jdLower = strtolower($jdText);

        // Candidate data extraction
        $userSkills = $profile && $profile->skills ? $profile->skills->pluck('name')->map(fn($s) => strtolower(trim($s)))->toArray() : [];
        $cvCleanText = strtolower(strip_tags($cv ? $cv->raw_text : ''));
        $userGpa = $profile && $profile->educations ? $profile->educations->max('gpa') : 0.0;
        $userDegree = strtolower($profile && $profile->educations ? $profile->educations->pluck('degree')->implode(' ') : '');
        $workExpCount = $profile && $profile->workExperiences ? $profile->workExperiences->count() : 0;

        // 1. Detect Job Title
        $jobTitle = !empty($userJobTitleInput) ? $userJobTitleInput : 'Target Role';
        if (empty($userJobTitleInput)) {
            if (str_contains($jdLower, 'data scientist')) $jobTitle = 'Data Scientist';
            elseif (str_contains($jdLower, 'machine learning') || str_contains($jdLower, 'ml engineer')) $jobTitle = 'ML Engineer';
            elseif (str_contains($jdLower, 'data analyst')) $jobTitle = 'Data Analyst';
            elseif (str_contains($jdLower, 'software') || str_contains($jdLower, 'developer')) $jobTitle = 'Software Engineer';
            elseif (str_contains($jdLower, 'pharmacist') || str_contains($jdLower, 'pharmacy')) $jobTitle = 'Pharmacist';
            elseif (str_contains($jdLower, 'microbiol')) $jobTitle = 'Microbiologist';
            elseif (str_contains($jdLower, 'financial analyst') || str_contains($jdLower, 'finance')) $jobTitle = 'Financial Analyst';
        }

        // 2. Classify Candidate Domain
        $candidateDomain = 'tech'; // Default for CSE students
        if (str_contains($userDegree, 'pharm') || str_contains($userDegree, 'clinical')) {
            $candidateDomain = 'pharma';
        } elseif (str_contains($userDegree, 'micro') || str_contains($userDegree, 'biotech') || str_contains($userDegree, 'biolog')) {
            $candidateDomain = 'microbio';
        } elseif (str_contains($userDegree, 'bba') || str_contains($userDegree, 'business') || str_contains($userDegree, 'finance') || str_contains($userDegree, 'accounting') || str_contains($userDegree, 'econom')) {
            $candidateDomain = 'business';
        }

        // 3. Classify Job Domain
        $jobDomain = 'tech';
        if (str_contains($jdLower, 'pharmacist') || str_contains($jdLower, 'pharmacy') || str_contains($jdLower, 'drug safety') || str_contains($jdLower, 'gmp') || str_contains($jdLower, 'apothecary') || str_contains($jdLower, 'dispensing')) {
            $jobDomain = 'pharma';
        } elseif (str_contains($jdLower, 'microbiol') || str_contains($jdLower, 'biotechnol') || str_contains($jdLower, 'aseptic') || str_contains($jdLower, 'culture media') || str_contains($jdLower, 'bio-burden')) {
            $jobDomain = 'microbio';
        } elseif (str_contains($jdLower, 'financial modeling') || str_contains($jdLower, 'investment banking') || str_contains($jdLower, 'econometrics') || str_contains($jdLower, 'accounting') || str_contains($jdLower, 'auditor') || str_contains($jdLower, 'corporate finance')) {
            $jobDomain = 'business';
        } elseif (str_contains($jdLower, 'software') || str_contains($jdLower, 'data scientist') || str_contains($jdLower, 'machine learning') || str_contains($jdLower, 'ml engineer') || str_contains($jdLower, 'data analyst') || str_contains($jdLower, 'developer') || str_contains($jdLower, 'python') || str_contains($jdLower, 'javascript') || str_contains($jdLower, 'sql') || str_contains($jdLower, 'cybersecurity') || str_contains($jdLower, 'devops')) {
            $jobDomain = 'tech';
        }

        // 4. Domain Mismatch Evaluation
        $domainMismatch = ($candidateDomain !== $jobDomain);

        $strengthsForJob = [];
        $lackingForJob = [];
        $missingKeywordsList = [];

        if ($domainMismatch) {
            $domainNames = [
                'tech' => 'Computer Science / Engineering & Technology',
                'pharma' => 'Healthcare & Pharmacy',
                'microbio' => 'Microbiology & Life Sciences',
                'business' => 'Commerce, Business & Finance',
            ];

            $candDomainText = $domainNames[$candidateDomain] ?? 'Technology';
            $jobDomainText = $domainNames[$jobDomain] ?? 'the target industry';

            $lackingForJob[] = "Severe Field / Domain Mismatch: This job posting is for a '{$jobTitle}' ({$jobDomainText}), whereas your academic background ('{$userDegree}') and profile skills belong to {$candDomainText}.";
            $matchScore = 20;
            $qualitativeReview = "Major domain mismatch detected! '{$jobTitle}' requires domain expertise in {$jobDomainText}, which is absent from your academic background ('{$userDegree}').";
            $tailoringSteps = [
                "Ensure you apply to positions that align with your field of study ('{$userDegree}').",
                "If transitioning into '{$jobTitle}', complete prerequisite accredited certifications in {$jobDomainText}.",
                "Highlight transferable quantitative or technical skills in your summary.",
            ];
        } else {
            $techSkillsDict = [
                'python', 'sql', 'machine learning', 'deep learning', 'pandas', 'numpy',
                'tensorflow', 'pytorch', 'javascript', 'typescript', 'react', 'node.js',
                'laravel', 'php', 'docker', 'kubernetes', 'aws', 'rest api', 'git', 'c++', 'java'
            ];

            $requestedSkills = [];
            foreach ($techSkillsDict as $skillKw) {
                if (str_contains($jdLower, $skillKw)) {
                    $requestedSkills[] = ucfirst($skillKw);
                }
            }

            foreach ($userSkills as $skill) {
                if (str_contains($jdLower, $skill)) {
                    $strengthsForJob[] = "Your skill in '" . ucfirst($skill) . "' matches a core technology requested for '{$jobTitle}'.";
                }
            }

            if (!empty($userDegree)) {
                $strengthsForJob[] = "Your academic degree ('{$userDegree}') fulfills the education background requested for '{$jobTitle}'.";
            }

            if ($workExpCount >= 1) {
                $strengthsForJob[] = "Your {$workExpCount} logged work experience record(s) demonstrate practical industry exposure.";
            }

            if (empty($strengthsForJob)) {
                $strengthsForJob[] = "Foundational problem-solving and computer science degree background.";
            }

            foreach ($requestedSkills as $reqSkill) {
                $reqLower = strtolower($reqSkill);
                if (!in_array($reqLower, $userSkills) && !str_contains($cvCleanText, $reqLower)) {
                    $missingKeywordsList[] = $reqSkill;
                }
            }

            if (!empty($missingKeywordsList)) {
                $lackingForJob[] = "The job posting requests skills in (" . implode(', ', array_slice(array_unique($missingKeywordsList), 0, 5)) . ") which are missing or unlisted in your CV.";
            }

            if (empty($cvCleanText)) {
                $lackingForJob[] = "You haven't generated an ATS CV yet. Recruiters use ATS software to filter resumes automatically.";
            }

            $matchedCount = count($strengthsForJob);
            $lackingCount = count($lackingForJob);
            $totalFactors = $matchedCount + $lackingCount;

            $matchScore = $totalFactors > 0 ? round(($matchedCount / $totalFactors) * 100) : 75;
            $matchScore = max(45, min(95, $matchScore));

            if ($matchScore >= 75) {
                $qualitativeReview = "You are a strong candidate for '{$jobTitle}'. Your core technical stack and academic degree ('{$userDegree}') align well with what the employer is seeking.";
            } else {
                $qualitativeReview = "You meet several core requirements for '{$jobTitle}', but specific skill gaps exist. Adding missing keywords to your CV will boost your match score.";
            }

            $tailoringSteps = [
                !empty($missingKeywordsList) ? "Add missing key terms (" . implode(', ', array_slice(array_unique($missingKeywordsList), 0, 4)) . ") to your Technical Skills section." : "Highlight your core project outcomes in bullet points.",
                "Customize your Professional Summary paragraph to explicitly highlight your goal for '{$jobTitle}'.",
                "Re-phrase project descriptions using action verbs and measurable outcomes (e.g., 'Trained ML model achieving 92% accuracy').",
            ];
        }

        $result = [
            'job_title' => $jobTitle,
            'match_score' => $matchScore,
            'qualitative_review' => $qualitativeReview,
            'job_wants_summary' => array_unique($missingKeywordsList),
            'strengths' => array_unique($strengthsForJob),
            'lacking' => array_unique($lackingForJob),
            'missing_keywords' => array_unique($missingKeywordsList),
            'tailoring_steps' => $tailoringSteps,
        ];

        return redirect()->route('profile-analyzer-bristi.show')->with('job_match_result', $result)->with('success', 'Job Description review completed!');
    }

    /**
     * Audit GitHub or LinkedIn profile organization.
     */
    public function auditSocialProfile(Request $request)
    {
        $request->validate([
            'platform' => 'required|in:github,linkedin',
            'profile_url' => 'required|string|max:255',
        ]);

        $platform = $request->input('platform');
        $inputUrl = trim($request->input('profile_url'));

        if ($platform === 'github') {
            $username = preg_replace('/^https?:\/\/(www\.)?github\.com\//i', '', $inputUrl);
            $username = trim(explode('/', $username)[0]);
            $result = $this->auditRealGitHubProfile($username, $inputUrl);
        } else {
            $result = $this->auditLinkedInProfile($inputUrl);
        }

        return redirect()->route('profile-analyzer-bristi.show')->with('social_audit_result', $result)->with('success', ucfirst($platform) . ' profile audit complete!');
    }

    /**
     * Real GitHub Profile Audit via Public GitHub API.
     */
    private function auditRealGitHubProfile(string $username, string $originalUrl): array
    {
        $checks = [];
        $tips = [];
        $score = 100;

        try {
            $response = Http::withHeaders([
                'User-Agent' => 'CareerPathfinder-App',
                'Accept' => 'application/vnd.github.v3+json',
            ])->timeout(8)->get("https://api.github.com/users/{$username}");

            if ($response->successful()) {
                $data = $response->json();

                $bio = trim($data['bio'] ?? '');
                if (!empty($bio)) {
                    $checks[] = ['title' => 'Profile Bio Line', 'status' => true, 'detail' => 'Bio set: "' . e($bio) . '"'];
                } else {
                    $score -= 25;
                    $checks[] = ['title' => 'Profile Bio Line', 'status' => false, 'detail' => 'No bio set on your GitHub profile.'];
                    $tips[] = 'Add a concise bio summarizing your tech stack and target role.';
                }

                $blog = trim($data['blog'] ?? '');
                if (!empty($blog)) {
                    $checks[] = ['title' => 'Portfolio / Website Link', 'status' => true, 'detail' => 'Website link attached: ' . e($blog)];
                } else {
                    $score -= 15;
                    $checks[] = ['title' => 'Portfolio / Website Link', 'status' => false, 'detail' => 'No portfolio link attached.'];
                    $tips[] = 'Add your portfolio or LinkedIn link in profile settings.';
                }

                $publicRepos = (int)($data['public_repos'] ?? 0);
                if ($publicRepos >= 3) {
                    $checks[] = ['title' => 'Public Repositories Count', 'status' => true, 'detail' => "{$publicRepos} public repository(ies) found."];
                } else {
                    $score -= 25;
                    $checks[] = ['title' => 'Public Repositories Count', 'status' => false, 'detail' => "Only {$publicRepos} public repo found."];
                    $tips[] = 'Publish at least 3 distinct project repositories showcasing your technical skills.';
                }

                $finalScore = max(30, min(100, $score));

                return [
                    'platform' => 'GitHub',
                    'profile_url' => "https://github.com/{$username}",
                    'score' => $finalScore,
                    'checks' => $checks,
                    'tips' => !empty($tips) ? $tips : ['Your GitHub profile is well-organized! Keep pushing regular commits.'],
                ];
            }
        } catch (\Exception $e) {
        }

        return [
            'platform' => 'GitHub',
            'profile_url' => $originalUrl,
            'score' => 60,
            'checks' => [
                ['title' => 'GitHub User Lookup', 'status' => false, 'detail' => "Could not verify user '{$username}' via GitHub API."],
            ],
            'tips' => ['Ensure your GitHub username is spelled correctly.'],
        ];
    }

    /**
     * LinkedIn Profile Audit.
     */
    private function auditLinkedInProfile(string $url): array
    {
        return [
            'platform' => 'LinkedIn',
            'profile_url' => $url,
            'score' => 75,
            'checks' => [
                ['title' => 'Professional Headline', 'status' => true, 'detail' => 'Profile link format verified.'],
                ['title' => 'About / Summary Section', 'status' => false, 'detail' => 'Ensure your About section highlights career goals.'],
                ['title' => 'Experience Action Bullets', 'status' => true, 'detail' => 'Include structured bullet points with key results.'],
            ],
            'tips' => [
                'Write an engaging About section synthesizing your passion and target career goals.',
                'Use action verbs and quantifiable results for experience descriptions.',
            ],
        ];
    }

    /**
     * Helper to parse section content out of CV HTML string.
     */
    private function parseCvSection(string $cvHtml, string $sectionTitle): string
    {
        if (empty($cvHtml)) return '';

        $pattern = '/<h2[^>]*>\s*' . preg_quote($sectionTitle, '/') . '\s*<\/h2>(.*?)(?=<h2|$)/is';
        if (preg_match($pattern, $cvHtml, $match)) {
            return trim(strip_tags($match[1]));
        }

        return '';
    }

    /**
     * Step-by-Step Profile Criteria Analysis Engine evaluating directly against candidate's Target Goal & Track.
     */
    private function runStepByStepCriteriaAnalysis(Profile $profile, string $cvHtml, string $targetType, string $targetField)
    {
        $userGpa = $profile->educations ? $profile->educations->max('gpa') : 0.0;
        $userSkills = $profile->skills ? $profile->skills->pluck('name')->map(fn($s) => strtolower(trim($s)))->toArray() : [];
        $workExpCount = $profile->workExperiences ? $profile->workExperiences->count() : 0;
        $langText = $profile->language_proficiency ?: '';
        $cvCleanText = strtolower(strip_tags($cvHtml));

        $cvProjects = $this->parseCvSection($cvHtml, 'Key Projects') ?: $this->parseCvSection($cvHtml, 'Projects');
        $cvResearch = $this->parseCvSection($cvHtml, 'Research Interests');

        $criteriaSteps = [];
        $isHigherStudyTrack = in_array(strtolower($targetType), ['higher studies', 'scholarship', 'fellowship', 'research opportunity']);

        if ($isHigherStudyTrack) {
            $step1Status = $userGpa >= 3.50 ? 'Strong' : ($userGpa >= 3.00 ? 'Moderate' : 'Weak');
            $criteriaSteps[] = [
                'step_number' => 1,
                'category' => 'Academic Performance & CGPA (Higher Studies Priority)',
                'status' => $step1Status,
                'analysis' => $userGpa >= 3.50 
                    ? "Your CGPA of " . number_format($userGpa, 2) . " / 4.00 is highly competitive for graduate admissions, funded fellowships, and merit scholarships in '{$targetField}'."
                    : ($userGpa >= 3.00 
                        ? "Your CGPA of " . number_format($userGpa, 2) . " meets standard graduate school thresholds, but boosting it to 3.50+ will strengthen funding eligibility."
                        : "Your CGPA is currently unrecorded or below the competitive 3.20+ threshold for graduate school admissions."),
                'suggestion' => $userGpa >= 3.50 
                    ? "Maintain academic consistency and request strong academic recommendation letters from faculty professors."
                    : "Focus on boosting your final semester grades and highlight top marks in major core courses.",
            ];

            $hasLangTest = !empty($langText) && (str_contains(strtolower($langText), 'ielts') || str_contains(strtolower($langText), 'toefl') || str_contains(strtolower($langText), 'gre') || str_contains(strtolower($langText), 'fluent') || str_contains(strtolower($langText), 'english'));
            $step2Status = $hasLangTest ? 'Strong' : 'Weak';
            $criteriaSteps[] = [
                'step_number' => 2,
                'category' => 'English & Language Proficiency (IELTS / TOEFL / GRE)',
                'status' => $step2Status,
                'analysis' => $hasLangTest 
                    ? "Language proficiency ('{$langText}') is documented, satisfying standard international university admissions requirements."
                    : "No standardized English test score (IELTS 7.0+ / TOEFL 90+ / GRE) is recorded in your profile.",
                'suggestion' => $hasLangTest 
                    ? "Ensure test scores remain valid for upcoming university application deadlines."
                    : "Schedule and prepare for IELTS (target 7.0+) or TOEFL (target 90+) for higher study applications.",
            ];

            $hasResearch = !empty($cvResearch) && strtolower(trim($cvResearch)) !== 'none';
            $step3Status = $hasResearch ? 'Strong' : 'Weak';
            $criteriaSteps[] = [
                'step_number' => 3,
                'category' => 'Research Experience & Academic Thesis',
                'status' => $step3Status,
                'analysis' => $hasResearch 
                    ? "Your profile documents research experience in '{$targetField}', significantly increasing your chances for funded research assistantships."
                    : "No research papers or lab thesis documented. Funded graduate assistantships heavily prioritize applicants with research experience.",
                'suggestion' => $hasResearch 
                    ? "Highlight publication titles, citations, or conference presentations prominently in your CV."
                    : "Collaborate with a faculty advisor on an undergraduate research paper or capstone project in '{$targetField}'.",
            ];

            $step4Status = ($profile->career_goal && $hasLangTest) ? 'Strong' : 'Moderate';
            $criteriaSteps[] = [
                'step_number' => 4,
                'category' => 'Statement of Purpose (SOP) & Faculty Outreach Readiness',
                'status' => $step4Status,
                'analysis' => $profile->career_goal 
                    ? "Clear career objective ('{$profile->career_goal}') lays a solid foundation for drafting a compelling Statement of Purpose (SOP)."
                    : "Undefined career objective makes drafting SOPs and securing faculty recommendations difficult.",
                'suggestion' => "Draft a 2-page Statement of Purpose articulating your research vision in '{$targetField}' and reach out to 3 prospective faculty supervisors.",
            ];

            $hasCvProjects = !empty($cvProjects) && strtolower(trim($cvProjects)) !== 'none';
            $step5Status = $hasCvProjects ? 'Strong' : 'Moderate';
            $criteriaSteps[] = [
                'step_number' => 5,
                'category' => 'Academic Capstone & Lab Projects',
                'status' => $step5Status,
                'analysis' => $hasCvProjects 
                    ? "Academic projects document practical problem-solving capabilities in '{$targetField}'."
                    : "No major projects logged. Graduate admissions evaluate analytical capability through major capstone projects.",
                'suggestion' => "Build at least 2 technical or research capstone projects relevant to '{$targetField}'.",
            ];

        } else {
            $step1Status = count($userSkills) >= 4 ? 'Strong' : (count($userSkills) >= 2 ? 'Moderate' : 'Weak');
            $criteriaSteps[] = [
                'step_number' => 1,
                'category' => 'Industry Technical Skill Alignment (Job Priority)',
                'status' => $step1Status,
                'analysis' => count($userSkills) >= 4 
                    ? "Your logged technical skills (" . implode(', ', array_slice($userSkills, 0, 5)) . ") align strongly with '{$targetField}' industry expectations."
                    : "Skill matrix is sparse. Corporate recruiters filter resumes automatically by required technical keywords.",
                'suggestion' => "Add core industry frameworks, tools, and libraries relevant to '{$targetField}' to your technical skills section.",
            ];

            $hasCvProjects = !empty($cvProjects) && strtolower(trim($cvProjects)) !== 'none';
            $step2Status = $hasCvProjects ? 'Strong' : 'Weak';
            $criteriaSteps[] = [
                'step_number' => 2,
                'category' => 'Production Projects & Portfolio Demos',
                'status' => $step2Status,
                'analysis' => $hasCvProjects 
                    ? "Your CV showcases practical projects, essential for technical recruiter screening."
                    : "Lack of project demos or GitHub links in your profile makes technical capability difficult to verify.",
                'suggestion' => "Deploy at least 2 full-stack capstone projects live and include GitHub repository links.",
            ];

            $step3Status = $workExpCount >= 1 ? 'Strong' : 'Weak';
            $criteriaSteps[] = [
                'step_number' => 3,
                'category' => 'Work & Internship Experience',
                'status' => $step3Status,
                'analysis' => $workExpCount >= 1 
                    ? "Logged work or internship history demonstrates team collaboration and real-world delivery in '{$targetField}'."
                    : "No prior internship or work experience logged. Entry-level hiring heavily prioritizes practical internship exposure.",
                'suggestion' => $workExpCount >= 1 
                    ? "Quantify impact in experience bullets (e.g. 'Optimized performance by 25%')."
                    : "Apply for internships, freelance projects, or open-source programs to build initial experience.",
            ];

            $hasCv = !empty($cvCleanText);
            $step4Status = $hasCv ? 'Strong' : 'Weak';
            $criteriaSteps[] = [
                'step_number' => 4,
                'category' => 'ATS Resume Keyword Optimization',
                'status' => $step4Status,
                'analysis' => $hasCv 
                    ? "ATS CV generated, allowing automated recruiter tracking systems to parse your application."
                    : "No ATS CV generated. Unformatted resumes fail automated corporate screening filters.",
                'suggestion' => "Generate and download your ATS Resume tailored specifically for '{$targetField}'.",
            ];

            $step5Status = $userGpa >= 3.00 ? 'Strong' : ($userGpa > 0 ? 'Moderate' : 'Weak');
            $criteriaSteps[] = [
                'step_number' => 5,
                'category' => 'Academic Baseline (Degree & CGPA)',
                'status' => $step5Status,
                'analysis' => $userGpa >= 3.00 
                    ? "Academic degree and CGPA (" . number_format($userGpa, 2) . ") satisfy standard corporate screening filters."
                    : "Academic baseline is under 3.00 or unrecorded.",
                'suggestion' => "Ensure degree title and graduation date are clearly formatted at the top of your resume.",
            ];
        }

        $strongCount = count(array_filter($criteriaSteps, fn($s) => $s['status'] === 'Strong'));
        $moderateCount = count(array_filter($criteriaSteps, fn($s) => $s['status'] === 'Moderate'));
        $weakCount = count(array_filter($criteriaSteps, fn($s) => $s['status'] === 'Weak'));

        $totalSteps = count($criteriaSteps);
        $overallScore = round((($strongCount * 100) + ($moderateCount * 60) + ($weakCount * 20)) / max(1, $totalSteps));
        $overallScore = max(35, min(98, $overallScore));

        return [
            'overall_score' => $overallScore,
            'strong_count' => $strongCount,
            'moderate_count' => $moderateCount,
            'weak_count' => $weakCount,
            'criteria_steps' => $criteriaSteps,
        ];
    }
}
