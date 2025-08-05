<?php

// @formatter:off
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * App\Models\User
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property int $is_super_admin
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string|null $mobile
 * @property int $notify_by_email
 * @property int $notify_by_mobile
 * @property string $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection|\Illuminate\Notifications\DatabaseNotification[] $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Website[] $websites
 * @property-read int|null $websites_count
 * @method static \Illuminate\Database\Eloquent\Builder|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User query()
 * @method static \Illuminate\Database\Eloquent\Builder|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereIsSuperAdmin($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereMobile($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereNotifyByEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereNotifyByMobile($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereUpdatedAt($value)
 */
	class User extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Website
 *
 * @property int $id
 * @property string $name
 * @property string $url
 * @property string|null $notes
 * @property int $notify_when_fail
 * @property int $check_enabled
 * @property string $status
 * @property string|null $failure_reason
 * @property int $number_of_failures_before_notify
 * @property int $successive_failure_number
 * @property int $resend_notification_after_tries
 * @property int $resend_notification_countdown
 * @property \Illuminate\Support\Carbon|null $status_last_change_date
 * @property \Illuminate\Support\Carbon|null $last_check_date
 * @property int $notify_cert_when_expire
 * @property int $cert_check_enabled
 * @property string $cert_status
 * @property \Illuminate\Support\Carbon|null $cert_expiration_date
 * @property string|null $cert_check_failure_reason
 * @property \Illuminate\Support\Carbon|null $cert_last_check_date
 * @property string|null $cert_issuer
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\statistics\DailyStatistic[] $dailyStatistics
 * @property-read int|null $daily_statistics_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\statistics\HourlyStatistics[] $hourlyStatistics
 * @property-read int|null $hourly_statistics_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\statistics\MonthlyStatistic[] $monthlyStatistics
 * @property-read int|null $monthly_statistics_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\statistics\PerMinuteStatistic[] $perMinuteStatistics
 * @property-read int|null $per_minute_statistics_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\User[] $users
 * @property-read int|null $users_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\WebsiteEvent[] $websiteEvents
 * @property-read int|null $website_events_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\statistics\WeeklyStatistic[] $weeklyStatistics
 * @property-read int|null $weekly_statistics_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\statistics\YearlyStatistic[] $yearlyStatistics
 * @property-read int|null $yearly_statistics_count
 * @method static \Illuminate\Database\Eloquent\Builder|Website certEnabledWebsites()
 * @method static \Illuminate\Database\Eloquent\Builder|Website enabledWebsites()
 * @method static \Illuminate\Database\Eloquent\Builder|Website newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Website newQuery()
 * @method static \Illuminate\Database\Query\Builder|Website onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Website query()
 * @method static \Illuminate\Database\Eloquent\Builder|Website whereCertCheckEnabled($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Website whereCertCheckFailureReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Website whereCertExpirationDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Website whereCertIssuer($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Website whereCertLastCheckDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Website whereCertStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Website whereCheckEnabled($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Website whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Website whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Website whereFailureReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Website whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Website whereLastCheckDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Website whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Website whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Website whereNotifyCertWhenExpire($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Website whereNotifyWhenFail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Website whereNumberOfFailuresBeforeNotify($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Website whereResendNotificationAfterTries($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Website whereResendNotificationCountdown($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Website whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Website whereStatusLastChangeDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Website whereSuccessiveFailureNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Website whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Website whereUrl($value)
 * @method static \Illuminate\Database\Query\Builder|Website withTrashed()
 * @method static \Illuminate\Database\Query\Builder|Website withoutTrashed()
 */
	class Website extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\WebsiteEvent
 *
 * @property int $id
 * @property string $type
 * @property \Illuminate\Support\Carbon $start_date
 * @property \Illuminate\Support\Carbon|null $end_date
 * @property string|null $status
 * @property string|null $duration
 * @property int $website_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Website $website
 * @method static \Illuminate\Database\Eloquent\Builder|WebsiteEvent newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|WebsiteEvent newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|WebsiteEvent query()
 * @method static \Illuminate\Database\Eloquent\Builder|WebsiteEvent whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WebsiteEvent whereDuration($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WebsiteEvent whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WebsiteEvent whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WebsiteEvent whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WebsiteEvent whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WebsiteEvent whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WebsiteEvent whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WebsiteEvent whereWebsiteId($value)
 */
	class WebsiteEvent extends \Eloquent {}
}

namespace App\Models\statistics{
/**
 * App\Models\statistics\DailyStatistic
 *
 * @property int $id
 * @property string $response_time
 * @property int $total_up
 * @property int $total_down
 * @property string $percentage
 * @property int|null $website_id
 * @property int|null $weekly_statistics_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $formatted_created_at
 * @property-read \App\Models\Website|null $website
 * @method static \Illuminate\Database\Eloquent\Builder|DailyStatistic last7Days()
 * @method static \Illuminate\Database\Eloquent\Builder|DailyStatistic lastDay()
 * @method static \Illuminate\Database\Eloquent\Builder|DailyStatistic newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|DailyStatistic newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|DailyStatistic pure()
 * @method static \Illuminate\Database\Eloquent\Builder|DailyStatistic query()
 * @method static \Illuminate\Database\Eloquent\Builder|DailyStatistic whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DailyStatistic whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DailyStatistic wherePercentage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DailyStatistic whereResponseTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DailyStatistic whereTotalDown($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DailyStatistic whereTotalUp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DailyStatistic whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DailyStatistic whereWebsiteId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DailyStatistic whereWeeklyStatisticsId($value)
 */
	class DailyStatistic extends \Eloquent {}
}

namespace App\Models\statistics{
/**
 * App\Models\statistics\HourlyStatistics
 *
 * @property int $id
 * @property string $response_time
 * @property int $total_up
 * @property int $total_down
 * @property string $percentage
 * @property int|null $website_id
 * @property int|null $daily_statistics_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|HourlyStatistics last24Hours()
 * @method static \Illuminate\Database\Eloquent\Builder|HourlyStatistics lastHour()
 * @method static \Illuminate\Database\Eloquent\Builder|HourlyStatistics newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|HourlyStatistics newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|HourlyStatistics olderThan24Hours()
 * @method static \Illuminate\Database\Eloquent\Builder|HourlyStatistics pure()
 * @method static \Illuminate\Database\Eloquent\Builder|HourlyStatistics query()
 * @method static \Illuminate\Database\Eloquent\Builder|HourlyStatistics whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|HourlyStatistics whereDailyStatisticsId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|HourlyStatistics whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|HourlyStatistics wherePercentage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|HourlyStatistics whereResponseTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|HourlyStatistics whereTotalDown($value)
 * @method static \Illuminate\Database\Eloquent\Builder|HourlyStatistics whereTotalUp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|HourlyStatistics whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|HourlyStatistics whereWebsiteId($value)
 */
	class HourlyStatistics extends \Eloquent {}
}

namespace App\Models\statistics{
/**
 * App\Models\statistics\MonthlyStatistic
 *
 * @property int $id
 * @property string $response_time
 * @property int $total_up
 * @property int $total_down
 * @property string $percentage
 * @property int $website_id
 * @property int|null $yearly_statistics_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Website $website
 * @method static \Illuminate\Database\Eloquent\Builder|MonthlyStatistic last12Months()
 * @method static \Illuminate\Database\Eloquent\Builder|MonthlyStatistic lastMonth()
 * @method static \Illuminate\Database\Eloquent\Builder|MonthlyStatistic newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MonthlyStatistic newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MonthlyStatistic pure()
 * @method static \Illuminate\Database\Eloquent\Builder|MonthlyStatistic query()
 * @method static \Illuminate\Database\Eloquent\Builder|MonthlyStatistic whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MonthlyStatistic whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MonthlyStatistic wherePercentage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MonthlyStatistic whereResponseTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MonthlyStatistic whereTotalDown($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MonthlyStatistic whereTotalUp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MonthlyStatistic whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MonthlyStatistic whereWebsiteId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MonthlyStatistic whereYearlyStatisticsId($value)
 */
	class MonthlyStatistic extends \Eloquent {}
}

namespace App\Models\statistics{
/**
 * App\Models\statistics\PerMinuteStatistic
 *
 * @property int $id
 * @property string $status
 * @property string $response_time
 * @property string $response_status
 * @property int $website_id
 * @property int|null $hourly_statistics_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $formatted_created_at
 * @property-read \App\Models\Website $website
 * @method static \Illuminate\Database\Eloquent\Builder|PerMinuteStatistic last60Minutes()
 * @method static \Illuminate\Database\Eloquent\Builder|PerMinuteStatistic lastDownCheck()
 * @method static \Illuminate\Database\Eloquent\Builder|PerMinuteStatistic newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PerMinuteStatistic newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PerMinuteStatistic olderThanHour()
 * @method static \Illuminate\Database\Eloquent\Builder|PerMinuteStatistic pure()
 * @method static \Illuminate\Database\Eloquent\Builder|PerMinuteStatistic query()
 * @method static \Illuminate\Database\Eloquent\Builder|PerMinuteStatistic whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PerMinuteStatistic whereHourlyStatisticsId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PerMinuteStatistic whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PerMinuteStatistic whereResponseStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PerMinuteStatistic whereResponseTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PerMinuteStatistic whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PerMinuteStatistic whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PerMinuteStatistic whereWebsiteId($value)
 */
	class PerMinuteStatistic extends \Eloquent {}
}

namespace App\Models\statistics{
/**
 * App\Models\statistics\WeeklyStatistic
 *
 * @property int $id
 * @property string $response_time
 * @property int $total_up
 * @property int $total_down
 * @property string $percentage
 * @property int $website_id
 * @property int|null $monthly_statistics_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Website[] $website
 * @property-read int|null $website_count
 * @method static \Illuminate\Database\Eloquent\Builder|WeeklyStatistic last4Weeks()
 * @method static \Illuminate\Database\Eloquent\Builder|WeeklyStatistic lastWeek()
 * @method static \Illuminate\Database\Eloquent\Builder|WeeklyStatistic newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|WeeklyStatistic newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|WeeklyStatistic pure()
 * @method static \Illuminate\Database\Eloquent\Builder|WeeklyStatistic query()
 * @method static \Illuminate\Database\Eloquent\Builder|WeeklyStatistic whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WeeklyStatistic whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WeeklyStatistic whereMonthlyStatisticsId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WeeklyStatistic wherePercentage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WeeklyStatistic whereResponseTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WeeklyStatistic whereTotalDown($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WeeklyStatistic whereTotalUp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WeeklyStatistic whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WeeklyStatistic whereWebsiteId($value)
 */
	class WeeklyStatistic extends \Eloquent {}
}

namespace App\Models\statistics{
/**
 * App\Models\statistics\YearlyStatistic
 *
 * @property int $id
 * @property string $response_time
 * @property int $total_up
 * @property int $total_down
 * @property string $percentage
 * @property int $website_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Website[] $website
 * @property-read int|null $website_count
 * @method static \Illuminate\Database\Eloquent\Builder|YearlyStatistic lastYear()
 * @method static \Illuminate\Database\Eloquent\Builder|YearlyStatistic newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|YearlyStatistic newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|YearlyStatistic query()
 * @method static \Illuminate\Database\Eloquent\Builder|YearlyStatistic whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|YearlyStatistic whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|YearlyStatistic wherePercentage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|YearlyStatistic whereResponseTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|YearlyStatistic whereTotalDown($value)
 * @method static \Illuminate\Database\Eloquent\Builder|YearlyStatistic whereTotalUp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|YearlyStatistic whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|YearlyStatistic whereWebsiteId($value)
 */
	class YearlyStatistic extends \Eloquent {}
}

