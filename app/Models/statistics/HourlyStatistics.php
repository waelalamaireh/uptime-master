<?php

namespace App\Models\statistics;

use App\Models\Website;
use App\util\StatsCalculator;
use Illuminate\Database\Eloquent\Model;

class HourlyStatistics extends Model
{

    protected $guarded = ['id'];

    public function scopeLastHour($query)
    {
        return $query->whereDate('created_at', '>=', now()->subHour());
    }

    public function scopeLast24Hours($query)
    {
        return $query->whereDate('created_at', '>=', now()->subHours(24));
    }

    public function scopeOlderThan24Hours($query)
    {
        return $query->where('created_at', '<', now()->subHours(24));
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
        return $query->whereNull('daily_statistics_id');
    }

    public static function saveLastHourStats()
    {
        Website::has('perMinuteStatistics')
               ->with(['perMinuteStatistics' => fn($query) => $query->pure()])
               ->get()
               ->each(function(Website $website) {
                   $websiteLastHourStats = $website->perMinuteStatistics;

                   $hourlyStats =
                       $website->hourlyStatistics()
                               ->create(StatsCalculator::calculatePerMinuteStats($websiteLastHourStats));

                   $websiteLastHourStats->toQuery()->update(['hourly_statistics_id' => $hourlyStats->id]);

               });

        PerMinuteStatistic::olderThanHour()->delete();
    }

}
