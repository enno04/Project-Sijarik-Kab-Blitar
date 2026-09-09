<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Respondent extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'dob' => 'date',
    ];

    protected $appends = ['age'];

    public function getAgeAttribute(): ?int
    {
        if (empty($this->dob)) {
            return null;
        }

        try {
            return max(0, (int) \Carbon\Carbon::parse($this->dob)->age);
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function village()
    {
        return $this->belongsTo(Village::class);
    }

    public function aspiration()
    {
        return $this->hasOne(Aspiration::class);
    }
}
