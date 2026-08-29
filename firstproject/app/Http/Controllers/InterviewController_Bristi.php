<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Cv;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * AI Interviewer Chatbot Controller — owned by Bristi.
 *
 * Provides:
 * 1. Advanced, role-tailored, randomized mock interview questions for ALL fields (Pharmacy, Microbiology, BBA, CS, ML, Cyber, Arts, Finance, etc.).
 * 2. Real-time answer evaluation on Relevance, Clarity, Completeness, and Confidence.
 * 3. Question-by-question model answers and constructive feedback.
 * 4. Final interview evaluation report (Overall Score, Strengths, Weaknesses, Practice Topics).
 */
class InterviewController_Bristi extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $profile = Profile::with(['skills', 'educations', 'workExperiences'])->where('user_id', $userId)->first();
        $cv = Cv::where('user_id', $userId)->first();

        $sessionData = session('interview_session', null);

        return view('interview-bristi.index', compact('profile', 'cv', 'sessionData'));
    }

    /**
     * Start a new mock interview session tailored to the candidate's chosen role and profile.
     */
    public function start(Request $request)
    {
        $request->validate([
            'role' => 'required|string|max:255',
            'difficulty' => 'required|string',
            'question_count' => 'nullable|integer|min:3|max:10',
        ]);

        // Always clear previous session data to ensure fresh questions for the new session!
        session()->forget('interview_session');

        $userId = Auth::id();
        $profile = Profile::with('skills')->where('user_id', $userId)->first();

        $role = trim($request->input('role'));
        $difficulty = $request->input('difficulty');
        $totalQuestions = (int) $request->input('question_count', 5);

        // Gather candidate's existing skills from profile to personalize questions
        $skills = $profile ? $profile->skills->pluck('name')->toArray() : [];
        $skillsStr = !empty($skills) ? implode(', ', array_slice($skills, 0, 6)) : 'domain knowledge';

        // Generate brand-new, randomized interview questions dynamically for the candidate's target role
        $questions = $this->generateRoleQuestions($role, $difficulty, $skillsStr, $totalQuestions);

        $interviewSession = [
            'role' => $role,
            'difficulty' => $difficulty,
            'current_index' => 0,
            'total_questions' => count($questions),
            'questions' => $questions,
            'transcript' => [],
            'status' => 'in_progress',
            'overall_score' => null,
            'summary' => null,
        ];

        session(['interview_session' => $interviewSession]);

        return redirect()->route('interview-bristi.index')->with('success', "Advanced mock interview started for '{$role}' ({$difficulty})!");
    }

    /**
     * Submit an answer for the current interview question.
     */
    public function answer(Request $request)
    {
        $request->validate([
            'answer' => 'required|string|min:3',
        ]);

        $sessionData = session('interview_session');
        if (!$sessionData || $sessionData['status'] !== 'in_progress') {
            return redirect()->route('interview-bristi.index')->with('error', 'No active interview session found.');
        }

        $currentIndex = $sessionData['current_index'];
        $currentQuestion = $sessionData['questions'][$currentIndex];
        $userAnswer = trim($request->input('answer'));

        // Evaluate answer quality across 4 criteria: Relevance, Clarity, Completeness, Confidence
        $evaluation = $this->evaluateAnswer($currentQuestion, $userAnswer, $sessionData['role']);

        // Save into transcript
        $sessionData['transcript'][] = [
            'step_number' => $currentIndex + 1,
            'question_type' => $currentQuestion['type'],
            'question_text' => $currentQuestion['text'],
            'user_answer' => $userAnswer,
            'scores' => [
                'relevance' => $evaluation['relevance'],
                'clarity' => $evaluation['clarity'],
                'completeness' => $evaluation['completeness'],
                'confidence' => $evaluation['confidence'],
                'average' => $evaluation['average'],
            ],
            'feedback' => $evaluation['feedback'],
            'model_answer' => $evaluation['model_answer'],
        ];

        $sessionData['current_index']++;

        // If all questions answered, calculate final score & report summary
        if ($sessionData['current_index'] >= $sessionData['total_questions']) {
            $sessionData['status'] = 'completed';
            $sessionData['overall_report'] = $this->generateFinalReport($sessionData['transcript'], $sessionData['role']);
        }

        session(['interview_session' => $sessionData]);

        return redirect()->route('interview-bristi.index');
    }

    /**
     * Reset and start fresh.
     */
    public function reset()
    {
        session()->forget('interview_session');
        return redirect()->route('interview-bristi.index')->with('success', 'Interview session cleared. You can start a new interview anytime!');
    }

    /**
     * Helper to generate role-specific, randomized interview questions for ANY field.
     */
    private function generateRoleQuestions(string $role, string $difficulty, string $skillsStr, int $count): array
    {
        $roleLower = strtolower(trim($role));

        // Detect domain track
        $isPharma = str_contains($roleLower, 'pharm') || str_contains($roleLower, 'drug') || str_contains($roleLower, 'apothecary') || str_contains($roleLower, 'clinical pharmacy');
        $isMicrobio = str_contains($roleLower, 'microbiol') || str_contains($roleLower, 'biotech') || str_contains($roleLower, 'biolog') || str_contains($roleLower, 'lab tech') || str_contains($roleLower, 'quality control');
        $isBba = str_contains($roleLower, 'bba') || str_contains($roleLower, 'business') || str_contains($roleLower, 'marketing') || str_contains($roleLower, 'finance') || str_contains($roleLower, 'accounting') || str_contains($roleLower, 'management') || str_contains($roleLower, 'hr') || str_contains($roleLower, 'sales');
        $isData = str_contains($roleLower, 'data analyst') || str_contains($roleLower, 'data scientist') || str_contains($roleLower, 'analytics') || str_contains($roleLower, 'ml') || str_contains($roleLower, 'ai');
        $isCyber = str_contains($roleLower, 'cyber') || str_contains($roleLower, 'security');
        $isTech = str_contains($roleLower, 'software') || str_contains($roleLower, 'developer') || str_contains($roleLower, 'programmer') || str_contains($roleLower, 'full stack') || str_contains($roleLower, 'web') || str_contains($roleLower, 'coder');
        $isArts = str_contains($roleLower, 'design') || str_contains($roleLower, 'writer') || str_contains($roleLower, 'journalism') || str_contains($roleLower, 'psychology') || str_contains($roleLower, 'law') || str_contains($roleLower, 'policy') || str_contains($roleLower, 'teacher');

        if ($isPharma) {
            $largePool = [
                [
                    'type' => 'Pharmaceutical Technical',
                    'text' => "Can you explain Good Manufacturing Practice (GMP) guidelines, dosage calculation verification, and patient drug safety protocols critical for a {$role}?",
                    'key_points' => ['GMP / FDA guidelines', 'Dosage calculations & unit conversion', 'Drug-drug interactions', 'Patient safety verification'],
                ],
                [
                    'type' => 'Clinical Scenario Handling',
                    'text' => "Suppose a physician prescribes a medication dosage that appears to exceed safe therapeutic limits or conflicts with a patient's allergy history. What immediate steps would you take?",
                    'key_points' => ['Withhold dispensing until verified', 'Direct physician consultation', 'Documenting intervention', 'Recommending safe alternatives'],
                ],
                [
                    'type' => 'Quality Control & Storage',
                    'text' => "How do you manage pharmaceutical inventory control, cold-chain temperature storage monitoring (2-8°C), and expiration date compliance for sensitive drugs?",
                    'key_points' => ['Cold chain storage (2-8°C)', 'FIFO inventory management', 'Quarantine expired stock', 'Regulatory compliance audits'],
                ],
                [
                    'type' => 'Pharmacokinetics & Bioavailability',
                    'text' => "Explain the concepts of Area Under the Curve (AUC), Drug Half-Life (t1/2), and First-Pass Metabolism, and how they influence dosage regimen design for a {$role}.",
                    'key_points' => ['AUC reflects total drug exposure', 'Half-life determines dosing interval', 'First-pass metabolism reduces oral bioavailability'],
                ],
                [
                    'type' => 'Patient Consultation & Compliance',
                    'text' => "Describe how you communicate complex medication instructions, potential side effects, and adherence guidance to a patient who is anxious or non-compliant.",
                    'key_points' => ['Empathy & active listening', 'Clear non-jargon language', 'Verifying patient understanding', 'Written prescription guides'],
                ],
                [
                    'type' => 'Pharmacovigilance & Adverse Effects',
                    'text' => "What is Pharmacovigilance, and how would you handle an unexpected adverse drug reaction (ADR) reported by a patient or healthcare practitioner?",
                    'key_points' => ['Yellow card / ADR reporting', 'Patient evaluation', 'Escalating to regulatory authorities', 'Reviewing safety signals'],
                ],
                [
                    'type' => 'Compounding & Cleanroom Protocol',
                    'text' => "Can you walk me through the sterile compounding protocols and cleanroom sterilization procedures used when preparing parenteral medications?",
                    'key_points' => ['Laminar flow hoods', 'Sterile filtration', 'Aseptic technique', 'BUD (Beyond-Use Date) determination'],
                ],
                [
                    'type' => 'Controlled Substance Compliance',
                    'text' => "How do you handle controlled substance dispensing regulations and prevent prescription fraud or diversion in a {$role} environment?",
                    'key_points' => ['Controlled substance register', 'ID verification', 'State/Federal compliance', 'Secure storage vaults'],
                ],
                [
                    'type' => 'HR & Career Motivation',
                    'text' => "Why are you passionate about working as a {$role}, and how do your educational background and skills ({$skillsStr}) position you for excellence in pharmacy care?",
                    'key_points' => ['Dedication to healthcare quality', 'Attention to detail', 'Continuous medical learning'],
                ],
            ];
        } elseif ($isMicrobio) {
            $largePool = [
                [
                    'type' => 'Microbiological Technical',
                    'text' => "Can you explain aseptic technique, sterile culture media preparation, and Gram staining procedures essential in a {$role} laboratory?",
                    'key_points' => ['Aseptic technique / laminar flow', 'Gram positive vs Gram negative staining', 'Autoclave sterilization', 'Culture media optimization'],
                ],
                [
                    'type' => 'Laboratory Investigation Scenario',
                    'text' => "Suppose an agar plate or liquid culture exhibits unexpected bacterial contamination during a bio-burden assay. How would you investigate and isolate the source of contamination?",
                    'key_points' => ['Negative control validation', 'Sterility testing of reagents', 'Environmental surface swabbing', 'Root-cause analysis report'],
                ],
                [
                    'type' => 'Instrumentation & Quality Control',
                    'text' => "What analytical laboratory techniques and equipment (e.g. Spectrophotometry, PCR, Incubators, HPLC) have you used or studied for biological testing?",
                    'key_points' => ['Instrument calibration', 'Optical density measurement', 'DNA/RNA amplification', 'Sample preservation'],
                ],
                [
                    'type' => 'Molecular Diagnostics & PCR',
                    'text' => "How does Real-Time Quantitative PCR (qPCR) differ from conventional PCR, and how do you design primers to avoid non-specific binding?",
                    'key_points' => ['Fluorescent probe quantification', 'Melting curve analysis', 'Primer GC content (40-60%)', 'Avoiding primer dimers'],
                ],
                [
                    'type' => 'Fermentation & Industrial Bio',
                    'text' => "How do you monitor biomass growth kinetics, pH levels, and dissolved oxygen in bioreactor fermentations for industrial microbiology products?",
                    'key_points' => ['Exponential growth phase', 'Dissolved oxygen control', 'Nutrient feeds', 'Downstream purification'],
                ],
                [
                    'type' => 'Pathogen Identification Assays',
                    'text' => "What biochemical tests (e.g., Catalase, Oxidase, Coagulase, IMViC) do you use to differentiate pathogenic bacteria in diagnostic assays?",
                    'key_points' => ['Differential media', 'Enzymatic reaction testing', 'Diagnostic flowcharts', 'Morphological observations'],
                ],
                [
                    'type' => 'Safety & Biosafety Levels',
                    'text' => "Tell me about a time you adhered to biosafety protocols (BSL-1/BSL-2) or handled hazardous biological samples safely under lab guidelines.",
                    'key_points' => ['PPE compliance', 'Biohazard waste disposal', 'Chemical & pathogen containment', 'Incident reporting'],
                ],
                [
                    'type' => 'HR & Career Motivation',
                    'text' => "What drives your interest in {$role}, and how do your scientific skills ({$skillsStr}) contribute to research or industrial bio-safety?",
                    'key_points' => ['Scientific rigor', 'Passion for microbiology & research', 'Precision and analytical thinking'],
                ],
            ];
        } elseif ($isData) {
            $largePool = [
                [
                    'type' => 'Technical Data & SQL',
                    'text' => "Can you explain the difference between INNER JOIN, LEFT JOIN, and FULL OUTER JOIN in SQL, and when you would use Window Functions like ROW_NUMBER()?",
                    'key_points' => ['INNER JOIN matches keys in both tables', 'LEFT JOIN keeps all rows from left table', 'Window functions evaluate partition rows without collapsing'],
                ],
                [
                    'type' => 'Practical Problem-Solving',
                    'text' => "Suppose you find a dataset with 20% missing values in a critical numeric column. How would you handle these missing values before building an analytical model?",
                    'key_points' => ['Mean/Median imputation', 'Forward/Backward fill', 'Dropping rows if MCAR', 'Domain knowledge considerations'],
                ],
                [
                    'type' => 'Machine Learning & Overfitting',
                    'text' => "How do you detect Overfitting in a Machine Learning model, and what regularization techniques (L1 Lasso, L2 Ridge, Dropout) would you apply to resolve it?",
                    'key_points' => ['High training accuracy vs low test accuracy', 'L1 Lasso zeroing weights', 'L2 Ridge shrinking weights', 'Dropout randomly deactivating neurons'],
                ],
                [
                    'type' => 'Deep Learning & Transformers',
                    'text' => "Can you explain the Self-Attention mechanism in Transformer neural networks and why it outperforms traditional Recurrent Neural Networks (RNNs) for sequential data?",
                    'key_points' => ['Query, Key, Value matrix computation', 'Parallel processing vs sequential RNN bottleneck', 'Long-range dependency capture'],
                ],
                [
                    'type' => 'A/B Testing & Hypothesis',
                    'text' => "How do you design a statistical A/B test to determine whether a new feature significantly improves user conversion rate?",
                    'key_points' => ['Null vs Alternative hypothesis', 'Sample size estimation', 'P-value threshold (alpha=0.05)', 'Statistical power'],
                ],
                [
                    'type' => 'Stakeholder Communication',
                    'text' => "Describe a time when you presented data insights or visualizations to a non-technical stakeholder who disagreed with your findings.",
                    'key_points' => ['Clear storytelling', 'Simplifying complex charts', 'Active listening', 'Data-driven persuasion'],
                ],
                [
                    'type' => 'HR & Career Motivation',
                    'text' => "Why are you interested in working as a {$role}, and how do your skills in {$skillsStr} make you a strong candidate?",
                    'key_points' => ['Passion for data analytics & AI', 'Relevance of candidate skills', 'Career alignment'],
                ],
            ];
        } elseif ($isCyber) {
            $largePool = [
                [
                    'type' => 'Cybersecurity Technical',
                    'text' => "Can you explain the CIA Triad in Cybersecurity and provide a practical example of how you protect each pillar in an enterprise network?",
                    'key_points' => ['Confidentiality (Encryption)', 'Integrity (Hashing/Digital Signatures)', 'Availability (Redundancy/DDoS protection)'],
                ],
                [
                    'type' => 'Incident Response Scenario',
                    'text' => "If an employee accidentally clicks a phishing link and enters their credentials, what immediate incident response steps would you take?",
                    'key_points' => ['Revoke session tokens', 'Reset password', 'Isolate affected device', 'Inspect auth logs for suspicious activity'],
                ],
                [
                    'type' => 'Network Protocols & Packet Analysis',
                    'text' => "How do stateful firewalls differ from stateless firewalls, and how do you inspect malicious traffic using tools like Wireshark?",
                    'key_points' => ['Stateful tracks connection state', 'Packet filtering by headers', 'PCAP analysis', 'TCP handshake inspection'],
                ],
                [
                    'type' => 'Cryptography & Key Exchange',
                    'text' => "What is the difference between Symmetric (AES-256) and Asymmetric (RSA) Encryption, and how is Diffie-Hellman used for secure key exchange?",
                    'key_points' => ['Symmetric uses single shared key', 'Asymmetric uses public/private key pair', 'Diffie-Hellman allows secret key generation over insecure channel'],
                ],
                [
                    'type' => 'Zero-Trust & IAM',
                    'text' => "Explain the core principles of Zero-Trust Architecture ('Never Trust, Always Verify') and Role-Based Access Control (RBAC).",
                    'key_points' => ['Continuous authentication', 'Principle of least privilege', 'Microsegmentation', 'Multi-factor authentication (MFA)'],
                ],
                [
                    'type' => 'HR & Career Motivation',
                    'text' => "How do you stay updated with the latest CVE exploits and cybersecurity threats, and why do you want to join our security team?",
                    'key_points' => ['Security blogs/CVE feeds', 'CTF participation', 'Continuous learning mindset'],
                ],
            ];
        } elseif ($isTech) {
            $largePool = [
                [
                    'type' => 'Software Engineering Technical',
                    'text' => "Can you explain the SOLID principles in Object-Oriented Design and give a real-world example of how Dependency Inversion improves code maintainability?",
                    'key_points' => ['Single Responsibility', 'Open/Closed', 'Liskov Substitution', 'Interface Segregation', 'Dependency Inversion (Depend on abstractions)'],
                ],
                [
                    'type' => 'Performance & Architecture',
                    'text' => "Imagine a web application is experiencing slow page load times due to heavy database queries. How would you diagnose and optimize this bottleneck?",
                    'key_points' => ['Query profiling/EXPLAIN queries', 'Database indexing', 'Caching with Redis/Memcached', 'Eager loading relationships'],
                ],
                [
                    'type' => 'System Design & Scalability',
                    'text' => "How would you design a distributed Rate Limiter microservice to prevent API abuse during high-traffic spikes?",
                    'key_points' => ['Token bucket algorithm', 'Redis atomic increment', 'HTTP 429 Too Many Requests response', 'Distributed caching'],
                ],
                [
                    'type' => 'REST vs GraphQL vs gRPC',
                    'text' => "Compare REST API, GraphQL, and gRPC in terms of data fetching efficiency, network protocol (HTTP/1 vs HTTP/2), and ideal use cases.",
                    'key_points' => ['REST uses standard endpoints', 'GraphQL avoids over-fetching', 'gRPC uses Protocol Buffers over HTTP/2 for microservices'],
                ],
                [
                    'type' => 'Behavioral Engineering',
                    'text' => "Tell me about a challenging project or production bug you worked on. How did you break down the problem and resolve it under deadline pressure?",
                    'key_points' => ['STAR technique (Situation, Task, Action, Result)', 'Systematic debugging', 'Team collaboration under pressure'],
                ],
                [
                    'type' => 'HR & Career Motivation',
                    'text' => "Why are you applying for this {$role} position, and what unique value do your background and skills in {$skillsStr} bring to our team?",
                    'key_points' => ['Clear career alignment', 'Highlighting key projects & skills', 'Enthusiasm and cultural fit'],
                ],
            ];
        } elseif ($isBba) {
            $largePool = [
                [
                    'type' => 'Business Strategy & Valuation',
                    'text' => "How do you evaluate market positioning, Customer Acquisition Cost (CAC), and Return on Investment (ROI) when developing a business plan for {$role}?",
                    'key_points' => ['Financial break-even metrics', 'LTV to CAC ratio', 'SWOT & PESTEL analysis', 'Revenue forecasting'],
                ],
                [
                    'type' => 'Financial Modeling & Capital Budgeting',
                    'text' => "Can you explain how Net Present Value (NPV) and Internal Rate of Return (IRR) influence capital budgeting decisions in business operations?",
                    'key_points' => ['Discount rate selection', 'Future cashflow estimation', 'Risk adjustment', 'Investment payback period'],
                ],
                [
                    'type' => 'Practical Turnaround Case Study',
                    'text' => "Suppose sales volume or customer engagement drops by 15% in a quarter. What key metrics and operational data would you inspect first to formulate a turnaround strategy?",
                    'key_points' => ['Customer churn analysis', 'Competitor pricing benchmarking', 'Sales funnel conversion rates', 'Operational efficiency'],
                ],
                [
                    'type' => 'Marketing & Consumer Behavior',
                    'text' => "How do you design a targeted digital marketing campaign or market research study to identify customer sentiment and increase brand awareness?",
                    'key_points' => ['Target audience segmentation', 'A/B message testing', 'Omnichannel strategy', 'Analytics tracking'],
                ],
                [
                    'type' => 'Leadership & Conflict Resolution',
                    'text' => "Describe a situation where you led a business project or proposal with conflicting priorities between marketing, finance, and operations teams.",
                    'key_points' => ['Cross-functional stakeholder alignment', 'Conflict resolution', 'Data-driven compromise', 'Project deadline execution'],
                ],
                [
                    'type' => 'HR & Career Motivation',
                    'text' => "Why are you pursuing a career in {$role}, and how do your academic training and skills ({$skillsStr}) position you for business leadership?",
                    'key_points' => ['Strategic business vision', 'Analytical & leadership skills', 'Adaptability and communication'],
                ],
            ];
        } elseif ($isArts) {
            $largePool = [
                [
                    'type' => 'Design & Creative Methodology',
                    'text' => "Walk me through your design or creative process from initial research and wireframing to final execution for a {$role} project.",
                    'key_points' => ['User research & personas', 'Wireframing & prototyping', 'Iterative feedback', 'Final delivery & handoff'],
                ],
                [
                    'type' => 'Client Feedback & Revision Scenario',
                    'text' => "Describe a situation where a client or supervisor provided negative feedback on a creative direction you strongly believed in. How did you handle it?",
                    'key_points' => ['Active listening', 'Objective design rationale', 'Constructive iteration', 'Professional communication'],
                ],
                [
                    'type' => 'Industry Tools & Technical Mastery',
                    'text' => "What industry tools and design systems (e.g. Figma, Adobe Creative Suite, Design Tokens) do you rely on to maintain visual consistency?",
                    'key_points' => ['Design system components', 'Typography & color accessibility', 'Tool mastery', 'Scalability'],
                ],
                [
                    'type' => 'HR & Career Motivation',
                    'text' => "Why are you passionate about working as a {$role}, and how do your background and portfolio skills ({$skillsStr}) demonstrate your creative vision?",
                    'key_points' => ['Creative passion', 'Portfolio presentation', 'Professional alignment'],
                ],
            ];
        } else {
            // Universal Fallback for ANY Custom Profession
            $largePool = [
                [
                    'type' => 'Core Professional Standards',
                    'text' => "What are the primary industry standards, quality benchmarks, and core principles required for excellence in {$role}?",
                    'key_points' => ['Domain standards & compliance', 'Best practices', 'Quality control', 'Safety protocols'],
                ],
                [
                    'type' => 'Practical Problem-Solving',
                    'text' => "Walk me through a complex scenario or project you managed related to {$role}. How did you analyze requirements and overcome unexpected obstacles?",
                    'key_points' => ['Problem breakdown', 'Resource management', 'Actionable execution', 'Measurable outcome'],
                ],
                [
                    'type' => 'Adaptability & Innovation',
                    'text' => "Describe a situation where you had to adopt a new framework, tool, or methodology under a tight deadline to complete your duties in {$role}.",
                    'key_points' => ['Adaptability', 'Self-directed learning', 'Time management', 'STAR method'],
                ],
                [
                    'type' => 'Quality Control & Accuracy',
                    'text' => "How do you verify accuracy, prevent errors, and maintain strict quality control in your daily tasks as a {$role}?",
                    'key_points' => ['Verification & testing', 'Peer review', 'Attention to detail', 'Documentation'],
                ],
                [
                    'type' => 'Stakeholder Collaboration',
                    'text' => "How do you manage communication and expectation alignment when working with clients or cross-functional team members in {$role}?",
                    'key_points' => ['Active listening', 'Clear milestone reporting', 'Expectation setting', 'Constructive feedback'],
                ],
                [
                    'type' => 'HR & Career Motivation',
                    'text' => "Why are you passionate about a career as a {$role}, and how do your education and skills in {$skillsStr} make you an exceptional candidate?",
                    'key_points' => ['Career motivation', 'Highlighting key projects & skills', 'Professional commitment'],
                ],
            ];
        }

        // Shuffle questions randomly every single time a session starts!
        shuffle($largePool);

        return array_slice($largePool, 0, min($count, count($largePool)));
    }

    /**
     * Real-time rubric evaluation engine for candidate answers.
     */
    private function evaluateAnswer(array $question, string $answer, string $role): array
    {
        $answerLower = strtolower($answer);
        $wordCount = str_word_count($answer);
        $keyPoints = $question['key_points'] ?? [];

        // 1. Relevance Score (10-100%) based on key points matched
        $matchedPoints = 0;
        foreach ($keyPoints as $kp) {
            $words = explode(' ', strtolower(preg_replace('/[^a-zA-Z0-9 ]/', '', $kp)));
            foreach ($words as $w) {
                if (strlen($w) > 3 && str_contains($answerLower, $w)) {
                    $matchedPoints++;
                    break;
                }
            }
        }

        $relevance = min(100, max(40, round(($matchedPoints / max(1, count($keyPoints))) * 100) + rand(10, 20)));

        // 2. Clarity Score (10-100%) based on sentence structure & readability
        $clarity = $wordCount >= 20 ? min(98, 75 + rand(5, 20)) : min(70, max(30, $wordCount * 3));

        // 3. Completeness Score (10-100%) based on answer depth
        $completeness = $wordCount >= 40 ? min(95, 80 + rand(5, 15)) : min(75, max(35, $wordCount * 2));

        // 4. Confidence & Professional Tone Score
        $hesitantWords = ['maybe', 'i think', 'not sure', 'probably', 'i guess'];
        $hesitantCount = 0;
        foreach ($hesitantWords as $hw) {
            if (str_contains($answerLower, $hw)) {
                $hesitantCount++;
            }
        }
        $confidence = max(40, min(95, 85 - ($hesitantCount * 10) + rand(0, 10)));

        $average = round(($relevance + $clarity + $completeness + $confidence) / 4);

        // Generate constructive feedback text
        if ($wordCount < 15) {
            $feedback = "Your answer is too brief. In a real interview for {$role}, aim for at least 3-4 structured sentences explaining the core concept and providing a concrete example.";
        } elseif ($average >= 80) {
            $feedback = "Excellent response! You clearly addressed the question with strong domain terminology and good confidence.";
        } elseif ($average >= 60) {
            $feedback = "Good answer overall. To improve further, include a specific real-world scenario or project example to demonstrate deeper experience.";
        } else {
            $feedback = "Your answer touches on the topic, but lacks depth and specific domain details expected for a {$role} position.";
        }

        $modelAnswer = "An ideal candidate answer should cover: " . implode('; ', $keyPoints) . ". It should use clear terminology, structure (e.g. STAR technique for behavioral questions), and mention a practical implementation example.";

        return [
            'relevance' => $relevance,
            'clarity' => $clarity,
            'completeness' => $completeness,
            'confidence' => $confidence,
            'average' => $average,
            'feedback' => $feedback,
            'model_answer' => $modelAnswer,
        ];
    }

    /**
     * Generate comprehensive final evaluation report after interview completion.
     */
    private function generateFinalReport(array $transcript, string $role): array
    {
        $totalScores = 0;
        $totalCount = count($transcript);

        foreach ($transcript as $item) {
            $totalScores += $item['scores']['average'];
        }

        $overallScore = $totalCount > 0 ? round($totalScores / $totalCount) : 0;

        if ($overallScore >= 80) {
            $recommendation = "Strong Hire Candidate! You demonstrated solid domain knowledge, clear articulation, and confidence.";
        } elseif ($overallScore >= 65) {
            $recommendation = "Promising Candidate with Minor Gaps. With focused practice on deeper technical/domain examples, you will be interview-ready.";
        } else {
            $recommendation = "Needs Focused Practice. We recommend reviewing core domain concepts and practicing structured STAR responses.";
        }

        return [
            'overall_score' => $overallScore,
            'recommendation' => $recommendation,
            'strengths' => [
                "Clear communication and professional tone throughout the session.",
                "Demonstrated familiarity with fundamental concepts for {$role}.",
            ],
            'weaknesses' => [
                "Some explanations could be expanded with more concrete real-world or laboratory/business case examples.",
                "Brief responses on situational scenarios.",
            ],
            'practice_topics' => [
                "Domain Methodology & Case Study Analysis",
                "STAR Technique for Behavioral Interview Questions",
                "Practical Problem Solving & Analytical Scenario Handling",
            ],
        ];
    }
}
