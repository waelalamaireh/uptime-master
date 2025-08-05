<?php

namespace App\Models\statistics;

use App\Models\Website;
use App\WebsiteChecker;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Model;

class PerMinuteStatistic extends Model
{
    protected $with = ['website'];

    protected $appends = ['formatted_created_at'];

    protected $guarded = ['id'];

    public function getFormattedCreatedAtAttribute()
    {
        return Carbon::createFromFormat('Y-m-d H:i:s', $this->created_at)->toDateTimeString();
    }

    public function scopeLast60Minutes($query)
    {
        return $query->whereDate('created_at', '>=', now()->subHours(24));
    }

    /**
     * This returns a collection of newly-created (pure) stats that are not attached yet to higher stats.
     *
     * For example: the last 24 hours stats models that are not calculated/summarize yet
     * and attached to a daily stats.
     *
     * Note: "whereNull("hourly_statistics_id")" more reliable than, for example,
     * querying "where created at === in the last 24 hours"
     *
     * @param $query
     * @return
     */
    public function scopePure($query)
    {
        return $query->whereNull('hourly_statistics_id');
    }

    public function scopeOlderThanHour($query)
    {
        return $query->where('created_at', '<', now()->subMinutes(60));
    }

    public static function check()
    {
        $websites = Website::enabledWebsites()->get();
        (new WebsiteChecker())->perMinuteCheck($websites);
    }


    public function website()
    {
        return $this->belongsTo(Website::class);
    }

}
