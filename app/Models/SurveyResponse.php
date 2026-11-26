<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SurveyResponse extends Model
{
    protected $guarded = [];

    public function answers()
    {
        return $this->hasMany(SurveyAnswer::class);
    }

    public function campaign()
    {
        return $this->belongsTo(SurveyCampaign::class, 'survey_campaign_id');
    }
}
