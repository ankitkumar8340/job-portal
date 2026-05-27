<?php

namespace App\Services;

class AIService
{
    /**
     * Analyze a resume against job specifications.
     */
    public function matchResumeToJob($resumeSkills, $jobKeywords)
    {
        if (empty($resumeSkills) || empty($jobKeywords)) {
            return [
                'score' => 50,
                'matching_skills' => [],
                'missing_skills' => $jobKeywords ? array_slice($jobKeywords, 0, 3) : ['General Skills'],
                'feedback' => 'Incomplete resume or job description details.'
            ];
        }

        $matchCount = 0;
        $matching = [];
        $missing = [];

        foreach ($jobKeywords as $keyword) {
            $found = false;
            foreach ($resumeSkills as $skill) {
                if (stripos($skill, $keyword) !== false || stripos($keyword, $skill) !== false) {
                    $found = true;
                    $matching[] = $keyword;
                    break;
                }
            }
            if (!$found) {
                $missing[] = $keyword;
            }
        }

        $totalKeywords = count($jobKeywords);
        $score = $totalKeywords > 0 ? round((count($matching) / $totalKeywords) * 100) : 50;

        // Ensure score bounds
        $score = max(10, min(98, $score));

        return [
            'score' => $score,
            'matching_skills' => array_unique($matching),
            'missing_skills' => array_unique($missing),
            'feedback' => $score >= 80 ? 'Excellent match! Strong skills alignment.' : ($score >= 60 ? 'Good match, but consider adding missing skills.' : 'Low skills alignment. Consider updating your resume.')
        ];
    }

    /**
     * Generate an AI Career Roadmap based on currently verified skills and target industry.
     */
    public function generateRoadmap($currentSkills, $targetRole = 'Full-Stack Developer')
    {
        $roadmap = [
            'role' => $targetRole,
            'steps' => [],
            'learning_resources' => []
        ];

        if ($targetRole === 'Full-Stack Developer') {
            $roadmap['steps'] = [
                ['title' => 'Master Core Frontend', 'description' => 'Ensure robust knowledge of HTML, CSS, JavaScript, and framework paradigms.', 'duration' => '2-3 weeks'],
                ['title' => 'Backend Frameworks', 'description' => 'Gain hands-on proficiency in Laravel, PHP, and basic MVC architectures.', 'duration' => '3-4 weeks'],
                ['title' => 'Database Optimization', 'description' => 'Understand proper SQL indexing, SQLite, and MySQL normalization strategies.', 'duration' => '1-2 weeks'],
                ['title' => 'Advanced Deployment', 'description' => 'Acquire containerization skills with Docker and deployment pipelines.', 'duration' => '2 weeks']
            ];
            $roadmap['learning_resources'] = [
                ['name' => 'Laravel Documentation & Laracasts', 'url' => 'https://laracasts.com'],
                ['name' => 'MDN Web Docs - JavaScript Guide', 'url' => 'https://developer.mozilla.org']
            ];
        } else {
            $roadmap['steps'] = [
                ['title' => 'Build Basic Knowledge', 'description' => 'Learn the syntax and core algorithms of ' . $targetRole . '.', 'duration' => '3 weeks'],
                ['title' => 'Apply to Real-World Systems', 'description' => 'Build simple, end-to-end sandbox programs demonstrating your skills.', 'duration' => '4 weeks']
            ];
            $roadmap['learning_resources'] = [
                ['name' => 'FreeCodeCamp Tutorials', 'url' => 'https://freecodecamp.org']
            ];
        }

        return $roadmap;
    }

    /**
     * Simulate AI feedback for Mock HR or Technical Interviews.
     */
    public function analyzeMockInterview($answers)
    {
        // Simple evaluation logic for mockup
        $wordCount = 0;
        foreach ($answers as $ans) {
            $wordCount += str_word_count($ans);
        }

        $technicalScore = min(95, max(60, round($wordCount / 10 + 50)));
        $communicationScore = min(98, max(65, round($wordCount / 15 + 60)));
        $confidenceScore = min(95, max(70, round($wordCount / 20 + 65)));

        return [
            'technical_score' => $technicalScore,
            'communication_score' => $communicationScore,
            'confidence_score' => $confidenceScore,
            'feedback' => 'Your responses show a solid foundation. Focus on using specific structural frameworks (like the STAR method) and keep answers structured to enhance your scores.'
        ];
    }
}
