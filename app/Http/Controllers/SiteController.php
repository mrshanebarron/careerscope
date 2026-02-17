<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SiteController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function assess()
    {
        $questions = self::getQuestions();
        return view('assess', compact('questions'));
    }

    public function submitAssessment(Request $request)
    {
        $questions = self::getQuestions();
        $rules = [];
        foreach ($questions as $i => $q) {
            $rules["q{$i}"] = 'required|integer|min:1|max:' . count($q['options']);
        }
        $validated = $request->validate($rules);

        // Score calculation
        $answers = [];
        $categoryScores = [];
        foreach ($questions as $i => $q) {
            $answer = (int) $validated["q{$i}"];
            $maxScore = count($q['options']);
            $normalized = ($answer / $maxScore) * 100;
            $answers[$i] = $answer;
            $categoryScores[$q['category']][] = $normalized;
        }

        // Average per category
        $breakdown = [];
        foreach ($categoryScores as $cat => $scores) {
            $breakdown[$cat] = round(array_sum($scores) / count($scores));
        }

        $totalScore = round(array_sum(array_map(fn($s) => array_sum($s) / count($s), $categoryScores)) / count($categoryScores));

        // Risk status
        $riskStatus = match (true) {
            $totalScore >= 70 => 'safe',
            $totalScore >= 40 => 'needs_improvement',
            default => 'high_risk',
        };

        // Generate suggestions based on weakest areas
        $suggestions = self::generateSuggestions($breakdown, $riskStatus);
        $actionPlan = self::generateActionPlan($breakdown);
        $gapAnalysis = self::generateGapAnalysis($breakdown);

        $token = Str::random(32);
        $assessment = Assessment::create([
            'session_token' => $token,
            'answers' => $answers,
            'score' => $totalScore,
            'risk_status' => $riskStatus,
            'suggestions' => $suggestions,
            'breakdown' => $breakdown,
            'action_plan' => $actionPlan,
            'gap_analysis' => $gapAnalysis,
        ]);

        return redirect()->route('results', $token);
    }

    public function results(string $token)
    {
        $assessment = Assessment::where('session_token', $token)->firstOrFail();
        return view('results', compact('assessment'));
    }

    public function pricing()
    {
        $plans = Plan::orderBy('sort_order')->get();
        return view('pricing', compact('plans'));
    }

    public function dashboard()
    {
        // Demo dashboard — shows what premium users would see
        $assessment = Assessment::latest()->first();
        if (!$assessment) {
            return redirect()->route('assess');
        }
        return view('dashboard', compact('assessment'));
    }

    public function premiumReport(string $token)
    {
        $assessment = Assessment::where('session_token', $token)->firstOrFail();
        return view('premium-report', compact('assessment'));
    }

    // --- Assessment Engine ---

    public static function getQuestions(): array
    {
        return [
            [
                'category' => 'Resume & CV',
                'question' => 'How recently have you updated your resume/CV?',
                'options' => ['Over 2 years ago', '6-24 months ago', '1-6 months ago', 'Within the last month'],
            ],
            [
                'category' => 'Resume & CV',
                'question' => 'Does your resume include measurable achievements (numbers, percentages, results)?',
                'options' => ['No achievements listed', 'A few vague mentions', 'Some quantified results', 'Strong metrics throughout'],
            ],
            [
                'category' => 'Online Presence',
                'question' => 'How complete is your LinkedIn profile?',
                'options' => ['No LinkedIn profile', 'Basic profile, incomplete', 'Mostly complete', 'Fully optimized with recommendations'],
            ],
            [
                'category' => 'Online Presence',
                'question' => 'Do you have a professional portfolio or personal website?',
                'options' => ['No online presence', 'Outdated portfolio', 'Basic portfolio exists', 'Professional, up-to-date portfolio'],
            ],
            [
                'category' => 'Skills & Development',
                'question' => 'How often do you invest in learning new skills relevant to your field?',
                'options' => ['Rarely or never', 'Once a year', 'Every few months', 'Continuously learning'],
            ],
            [
                'category' => 'Skills & Development',
                'question' => 'Do you hold any industry-recognized certifications?',
                'options' => ['None', 'Expired certifications', '1-2 current certifications', '3+ current certifications'],
            ],
            [
                'category' => 'Job Search Strategy',
                'question' => 'How would you describe your job search approach?',
                'options' => ['No active strategy', 'Occasionally browsing job boards', 'Regularly applying with some targeting', 'Strategic, targeted applications with networking'],
            ],
            [
                'category' => 'Job Search Strategy',
                'question' => 'How many tailored applications do you submit per week?',
                'options' => ['0 — not actively applying', '1-2 generic applications', '3-5 somewhat tailored', '5+ highly tailored applications'],
            ],
            [
                'category' => 'Networking',
                'question' => 'How active is your professional network?',
                'options' => ['No professional network', 'Have connections but rarely engage', 'Occasionally attend events or engage online', 'Actively networking, attending events, contributing'],
            ],
            [
                'category' => 'Networking',
                'question' => 'Have you reached out to anyone in your target industry in the last month?',
                'options' => ['No outreach at all', 'Thought about it', 'Sent a few messages', 'Multiple meaningful conversations'],
            ],
            [
                'category' => 'Interview Readiness',
                'question' => 'How prepared are you for behavioral interview questions?',
                'options' => ['Not prepared at all', 'Know some common questions', 'Practiced several answers', 'Have structured STAR responses ready'],
            ],
            [
                'category' => 'Interview Readiness',
                'question' => 'Can you clearly articulate your value proposition in 30 seconds?',
                'options' => ['No elevator pitch', 'Vague idea of what to say', 'Decent pitch but not polished', 'Clear, compelling, practiced pitch'],
            ],
        ];
    }

    private static function generateSuggestions(array $breakdown, string $risk): array
    {
        $suggestions = [];
        $sorted = $breakdown;
        asort($sorted);

        foreach (array_slice($sorted, 0, 3, true) as $category => $score) {
            $suggestions[] = match ($category) {
                'Resume & CV' => $score < 50
                    ? 'Your resume needs significant attention. Add quantified achievements and update it with your most recent experience.'
                    : 'Consider having your resume professionally reviewed to maximize impact with hiring managers.',
                'Online Presence' => $score < 50
                    ? 'Build your online presence immediately. Complete your LinkedIn profile and consider creating a simple portfolio site.'
                    : 'Strengthen your LinkedIn with recommendations and regularly share industry content to increase visibility.',
                'Skills & Development' => $score < 50
                    ? 'Invest in skill development now. Identify the top 3 certifications in your field and start with one.'
                    : 'You have a foundation — now focus on trending skills in your industry to stay competitive.',
                'Job Search Strategy' => $score < 50
                    ? 'Move from passive browsing to active, targeted job searching. Quality applications beat quantity every time.'
                    : 'Refine your targeting. Research companies you want to work for and tailor each application specifically.',
                'Networking' => $score < 50
                    ? 'Start building your network today. Join 2-3 industry groups and commit to one conversation per week.'
                    : 'Deepen existing connections. Offer value before asking for favors — share articles, make introductions.',
                'Interview Readiness' => $score < 50
                    ? 'Practice is critical. Prepare STAR-format answers for the 10 most common behavioral questions in your field.'
                    : 'You are getting there — now practice with a friend or coach to refine delivery and confidence.',
                default => 'Continue improving in all areas of your career readiness.',
            };
        }

        return $suggestions;
    }

    private static function generateActionPlan(array $breakdown): array
    {
        $plan = [];
        $week = 1;
        $sorted = $breakdown;
        asort($sorted);

        foreach ($sorted as $category => $score) {
            $actions = match ($category) {
                'Resume & CV' => ['Update resume with last 2 years of experience', 'Add 3-5 quantified achievements per role', 'Get feedback from 2 trusted colleagues'],
                'Online Presence' => ['Complete LinkedIn profile to 100%', 'Request 3 LinkedIn recommendations', 'Create or update portfolio website'],
                'Skills & Development' => ['Identify top 3 in-demand skills for your role', 'Enroll in one certification program', 'Complete 2 relevant online courses'],
                'Job Search Strategy' => ['Define your target role, industry, and companies', 'Set up job alerts on 3 platforms', 'Submit 5 tailored applications this week'],
                'Networking' => ['Join 2 industry-specific groups or communities', 'Reach out to 5 professionals in your target area', 'Attend one networking event (virtual or in-person)'],
                'Interview Readiness' => ['Prepare STAR responses for 10 common questions', 'Record yourself answering and review', 'Schedule a mock interview with a mentor'],
                default => ['Continue building on your strengths'],
            };

            $plan[] = [
                'week' => "Week {$week}-" . ($week + 1),
                'category' => $category,
                'score' => $score,
                'actions' => $actions,
            ];
            $week += 2;
        }

        return $plan;
    }

    private static function generateGapAnalysis(array $breakdown): array
    {
        $gaps = [];
        foreach ($breakdown as $category => $score) {
            $gap = 100 - $score;
            $priority = match (true) {
                $gap >= 60 => 'critical',
                $gap >= 30 => 'moderate',
                default => 'minor',
            };

            $gaps[] = [
                'category' => $category,
                'current_score' => $score,
                'target_score' => 100,
                'gap' => $gap,
                'priority' => $priority,
            ];
        }

        usort($gaps, fn($a, $b) => $b['gap'] <=> $a['gap']);
        return $gaps;
    }
}
