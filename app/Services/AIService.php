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
    public function analyzeMockInterview($answers, $type = 'Technical')
    {
        $cleanType = trim(strtolower($type));
        $totalWordCount = 0;
        $keywordMatchCount = 0;
        
        // Define relevant semantic grading keywords
        $techKeywords = [
            'interface', 'implement', 'inheritance', 'extend', 'class', 'contract',
            'index', 'btree', 'query', 'write', 'overhead', 'insert', 'read',
            'event loop', 'asynchronous', 'non-blocking', 'thread', 'queue', 'callback', 'stack', 'io'
        ];
        
        $hrKeywords = [
            'negotiate', 'listen', 'stakeholder', 'solution', 'agree', 'perspective', 'calm',
            'fail', 'learn', 'pivot', 'responsibility', 'improve', 'reflect', 'growth',
            'culture', 'team', 'align', 'expertise', 'grow', 'contribute', 'values'
        ];
        
        $targetKeywords = ($cleanType === 'hr') ? $hrKeywords : $techKeywords;
        
        foreach ($answers as $ans) {
            if (empty($ans)) continue;
            
            $cleanAns = strtolower($ans);
            $totalWordCount += str_word_count($cleanAns);
            
            foreach ($targetKeywords as $kw) {
                if (stripos($cleanAns, $kw) !== false) {
                    $keywordMatchCount++;
                }
            }
        }
        
        // Handle fallback for completely empty or extremely short inputs
        if ($totalWordCount < 10) {
            return [
                'technical_score' => 15,
                'communication_score' => 20,
                'confidence_score' => 15,
                'feedback' => 'Interview evaluation suspended. Your responses were extremely brief or empty. Please explain each topic in detail (minimum 30-50 words per question) to receive standard grading.'
            ];
        }

        // Advanced dynamic score formulation
        $techBase = ($cleanType === 'hr') ? 70 : 50; // HR base is communication, Technical base is conceptual accuracy
        $technicalScore = min(98, max(30, round($techBase + ($keywordMatchCount * 4) + min(15, $totalWordCount / 40))));
        
        $commBase = ($cleanType === 'hr') ? 60 : 55;
        $communicationScore = min(98, max(40, round($commBase + min(25, $totalWordCount / 20) + ($keywordMatchCount * 1.5))));
        
        $confidenceScore = min(95, max(50, round(65 + min(15, $totalWordCount / 30) + ($cleanType === 'hr' ? 10 : 0))));

        // Generate tailored dynamic contextual AI advice
        if ($cleanType === 'hr') {
            if ($technicalScore >= 80) {
                $feedback = "Outstanding behavioral showing! You structure answers effectively utilizing STAR methods (Situation, Task, Action, Result), showcasing healthy stakeholder resolution and personal reflection.";
            } else {
                $feedback = "Your HR responses are solid but need more structure. Focus on articulating distinct professional conflicts and detailing your concrete lessons and growth from failures.";
            }
        } else {
            if ($technicalScore >= 80) {
                $feedback = "Excellent technical depth! Your explanations of object contracts, index architectures, and async multi-threaded systems show superb structural knowledge.";
            } else {
                $feedback = "Your technical answers lack domain concepts. Be sure to explain core details like event loops, query writing indexing trade-offs, and encapsulation paradigms in your next session.";
            }
        }

        return [
            'technical_score' => $technicalScore,
            'communication_score' => $communicationScore,
            'confidence_score' => $confidenceScore,
            'feedback' => $feedback
        ];
    }

    /**
     * Verify the cognitive verbal/written explanation provided during proctor tests.
     */
    public function verifyCognitiveExplanation($explanation, $skillName)
    {
        $cleanText = trim(strtolower($explanation));
        $wordCount = str_word_count($cleanText);

        // Fail-safe: empty or extremely short explanations (cheating/skip patterns)
        if ($wordCount < 6 || strlen($cleanText) < 25) {
            return [
                'passed' => false,
                'score' => 20,
                'details' => 'Explanation too short or low content density. High probability of skipping or lack of conceptual knowledge.'
            ];
        }

        // Flag gibberish or obvious bypass attempts
        $cheatingPhrases = ['skip', 'test', 'abcde', 'lorem ipsum', 'dummy text', 'none of', 'i dont know', 'nothing', 'asdf'];
        foreach ($cheatingPhrases as $phrase) {
            if ($cleanText === $phrase || stripos($cleanText, $phrase) !== false) {
                return [
                    'passed' => false,
                    'score' => 10,
                    'details' => 'Gibberish or bypass pattern detected. High security risk.'
                ];
            }
        }

        // Analyze matching skill keyword relevance to prove genuine knowledge
        $keywords = [];
        if (stripos($skillName, 'JavaScript') !== false || stripos($skillName, 'JS') !== false) {
            $keywords = ['scope', 'let', 'const', 'variable', 'function', 'object', 'array', 'callback', 'promise', 'async', 'method', 'event', 'string', 'value'];
        } elseif (stripos($skillName, 'Laravel') !== false || stripos($skillName, 'PHP') !== false) {
            $keywords = ['mvc', 'route', 'controller', 'model', 'eloquent', 'migration', 'database', 'view', 'request', 'orm', 'framework', 'server', 'class'];
        } else {
            $keywords = ['programming', 'code', 'syntax', 'variables', 'functions', 'logic', 'development', 'system'];
        }

        $matchedKeywords = 0;
        foreach ($keywords as $kw) {
            if (stripos($cleanText, $kw) !== false) {
                $matchedKeywords++;
            }
        }

        // Must match at least 1-2 domain-specific concepts to pass cognitive validation
        if ($matchedKeywords === 0) {
            return [
                'passed' => false,
                'score' => 40,
                'details' => 'Generic explanation lacks domain-specific technical concepts. Possible copy-paste bypass.'
            ];
        }

        return [
            'passed' => true,
            'score' => min(100, 70 + ($matchedKeywords * 10)),
            'details' => 'Cognitive check passed. Explanation contains technical keyword density consistent with the certified technology.'
        ];
    }
}
