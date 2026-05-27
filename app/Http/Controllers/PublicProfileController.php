<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserSkill;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class PublicProfileController extends Controller
{
    public function show($id)
    {
        $user = User::with(['userSkills.skill', 'badges', 'activityLogs'])->findOrFail($id);
        
        // Calculate average Trust Rating
        $skillsCount = $user->userSkills->count();
        $averageTrustScore = $skillsCount > 0 ? round($user->userSkills->avg('trust_score')) : 50;

        return view('front.profile.public', compact('user', 'averageTrustScore'));
    }
}
