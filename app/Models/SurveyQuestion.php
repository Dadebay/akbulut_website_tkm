<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SurveyQuestion extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function answers()
    {
        return $this->hasMany(SurveyAnswer::class);
    }

    public function campaign()
    {
        return $this->belongsTo(SurveyCampaign::class, 'survey_campaign_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function textFor(string $locale): string
    {
        return match ($locale) {
            'ru' => $this->question_ru ?: $this->question_tk,
            'en' => $this->question_en ?: $this->question_tk,
            default => $this->question_tk,
        };
    }
}
