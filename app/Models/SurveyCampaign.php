<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class SurveyCampaign extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    public function questions()
    {
        return $this->hasMany(SurveyQuestion::class);
    }

    public function responses()
    {
        return $this->hasMany(SurveyResponse::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Häzirki wagtda ulanyjylara açyk bolan ýeke-täk kampaniýany gaýtarýar
     * (aktiw + wagt aralygynda + limit dolmadyk). Şertleriň biri-de
     * kanagatlandyrylmasa null gaýtarýar.
     */
    public static function currentlyOpen(): ?self
    {
        $campaign = static::query()->active()->first();

        if (!$campaign) {
            return null;
        }

        return $campaign->isOpenNow() ? $campaign : null;
    }

    public function isOpenNow(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        $now = now();

        if ($this->starts_at && $now->lt($this->starts_at)) {
            return false;
        }

        if ($this->ends_at && $now->gt($this->ends_at)) {
            return false;
        }

        if ($this->participant_limit !== null && $this->responses()->count() >= $this->participant_limit) {
            return false;
        }

        return true;
    }

    /**
     * Şu kampaniýany aktiw edýär, beýleki ähli kampaniýalary passiw edýär --
     * bir wagtda diňe bir kampaniýa aktiw bolup bilýär.
     */
    public function activateExclusively(): void
    {
        DB::transaction(function () {
            static::query()->where('id', '!=', $this->id)->update(['is_active' => false]);
            $this->update(['is_active' => true]);
        });
    }
}
