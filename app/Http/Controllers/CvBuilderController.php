<?php

namespace App\Http\Controllers;

use App\Models\Cv;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Barryvdh\DomPDF\Facade\Pdf;

class CvBuilderController extends Controller
{
    // Expanded to match what makes a CV ATS-friendly: a synthesized summary,
    // categorized skills, bulleted projects, coursework, research interests.
    private array $questions = [
        'links'          => "Let's build an ATS-friendly CV. Any links to show under your name — GitHub, LinkedIn, portfolio? (comma-separated, or 'none')",
        'education'      => "Tell me about your education — institution, degree, CGPA/GPA if you'd like it included, and your year.",
        'skills'         => "List your skills — programming languages, frameworks, tools, anything relevant. Separate with commas.",
        'projects'       => "Tell me about your projects. For each one, give the name, the tools used, and what you built — put each project on its own line if you have more than one.",
        'experience'     => "Tell me about your work experience — company, role, what you did. (Type 'none' if not applicable.)",
        'coursework'     => "Any relevant coursework worth listing? (Type 'none' if not applicable.)",
        'research'       => "Any research interests or focus areas? (Type 'none' if not applicable.)",
        'certifications' => "Any certifications or training programs? Put each on its own line if you have more than one. (Type 'none' if not applicable.)",
        'career_goal'    => "Last question — what's your career goal or the type of role you're aiming for? I'll use this to write your summary.",
    ];

    public function show()
    {
        $state = session('cv_builder', ['answers' => [], 'step' => 0]);
        $keys = array_keys($this->questions);

        // Only trust "all answered" if a CV was actually saved. If not
        // (e.g. an earlier error interrupted generation), reset instead
        // of looping between show/preview forever.
        if ($state['step'] >= count($keys)) {
            $cv = Cv::where('user_id', Auth::id())->first();
            if ($cv && $cv->raw_text) {
                return redirect()->route('cv-builder.preview');
            }
            session()->forget('cv_builder');
            $state = ['answers' => [], 'step' => 0];
        }

        $currentKey = $keys[$state['step']];
        $history = [];
        foreach ($state['answers'] as $key => $answer) {
            $history[] = ['question' => $this->questions[$key], 'answer' => $answer];
        }

        return view('cv-builder.chat', [
            'question' => $this->questions[$currentKey],
            'history' => $history,
            'progress' => $state['step'],
            'total' => count($keys),
        ]);
    }

    public function answer(Request $request)
    {
        $request->validate(['answer' => 'required|string']);

        $state = session('cv_builder', ['answers' => [], 'step' => 0]);
        $keys = array_keys($this->questions);
        $currentKey = $keys[$state['step']];

        $state['answers'][$currentKey] = $request->answer;
        $state['step']++;
        session(['cv_builder' => $state]);

        if ($state['step'] >= count($keys)) {
            $this->generate($state['answers']);
            session()->forget('cv_builder');
            return redirect()->route('cv-builder.preview');
        }

        return redirect()->route('cv-builder.show');
    }

    public function restart()
    {
        session()->forget('cv_builder');
        return redirect()->route('cv-builder.show');
    }

    public function preview()
    {
        $cv = Cv::where('user_id', Auth::id())->first();

        if (!$cv || !$cv->raw_text) {
            return redirect()->route('cv-builder.show');
        }

        return view('cv-builder.preview', compact('cv'));
    }

    public function download()
    {
        $cv = Cv::where('user_id', Auth::id())->firstOrFail();
        $pdf = Pdf::loadView('cv-builder.pdf', compact('cv'));
        return $pdf->download('my-cv.pdf');
    }

    private function generate(array $answers): void
    {
        $html = $this->generateWithOpenAi($answers) ?? $this->generateFallback($answers);

        Cv::updateOrCreate(
            ['user_id' => Auth::id()],
            ['file_url' => 'ai-generated', 'raw_text' => $html]
        );
    }

