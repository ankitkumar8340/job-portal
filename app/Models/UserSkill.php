<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserSkill extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'skill_id',
        'verified_score',
        'trust_score',
        'cheating_risk',
        'verified_until',
        'next_retest_date'
    ];

    protected $casts = [
        'verified_until' => 'datetime',
        'next_retest_date' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function skill()
    {
        return $this->belongsTo(Skill::class);
    }

    /**
     * Check if the verified skill is expired.
     */
    public function isExpired()
    {
        if (!$this->verified_until) return true;
        return $this->verified_until->isPast();
    }
}
