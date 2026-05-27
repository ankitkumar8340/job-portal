<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProctoringLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'test_attempt_id',
        'event_type',
        'details'
    ];

    public function attempt()
    {
        return $this->belongsTo(TestAttempt::class, 'test_attempt_id');
    }
}