    private function generateWithOpenAi(array $answers): ?string
    {
        $apiKey = env('OPENAI_API_KEY');
        if (!$apiKey) {
            return null;
        }

        $prompt = "You are an expert ATS (Applicant Tracking System) resume writer. Using the "
            . "candidate's raw answers below, write a polished, ATS-friendly CV as clean HTML.\n\n"
            . "Rules:\n"
            . "- Use only these tags: <h2>, <p>, <ul>, <li>. No tables, no styling, no images.\n"
            . "- Write a 2-3 sentence professional SUMMARY paragraph synthesizing their education, "
            . "  skills, and career goal — do not just repeat the career goal verbatim.\n"
            . "- Group TECHNICAL SKILLS into logical categories (e.g. Programming, Frameworks, "
            . "  Database, Tools) as a bullet list, each bullet like 'Category: item, item, item'.\n"
            . "- List PROJECTS and CERTIFICATIONS as bullet points, one per line, each starting "
            . "  with a strong action verb where possible.\n"
            . "- Section order: Summary, Education, Projects, Technical Skills, Relevant "
            . "  Coursework, Research Interests, Certifications & Training, Work Experience.\n"
            . "- Skip any section entirely if its answer is 'none', empty, or not applicable — "
            . "  do not print an empty heading.\n"
            . "- Do not invent facts that aren't in the answers. Do not include <html>, <head>, "
            . "  or <body> tags — just the section content, starting from a contact-links line "
            . "  as a single <p> if links were given, then the sections.\n\n"
            . "Links: {$answers['links']}\n"
            . "Education: {$answers['education']}\n"
            . "Skills: {$answers['skills']}\n"
            . "Projects: {$answers['projects']}\n"
            . "Work Experience: {$answers['experience']}\n"
            . "Coursework: {$answers['coursework']}\n"
            . "Research Interests: {$answers['research']}\n"
            . "Certifications: {$answers['certifications']}\n"
            . "Career Goal: {$answers['career_goal']}\n";

        try {
            $response = Http::withToken($apiKey)
                ->timeout(30)
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model' => 'gpt-4o-mini',
                    'messages' => [
                        ['role' => 'user', 'content' => $prompt],
                    ],
                ]);

            if ($response->successful()) {
                return $response->json('choices.0.message.content');
            }
        } catch (\Exception $e) {
            // Falls through to the non-AI fallback below
        }

        return null;
    }

    // Non-AI fallback: assembles the raw answers into clean, ATS-friendly
    // HTML with bullet points. No AI-written summary or skill grouping
    // (that needs real judgment), but still a complete, working CV.
    private function generateFallback(array $answers): string
    {
        $html = '';

        if ($this->hasContent($answers['links'])) {
            $html .= "<p>" . e($answers['links']) . "</p>";
        }

        $html .= "<h2>Summary</h2><p>" . e($answers['career_goal']) . "</p>";
        $html .= "<h2>Education</h2><p>" . e($answers['education']) . "</p>";

        if ($this->hasContent($answers['projects'])) {
            $html .= "<h2>Projects</h2>" . $this->toBullets($answers['projects']);
        }

        $html .= "<h2>Technical Skills</h2>" . $this->toBullets($answers['skills'], ',');

        if ($this->hasContent($answers['coursework'])) {
            $html .= "<h2>Relevant Coursework</h2><p>" . e($answers['coursework']) . "</p>";
        }

        if ($this->hasContent($answers['research'])) {
            $html .= "<h2>Research Interests</h2><p>" . e($answers['research']) . "</p>";
        }

        if ($this->hasContent($answers['certifications'])) {
            $html .= "<h2>Certifications &amp; Training</h2>" . $this->toBullets($answers['certifications']);
        }

        if ($this->hasContent($answers['experience'])) {
            $html .= "<h2>Work Experience</h2><p>" . e($answers['experience']) . "</p>";
        }

        return $html;
    }

    // Treats "none"/"n/a"/blank answers as empty, so those sections get skipped
    private function hasContent(string $text): bool
    {
        $normalized = strtolower(trim($text));
        return !in_array($normalized, ['', 'none', 'n/a', 'na']);
    }

    // Splits a text blob into a bullet list, preferring newlines, then
    // falling back to the given delimiter (e.g. commas for a skills list)
    private function toBullets(string $text, string $delimiter = "\n"): string
    {
        $parts = str_contains($text, "\n")
            ? explode("\n", $text)
            : explode($delimiter, $text);

        $items = array_filter(array_map('trim', $parts));

        if (empty($items)) {
            return '<p>' . e($text) . '</p>';
        }

        $html = '<ul>';
        foreach ($items as $item) {
            $html .= '<li>' . e($item) . '</li>';
        }
        $html .= '</ul>';

        return $html;
    }
}
