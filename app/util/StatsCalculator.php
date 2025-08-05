<?php


namespace App\util;

use App\Models\Website;
use Illuminate\Support\Collection;

class StatsCalculator
{

    /**
     * calculate an average/summery of stats.
     * @param Collection $stats
     * @return array
     */
    public static function calculateStats(Collection $stats)
    {
        return [
            'response_time' => round($stats->sum('response_time') / $stats->count(), 3),
            'percentage' => round($stats->sum('percentage') / $stats->count(), 3),
            'total_up' => $stats->sum('total_up'),
            'total_down' => $stats->sum('total_down'),
        ];
    }

    /**
     * calculate an average/summery of per minute stats (which is different than other types of stats).
     * @param Collection $websiteLastHourStats
     * @return array
     */
    public static function calculatePerMinuteStats(Collection $websiteLastHourStats)
    {
        return [
            'response_time' => $websiteLastHourStats->sum('response_time') / $websiteLastHourStats->count(),
            'percentage' => $websiteLastHourStats->filter(fn($stat) => $stat->status === Website::UP)->count() / $websiteLastHourStats->count() * 100,
            'total_up' => $websiteLastHourStats->filter(fn($stat) => $stat->status === Website::UP)->count(),
            'total_down' => $websiteLastHourStats->filter(fn($stat) => $stat->status === Website::DOWN)->count(),
        ];
    }

}
