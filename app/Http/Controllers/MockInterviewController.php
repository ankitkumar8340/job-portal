<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AIService;
use App\Models\Interview;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class MockInterviewController extends Controller
{
    protected $aiService;

    public function __construct(AIService $aiService)
    {
        $this->aiService = $aiService;
    }

    public function index()
    {
        $interviews = Interview::where('applicant_id', Auth::id())
            ->where('type', 'AI_Mock')
            ->orderBy('created_at', 'desc')
            ->get();
        return view('front.interview.mock_index', compact('interviews'));
    }

    public function startInterview(Request $request)
    {
        $type = $request->input('interview_type', 'Technical'); // Technical or HR
        $title = $type . " AI Simulator Session";

        $questions = [];
        if ($type === 'Technical') {
            $questions = [
                "Explain the difference between interface-based programming and implementation inheritance. Provide examples.",
                "How do index structures (like B-Trees) optimize query speeds in relational databases, and what are their write overheads?",
                "What is the Event Loop in single-threaded environments like Node.js, and how does it manage asynchronous non-blocking I/O?"
            ];
        } else {
            $questions = [
                "Describe a situation where you had a conflicting opinion with a senior stakeholder. How did you negotiate a solution?",
                "Tell me about a project that failed despite your best efforts. What did you learn and how did you pivot?",
                "Why are you looking to join our team, and how does your expertise align with our engineering culture?"
            ];
        }

        return view('front.interview.playground', compact('questions', 'type', 'title'));
    }

    public function submitAnswers(Request $request)
    {
        $answers = [
            $request->input('answer_0'),
            $request->input('answer_1'),
            $request->input('answer_2')
        ];

        // Evaluate submitted answers with the AI Service
        $type = $request->input('type', 'Technical');
        $evaluation = $this->aiService->analyzeMockInterview($answers, $type);

        // Save Mock Interview session details in database
        Interview::create([
            'applicant_id' => Auth::id(),
            'title' => $request->input('title', 'AI Mock Interview'),
            'type' => 'AI_Mock',
            'scheduled_at' => Carbon::now(),
            'duration_minutes' => 15,
            'status' => 'completed',
            'technical_score' => $evaluation['technical_score'],
            'communication_score' => $evaluation['communication_score'],
            'feedback' => $evaluation['feedback']
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action_text' => "Completed an AI mock interview session with Technical: " . $evaluation['technical_score'] . "% and Communication: " . $evaluation['communication_score'] . "%",
            'type' => 'skill_verified'
        ]);

        return redirect()->route('mock-interviews.index')->with('success', 'Your AI mock interview has been processed and rated! Review feedback details below.');
    }
}
