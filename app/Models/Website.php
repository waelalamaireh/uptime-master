<?php

namespace App\Models;

use App\WebsiteChecker;
use App\WebsiteCertificate;
use App\util\StatsCalculator;
use App\WebsiteNotificationStatus;
use Illuminate\Database\Eloquent\Model;
use App\Models\statistics\DailyStatistic;
use App\Models\statistics\WeeklyStatistic;
use App\Models\statistics\YearlyStatistic;
use App\Models\statistics\HourlyStatistics;
use App\Models\statistics\MonthlyStatistic;
use Illuminate\Database\Eloquent\Collection;
use App\Models\statistics\PerMinuteStatistic;
use Illuminate\Database\Eloquent\SoftDeletes;

class Website extends Model
{
    use SoftDeletes;

    const WEBSITE_URL_REG_EXP = '/^(http[s]?\:\/\/)?((\w+)\.)?(([\w-]+)?)((\w+)\.)?(([\w-]+)?)(\.[\w-]+){1,2}$/i';
    const CHECK_TIMEOUT = 30;

    const NOT_YET_CHECKED = 'not yet checked';
    const UP = 'up';
    const DOWN = 'down';
    const STATES = [self::NOT_YET_CHECKED, self::UP, self::DOWN];

    const CERT_NOT_YET_CHECKED = 'not yet checked';
    const CERT_VALID = 'valid';
    const CERT_INVALID = 'invalid';
    const CERT_STATES = [self::CERT_NOT_YET_CHECKED, self::CERT_VALID, self::CERT_INVALID];

    protected $guarded = ['id'];

    protected $dates = [
        'last_check_date',
        'status_last_change_date',
        'cert_expiration_date',
        'cert_last_check_date'
    ];


    public function setNotifyWhenFailAttribute($value)
    {
        return $this->attributes['notify_when_fail'] = (boolean) $value;
    }

    public function setCheckEnabledAttribute($value)
    {
        return $this->attributes['check_enabled'] = (boolean) $value;
    }

    public function setCertCheckEnabledAttribute($value)
    {
        return $this->attributes['cert_check_enabled'] = (boolean) $value;
    }

    public function scopeEnabledWebsites($query)
    {
        return $query->where('check_enabled', true);
    }

    public function scopeCertEnabledWebsites($query)
    {
        return $query->where('cert_check_enabled', true);
    }

    public function isFirstTimeEnabled()
    {
        return $this->check_enabled && !$this->website_events_count;
    }

    public function check()
    {
        $this->checkCertificate();
        $result = (new WebsiteChecker())->check($this);
        $this->updateAfterCheck($result);

        return $result;
    }

    public function checkCertificate()
    {
        (new WebsiteCertificate($this))->check();
    }

    public function updateAfterCheck($result)
    {
        $this->getCurrentEvent()->endOrRefresh($result);
        $this->updateNotificationStatus($result);
        $this->updateStatus($result);
    }

    private function getCurrentEvent()
    {
        return $this->hasMany(WebsiteEvent::class)->latest()->first();
    }

    private function updateNotificationStatus($result)
    {
        if ($this->notify_when_fail) {
            (new WebsiteNotificationStatus($this, $result))
                ->updateStatus()
                ->notifyIfNeeded();
        }
    }


    public function updateStatus($result)
    {
        $this->update([
            'last_check_date' => now(),
            'status' => $result->get('status'),
            'status_last_change_date' => now(),
            'failure_reason' => $result->get('status') === Website::DOWN ? $result->get('response_status') : null,
        ]);
    }

    /**
     * @note "pure stats" is stats that are not calculated/summarized and attached to higher stats yet,
     * for example 60 minute stats that are stored in per minute stats table but
     * not yet calculated/summarized and attached to hourly stats.
     * @param string $statsType
     * @param Collection $pureStats
     */
    public function saveStats(string $statsType, Collection $pureStats)
    {
        $calculatedStats = StatsCalculator::calculateStats($pureStats);

        // an example: $this->dailyStatistics()->create(...)
        $newStats = $this->{"{$statsType}Statistics"}()->create($calculatedStats);

        // for example: attach last 24 hours stats to a daily statistics
        // an example: ['daily_statistics_id' => $newStats->id]
        $pureStats->toQuery()->update(["{$statsType}_statistics_id" => $newStats->id]);
    }


    public function perMinuteStatistics()
    {
        return $this->hasMany(PerMinuteStatistic::class);
    }

    public function hourlyStatistics()
    {
        return $this->hasMany(HourlyStatistics::class);
    }

    public function dailyStatistics()
    {
        return $this->hasMany(DailyStatistic::class);
    }

    public function weeklyStatistics()
    {
        return $this->hasMany(WeeklyStatistic::class);
    }

    public function monthlyStatistics()
    {
        return $this->hasMany(MonthlyStatistic::class);
    }

    public function yearlyStatistics()
    {
        return $this->hasMany(YearlyStatistic::class);
    }

    public function websiteEvents()
    {
        return $this->hasMany(WebsiteEvent::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_website');
    }

}
