<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\SkillRepository;
use App\Services\ProctoringService;
use App\Models\TestAttempt;
use App\Models\UserSkill;
use App\Models\ActivityLog;
use App\Models\Badge;
use App\Services\AIService;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SkillTestController extends Controller
{
    protected $skillRepository;
    protected $proctoringService;
    protected $aiService;

    public function __construct(SkillRepository $skillRepository, ProctoringService $proctoringService, AIService $aiService)
    {
        $this->skillRepository = $skillRepository;
        $this->proctoringService = $proctoringService;
        $this->aiService = $aiService;
    }

    public function index()
    {
        $skills = $this->skillRepository->getAllSkills();
        $userSkills = $this->skillRepository->getUserSkills(Auth::id());
        
        return view('front.skill_test.index', compact('skills', 'userSkills'));
    }

    public function startTest($testId)
    {
        $userId = Auth::id();
        $test = \App\Models\Test::with('questions')->findOrFail($testId);
        
        // Start a new proctored attempt
        $attempt = TestAttempt::create([
            'user_id' => $userId,
            'test_id' => $testId,
            'status' => 'started',
            'started_at' => Carbon::now()
        ]);

        return view('front.skill_test.playground', compact('test', 'attempt'));
    }

    public function logViolation(Request $request)
    {
        $request->validate([
            'attempt_id' => 'required|exists:test_attempts,id',
            'event_type' => 'required|string',
            'details' => 'nullable|string'
        ]);

        $log = $this->proctoringService->logViolation(
            $request->attempt_id,
            $request->event_type,
            $request->details
        );

        // Analyze current cheating risk in real-time
        $riskReport = $this->proctoringService->analyzeRisk($request->attempt_id);

        return response()->json([
            'success' => true,
            'violation_logged' => true,
            'risk_level' => $riskReport['risk_level'],
            'risk_score' => $riskReport['risk_score']
        ]);
    }

    public function submitTest(Request $request, $attemptId)
    {
        $attempt = TestAttempt::with('test.questions')->findOrFail($attemptId);
        $questions = $attempt->test->questions;
        $correctAnswers = 0;
        $totalQuestions = $questions->count();

        // Grade submissions
        foreach ($questions as $q) {
            $submittedAnswer = $request->input('question_' . $q->id);
            if ($submittedAnswer === $q->correct_option) {
                $correctAnswers++;
            }
        }

        $percentageScore = $totalQuestions > 0 ? round(($correctAnswers / $totalQuestions) * 100) : 0;

        // Perform final proctoring risk analysis
        $riskReport = $this->proctoringService->analyzeRisk($attemptId);
        
        $status = 'completed';
        if ($percentageScore < $attempt->test->passing_score) {
            $status = 'failed';
        }
        if ($riskReport['risk_level'] === 'High') {
            $status = 'flagged';
        }

        // Save Attempt results
        $attempt->update([
            'score' => $percentageScore,
            'status' => $status,
            'completed_at' => Carbon::now()
        ]);

        if ($status === 'completed') {
            // Calculate Trust Score based on proctoring logs (High cheating risk decreases trust)
            $baseTrustScore = max(10, min(100, 100 - ($riskReport['risk_score'])));

            // 1. Next-Gen Feature: Cognitive Explanation Verification Check
            $explanation = $request->input('cognitive_explanation', '');
            $cognitiveReport = $this->aiService->verifyCognitiveExplanation($explanation, $attempt->test->skill->name);

            // Deduct trust points if the cognitive check fails
            $trustScore = $baseTrustScore;
            $cognitiveResultText = "";
            if (!$cognitiveReport['passed']) {
                $trustScore = max(10, $baseTrustScore - 20);
                $cognitiveResultText = " (Cognitive check failed: " . $cognitiveReport['details'] . ")";
            } else {
                $cognitiveResultText = " (Cognitive check passed successfully)";
            }

            // Update user skill verification status
            UserSkill::updateOrCreate(
                [
                    'user_id' => Auth::id(),
                    'skill_id' => $attempt->test->skill_id
                ],
                [
                    'verified_score' => $percentageScore,
                    'trust_score' => $trustScore,
                    'cheating_risk' => $riskReport['risk_level'],
                    'verified_until' => Carbon::now()->addMonth(),
                    'next_retest_date' => Carbon::now()->addWeeks(3)
                ]
            );

            // Log activity with comprehensive outcomes
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action_text' => "Successfully passed the proctored test for " . $attempt->test->skill->name . " with a score of " . $percentageScore . "%" . $cognitiveResultText,
                'type' => 'skill_verified'
            ]);

            // Award Gamification Badges
            $badge = Badge::where('name', 'Certified Professional')->first();
            if ($badge) {
                Auth::user()->badges()->syncWithoutDetaching([$badge->id]);
            }
        }

        return redirect()->route('account.skills')->with('success', 'Test completed. Your verified score, proctoring status, and cognitive validation report have been updated!');
    }
}
