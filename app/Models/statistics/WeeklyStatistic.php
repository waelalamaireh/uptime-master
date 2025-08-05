<?php

namespace App\Models\statistics;

use App\Models\Website;
use Illuminate\Database\Eloquent\Model;

class WeeklyStatistic extends Model
{
    protected $guarded = ['id'];

    public function scopeLastWeek($query)
    {
        return $query->whereDate('created_at', '>=', now()->subDays(7));
    }

    public function scopeLast4Weeks($query)
    {
        return $query->whereDate('created_at', '>=', now()->subDays(30));
    }

    /**
     * This returns a collection of newly-created stats that are not attached yet to higher stats.
     *
     * For example: the last 24 hours stats models that are not calculated/summarize yet
     * and attached to a daily stats.
     *
     * Note: This is more reliable than, for example, querying "where created at === in the last 24 hours"
     *
     * @param $query
     * @return
     */
    public function scopePure($query)
    {
        return $query->whereNull('monthly_statistics_id');
    }

    public static function saveLastWeekStats()
    {
        Website::has('dailyStatistics')
               ->with(['dailyStatistics' => fn($query) => $query->pure()])
               ->get()
               ->each(fn(Website $website) => $website->saveStats('weekly', $website->dailyStatistics));

    }

    public function website()
    {
        return $this->belongsToMany(Website::class);
    }
}
