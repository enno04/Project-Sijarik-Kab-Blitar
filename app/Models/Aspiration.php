<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aspiration extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'civil_rights' => 'array',
        'child_participation' => 'array',
        'family_environment' => 'array',
        'early_marriage_prevention' => 'array',
        'child_friendly_public_space' => 'array',
        'health_and_welfare' => 'array',
        'education_and_culture' => 'array',
        'special_protection' => 'array',
    ];

    public function respondent()
    {
        return $this->belongsTo(Respondent::class);
    }
}
