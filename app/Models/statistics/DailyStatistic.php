<?php

namespace App\Models\statistics;

use App\Models\Website;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Model;

class DailyStatistic extends Model
{
    protected $guarded = ['id'];

    protected $appends = ['formatted_created_at'];

    public function getFormattedCreatedAtAttribute()
    {
        return Carbon::createFromFormat('Y-m-d H:i:s', $this->created_at)->format('m / d');
    }

    public function scopeLastDay($query)
    {
        return $query->whereDate('created_at', '>=', now()->subDay());
    }

    public function scopeLast7Days($query)
    {
        return $query->whereDate('created_at', '>=', now()->subDays(7));
    }

    /**
     * This returns a collection of newly-created stats that are not attached yet to higher stats.
     *
     * For example: the last 24 hours stats models that are not calculated/summarize yet
     * and attached to a daily stats.
     *
     * Note: This is more reliable than, for example about daily stats, querying "where created at === in the last 24 hours"
     *
     * @param $query
     * @return
     */
    public function scopePure($query)
    {
        return $query->whereNull('weekly_statistics_id');
    }

    public static function saveLastDayStats()
    {
        Website::has('hourlyStatistics')
               ->with(['hourlyStatistics' => fn($query) => $query->pure()])
               ->get()
               ->each(fn(Website $website) => $website->saveStats('daily', $website->hourlyStatistics));

        HourlyStatistics::olderThan24Hours()->delete();
    }

    public function website()
    {
        return $this->belongsTo(Website::class);
    }
}
