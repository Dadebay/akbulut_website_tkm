<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SurveySetting extends Model
{
    protected $guarded = [];

    public static function currentRound(): int
    {
        return (int) (static::query()->value('current_round') ?? 1);
    }

    public static function startNewRound(): int
    {
        $setting = static::firstRow();
        $setting->increment('current_round');

        return $setting->current_round;
    }

    public static function allowedSubnets(): string
    {
        return (string) (static::query()->value('allowed_subnets') ?: config('survey.allowed_subnets', '172.16.14.0/24'));
    }

    public static function updateAllowedSubnets(string $value): void
    {
        static::firstRow()->update(['allowed_subnets' => $value]);
    }

    private static function firstRow(): self
    {
        return static::query()->first() ?? static::create([
            'current_round' => 1,
            'allowed_subnets' => config('survey.allowed_subnets', '172.16.14.0/24'),
        ]);
    }
}
