<?php

namespace App\Models\statistics;

use App\Models\Website;
use Illuminate\Database\Eloquent\Model;

class YearlyStatistic extends Model
{
    protected $guarded = ['id'];

    public function scopeLastYear($query)
    {
        return $query->whereDate('created_at', '>=', now()->subDays(365));
    }

    public static function saveLastYearStats()
    {
        Website::has('monthlyStatistics')
               ->with(['monthlyStatistics' => fn($query) => $query->pure()])
               ->get()
               ->each(fn(Website $website) => $website->saveStats('yearly', $website->monthlyStatistics));

    }

    public function website()
    {
        return $this->belongsToMany(Website::class);
    }
}
