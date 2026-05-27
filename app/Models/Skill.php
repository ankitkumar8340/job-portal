<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'category'];

    public function userSkills()
    {
        return $this->hasMany(UserSkill::class);
    }

    public function tests()
    {
        return $this->hasMany(Test::class);
    }
}
