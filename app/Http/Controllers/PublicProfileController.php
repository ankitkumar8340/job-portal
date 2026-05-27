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

    public function showCredential($id, $skillId)
    {
        $userSkill = UserSkill::with(['user', 'skill'])
            ->where('user_id', $id)
            ->where('skill_id', $skillId)
            ->firstOrFail();

        $payload = [
            '@context' => [
                'https://www.w3.org/2018/credentials/v1',
                'https://schema.org'
            ],
            'type' => ['VerifiableCredential', 'VerifiedSkillBadge'],
            'issuer' => url('/'),
            'issuanceDate' => $userSkill->created_at->toIso8601String(),
            'credentialSubject' => [
                'id' => url("/u/{$userSkill->user_id}"),
                'name' => $userSkill->user->name,
                'skillName' => $userSkill->skill->name,
                'verifiedScore' => $userSkill->verified_score . '%',
                'trustRating' => $userSkill->trust_score . '%',
                'cheatingRiskLevel' => $userSkill->cheating_risk,
                'verificationExpires' => $userSkill->verified_until ? $userSkill->verified_until->toIso8601String() : null
            ]
        ];

        // Generate portable cryptographic proof signature
        $canonicalJson = json_encode($payload['credentialSubject']);
        $proofSignature = hash_hmac('sha256', $canonicalJson, config('app.key'));

        $payload['proof'] = [
            'type' => 'JsonWebSignature2020',
            'created' => now()->toIso8601String(),
            'proofPurpose' => 'assertionMethod',
            'verificationMethod' => url("/u/{$userSkill->user_id}#key-1"),
            'jws' => $proofSignature
        ];

        return response()->json($payload, 200, [], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }
}
