<?php

namespace App\Http\Controllers;

use App\Models\statistics\DailyStatistic;
use App\Models\statistics\HourlyStatistics;
use App\Models\statistics\MonthlyStatistic;
use App\Models\statistics\WeeklyStatistic;
use App\Models\statistics\YearlyStatistic;
use App\Models\Website;
use App\Models\WebsiteEvent;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.index');
    }


    public function indexStatsApi()
     {
        $websites = Website::with('hourlyStatistics')->get();
        return response()->json([
            'websites' => $websites
                ->each(fn($website) => $website['lastWeekDailyStats'] = $website->dailyStatistics()->latest()->limit(7)->get()),

            'validCertWebsites' => $websites->where('cert_status', Website::CERT_VALID),
            'invalidCertWebsites' => $websites->where('cert_status', Website::CERT_INVALID),
            'notCheckedCertWebsites' => $websites->where('cert_status', Website::CERT_NOT_YET_CHECKED),

            'lastHourPercentage' => HourlyStatistics::lastHour()->avg('percentage'),
            'lastDayPercentage' => DailyStatistic::lastDay()->avg('percentage'),
            'lastWeekPercentage' => WeeklyStatistic::lastWeek()->avg('percentage'),
            'lastMonthPercentage' => MonthlyStatistic::lastMonth()->avg('percentage'),
            'lastYearPercentage' => YearlyStatistic::lastYear()->avg('percentage'),

            'lastDownEvent' => WebsiteEvent::lastDownEvent(),
        ]);
    }
}
