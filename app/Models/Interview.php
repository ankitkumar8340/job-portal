<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Interview extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_id',
        'applicant_id',
        'company_id',
        'title',
        'scheduled_at',
        'duration_minutes',
        'type',
        'link',
        'status',
        'technical_score',
        'communication_score',
        'feedback'
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
    ];

    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    public function applicant()
    {
        return $this->belongsTo(User::class, 'applicant_id');
    }

    public function company()
    {
        return $this->belongsTo(User::class, 'company_id');
    }
}
