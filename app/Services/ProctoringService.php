<?php

namespace App\Services;

use App\Models\ProctoringLog;
use App\Models\TestAttempt;
use App\Models\FraudReport;

class ProctoringService
{
    public function logViolation($attemptId, $eventType, $details = null)
    {
        return ProctoringLog::create([
            'test_attempt_id' => $attemptId,
            'event_type' => $eventType,
            'details' => $details
        ]);
    }

    public function analyzeRisk($attemptId)
    {
        $attempt = TestAttempt::with('proctoringLogs')->findOrFail($attemptId);
        $logs = $attempt->proctoringLogs;
        
        $tabSwitches = $logs->where('event_type', 'tab_switch')->count();
        $fullscreenExits = $logs->where('event_type', 'fullscreen_exit')->count();
        $cameraDisabled = $logs->where('event_type', 'camera_disabled')->count();
        $noFaceDetected = $logs->where('event_type', 'face_not_detected')->count();
        $multipleFaces = $logs->where('event_type', 'multiple_faces')->count();

        // Calculate cheating risk score
        $riskScore = ($tabSwitches * 15) + ($fullscreenExits * 25) + ($cameraDisabled * 40) + ($noFaceDetected * 10) + ($multipleFaces * 35);

        if ($riskScore >= 70) {
            $riskLevel = 'High';
        } elseif ($riskScore >= 30) {
            $riskLevel = 'Medium';
        } else {
            $riskLevel = 'Low';
        }

        // If risk is high, auto-flag the attempt and create a fraud report
        if ($riskLevel === 'High') {
            $attempt->update(['status' => 'flagged']);
            
            FraudReport::updateOrCreate(
                [
                    'user_id' => $attempt->user_id,
                    'type' => 'Cheating'
                ],
                [
                    'details' => "Automated flag for high-risk proctoring violations in test. Tab switches: {$tabSwitches}, Fullscreen exits: {$fullscreenExits}, Disables: {$cameraDisabled}.",
                    'risk_level' => 'High',
                    'status' => 'open'
                ]
            );
        }

        return [
            'risk_score' => $riskScore,
            'risk_level' => $riskLevel,
            'tab_switches' => $tabSwitches,
            'fullscreen_exits' => $fullscreenExits,
            'camera_disabled' => $cameraDisabled,
            'multiple_faces' => $multipleFaces
        ];
    }
}
