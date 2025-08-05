<?php

namespace App\Models\statistics;

use App\Models\Website;
use Illuminate\Database\Eloquent\Model;

class MonthlyStatistic extends Model
{

    protected $guarded = ['id'];

    public function scopeLastMonth($query)
    {
        return $query->whereDate('created_at', '>=', now()->subDays(30));
    }

    public function scopeLast12Months($query)
    {
        return $query->whereDate('created_at', '>=', now()->subDays(365));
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
        return $query->whereNull('yearly_statistics_id');
    }

    public static function saveLastMonthStats()
    {
        Website::has('weeklyStatistics')
               ->with(['weeklyStatistics' => fn($query) => $query->pure()])
               ->get()
               ->each(fn(Website $website) => $website->saveStats('monthly', $website->weeklyStatistics));

    }

    public function website()
    {
        return $this->belongsTo(Website::class);
    }
}
