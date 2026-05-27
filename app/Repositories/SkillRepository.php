<?php

namespace App\Repositories;

use App\Models\Skill;
use App\Models\UserSkill;
use App\Models\Test;
use App\Models\TestAttempt;
use App\Models\Question;
use Carbon\Carbon;

class SkillRepository
{
    public function getAllSkills()
    {
        return Skill::all();
    }

    public function getSkillById($id)
    {
        return Skill::findOrFail($id);
    }

    public function getUserSkills($userId)
    {
        return UserSkill::where('user_id', $userId)->with('skill')->get();
    }

    public function getTestBySkillId($skillId)
    {
        return Test::where('skill_id', $skillId)->first();
    }

    public function getQuestionsByTestId($testId)
    {
        return Question::where('test_id', $testId)->get();
    }

    public function getTestAttemptById($attemptId)
    {
        return TestAttempt::findOrFail($attemptId);
    }

    public function createTestAttempt($userId, $testId)
    {
        return TestAttempt::create([
            'user_id' => $userId,
            'test_id' => $testId,
            'status' => 'started',
            'started_at' => Carbon::now()
        ]);
    }

    public function saveTestAttemptScore($attemptId, $score, $status)
    {
        $attempt = TestAttempt::findOrFail($attemptId);
        $attempt->update([
            'score' => $score,
            'status' => $status,
            'completed_at' => Carbon::now()
        ]);
        return $attempt;
    }

    public function updateUserSkill($userId, $skillId, $score, $trustScore, $riskLevel)
    {
        return UserSkill::updateOrCreate(
            ['user_id' => $userId, 'skill_id' => $skillId],
            [
                'verified_score' => $score,
                'trust_score' => $trustScore,
                'cheating_risk' => $riskLevel,
                'verified_until' => Carbon::now()->addMonths(1), // Verified for 1 month
                'next_retest_date' => Carbon::now()->addWeeks(3) // Remind in 3 weeks
            ]
        );
    }
}
