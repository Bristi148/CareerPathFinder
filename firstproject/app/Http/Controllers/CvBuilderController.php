<?php

namespace App\Http\Controllers;

use App\Models\Cv;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class CvBuilderController extends Controller
{
    /**
     * Display the main Convenient CV Builder & Parser interface.
     */
    public function show()
    {
        $userId = Auth::id();
        $user = Auth::user();

        // Retrieve existing logged-in profile data to auto-fill
        $profile = Profile::with(['educations', 'skills', 'workExperiences'])
            ->where('user_id', $userId)
            ->first();

        // Build pre-populated smart defaults from user profile
        $defaults = [
            'full_name' => $user ? $user->name : '',
            'email' => $user ? $user->email : '',
            'links' => 'https://linkedin.com, https://github.com',
            'summary' => $profile && $profile->career_goal ? "Passionate {$profile->career_goal} focused on building impactful solutions and driving innovation." : '',
            'skills' => $profile && $profile->skills ? $profile->skills->pluck('name')->implode(', ') : '',
            'education' => $profile && $profile->educations ? $profile->educations->map(fn($e) => "{$e->degree} at {$e->institution} (GPA: " . ($e->gpa ? number_format($e->gpa, 2) : 'N/A') . ")")->implode("\n") : '',
            'experience' => $profile && $profile->workExperiences ? $profile->workExperiences->map(fn($w) => "{$w->role} at {$w->company}")->implode("\n") : '',
            'projects' => '',
            'certifications' => '',
        ];

        return view('cv-builder.index', compact('defaults', 'profile'));
    }

    /**
     * Parse raw pasted resume text and extract structured fields into form.
     */
    public function parseText(Request $request)
    {
        $request->validate([
            'raw_cv_text' => 'required|string|min:10',
        ]);

        $rawText = $request->input('raw_cv_text');

        // Extract Links / URLs
        preg_match_all('/https?:\/\/[^\s,]+/i', $rawText, $urlMatches);
        $extractedLinks = implode(', ', array_unique($urlMatches[0] ?? []));

        // Extract Emails
        preg_match('/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/i', $rawText, $emailMatch);
        $extractedEmail = $emailMatch[0] ?? Auth::user()->email;

        // Split text lines for keyword extraction
        $lines = array_filter(array_map('trim', explode("\n", $rawText)));

        $skillsFound = [];
        $commonSkillKeywords = ['python', 'java', 'javascript', 'php', 'laravel', 'react', 'node.js', 'sql', 'mysql', 'html', 'css', 'tailwind', 'git', 'c++', 'aws', 'docker'];
        foreach ($commonSkillKeywords as $kw) {
            if (stripos($rawText, $kw) !== false) {
                $skillsFound[] = ucfirst($kw);
            }
        }

        $parsedData = [
            'full_name' => Auth::user()->name,
            'email' => $extractedEmail,
            'links' => $extractedLinks ?: 'https://linkedin.com',
            'summary' => substr($rawText, 0, 250) . '...',
            'skills' => implode(', ', array_unique($skillsFound)),
            'education' => $this->extractSectionText($lines, ['education', 'university', 'bachelor', 'degree', 'gpa']),
            'experience' => $this->extractSectionText($lines, ['experience', 'work', 'intern', 'company', 'role']),
            'projects' => $this->extractSectionText($lines, ['project', 'developed', 'built', 'created']),
            'certifications' => $this->extractSectionText($lines, ['certif', 'course', 'training', 'certificate']),
        ];

        return redirect()->route('cv-builder.show')->with('parsedData', $parsedData)->with('success', 'CV text parsed successfully!');
    }

    /**
     * Store formatted CV into database and generate preview.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'links' => 'nullable|string',
            'summary' => 'required|string',
            'skills' => 'required|string',
            'education' => 'required|string',
            'experience' => 'nullable|string',
            'projects' => 'nullable|string',
            'certifications' => 'nullable|string',
        ]);

        $html = $this->buildAtsHtml($validated);

        Cv::updateOrCreate(
            ['user_id' => Auth::id()],
            [
                'file_url' => 'generated_ats_cv',
                'raw_text' => $html,
            ]
        );

        return redirect()->route('cv-builder.preview')->with('success', 'ATS CV generated successfully!');
    }

    /**
     * Display CV Preview.
     */
    public function preview()
    {
        $cv = Cv::where('user_id', Auth::id())->first();

        if (!$cv || !$cv->raw_text) {
            return redirect()->route('cv-builder.show');
        }

        return view('cv-builder.preview', compact('cv'));
    }

    /**
     * Download CV as PDF.
     */
    public function download()
    {
        $cv = Cv::where('user_id', Auth::id())->firstOrFail();

        $pdf = Pdf::loadView('cv-builder.pdf', compact('cv'))->setPaper('a4', 'portrait');

        return $pdf->download('ATS-Professional-CV.pdf');
    }

    /**
     * Restart / Clear CV builder state.
     */
    public function restart()
    {
        session()->forget('cv_builder');
        return redirect()->route('cv-builder.show');
    }

    /**
     * Helper to assemble clean, ATS-compliant HTML structure.
     */
    private function buildAtsHtml(array $data): string
    {
        $html = '<div class="ats-cv-wrapper" style="font-family: Arial, sans-serif; color: #1e293b; line-height: 1.5; padding: 20px;">';

        // Header Section
        $html .= '<div style="text-align: center; border-b: 2px solid #334155; padding-bottom: 12px; margin-bottom: 16px;">';
        $html .= '<h1 style="font-size: 24px; text-transform: uppercase; margin: 0; color: #0f172a;">' . e($data['full_name']) . '</h1>';
        $html .= '<p style="font-size: 13px; color: #475569; margin: 4px 0 0 0;">';
        $html .= e($data['email']);
        if (!empty($data['links'])) {
            $html .= ' | ' . e($data['links']);
        }
        $html .= '</p>';
        $html .= '</div>';

        // Professional Summary
        if (!empty($data['summary'])) {
            $html .= '<div style="margin-bottom: 16px;">';
            $html .= '<h2 style="font-size: 14px; text-transform: uppercase; border-bottom: 1px solid #cbd5e1; padding-bottom: 4px; margin-bottom: 6px; color: #1e293b;">Professional Summary</h2>';
            $html .= '<p style="font-size: 13px; margin: 0; color: #334155;">' . e($data['summary']) . '</p>';
            $html .= '</div>';
        }

        // Education Section
        if (!empty($data['education'])) {
            $html .= '<div style="margin-bottom: 16px;">';
            $html .= '<h2 style="font-size: 14px; text-transform: uppercase; border-bottom: 1px solid #cbd5e1; padding-bottom: 4px; margin-bottom: 6px; color: #1e293b;">Education</h2>';
            $html .= $this->formatListOrParagraph($data['education']);
            $html .= '</div>';
        }

        // Technical Skills Section
        if (!empty($data['skills'])) {
            $html .= '<div style="margin-bottom: 16px;">';
            $html .= '<h2 style="font-size: 14px; text-transform: uppercase; border-bottom: 1px solid #cbd5e1; padding-bottom: 4px; margin-bottom: 6px; color: #1e293b;">Technical & Core Skills</h2>';
            $skillsList = array_map('trim', explode(',', $data['skills']));
            $html .= '<p style="font-size: 13px; margin: 0; color: #334155;"><strong>Key Skills:</strong> ' . e(implode(', ', $skillsList)) . '</p>';
            $html .= '</div>';
        }

        // Work Experience
        if (!empty($data['experience']) && strtolower(trim($data['experience'])) !== 'none') {
            $html .= '<div style="margin-bottom: 16px;">';
            $html .= '<h2 style="font-size: 14px; text-transform: uppercase; border-bottom: 1px solid #cbd5e1; padding-bottom: 4px; margin-bottom: 6px; color: #1e293b;">Work Experience</h2>';
            $html .= $this->formatListOrParagraph($data['experience']);
            $html .= '</div>';
        }

        // Projects
        if (!empty($data['projects']) && strtolower(trim($data['projects'])) !== 'none') {
            $html .= '<div style="margin-bottom: 16px;">';
            $html .= '<h2 style="font-size: 14px; text-transform: uppercase; border-bottom: 1px solid #cbd5e1; padding-bottom: 4px; margin-bottom: 6px; color: #1e293b;">Key Projects</h2>';
            $html .= $this->formatListOrParagraph($data['projects']);
            $html .= '</div>';
        }

        // Certifications
        if (!empty($data['certifications']) && strtolower(trim($data['certifications'])) !== 'none') {
            $html .= '<div style="margin-bottom: 16px;">';
            $html .= '<h2 style="font-size: 14px; text-transform: uppercase; border-bottom: 1px solid #cbd5e1; padding-bottom: 4px; margin-bottom: 6px; color: #1e293b;">Certifications & Achievements</h2>';
            $html .= $this->formatListOrParagraph($data['certifications']);
            $html .= '</div>';
        }

        $html .= '</div>';

        return $html;
    }

    private function formatListOrParagraph(string $text): string
    {
        $lines = array_filter(array_map('trim', explode("\n", $text)));
        if (count($lines) > 1) {
            $out = '<ul style="margin: 4px 0 0 18px; padding: 0; font-size: 13px; color: #334155;">';
            foreach ($lines as $line) {
                $out .= '<li style="margin-bottom: 4px;">' . e($line) . '</li>';
            }
            $out .= '</ul>';
            return $out;
        }
        return '<p style="font-size: 13px; margin: 0; color: #334155;">' . e($text) . '</p>';
    }

    private function extractSectionText(array $lines, array $keywords): string
    {
        $matched = [];
        foreach ($lines as $line) {
            foreach ($keywords as $kw) {
                if (stripos($line, $kw) !== false) {
                    $matched[] = $line;
                    break;
                }
            }
        }
        return !empty($matched) ? implode("\n", array_slice($matched, 0, 4)) : '';
    }
}
