<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Website;
use Illuminate\View\View;
use App\Rules\ValidWebsite;
use App\Models\WebsiteEvent;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\Foundation\Application;

class WebsiteController extends Controller
{

    public function index()
    {
        return view('dashboard.websites.index', ['websites' => Website::latest()->paginate(25)]);
    }


    public function create()
    {
        return view('dashboard.websites.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'url' => ['required', 'regex:' . Website::WEBSITE_URL_REG_EXP, new ValidWebsite],
        ]);

        $website = Website::create([
            'name' => $request->name,
            'url' => $request->url,
            'check_enabled' => $request->check_enabled,
            'notify_when_fail' => $request->notify_when_fail,
            'notes' => $request->notes,
        ]);

        $website->websiteEvents()->create([
            'type' => WebsiteEvent::SUCCESS,
            'start_date' => now(),
            'status' => 'أول حدث',
        ]);

        if ($website->check_enabled) $website->check();

        $website->users()->sync($request->users_ids);

        return redirect()->action('WebsiteController@index')->with(['status' => __("website successfully added")]);

    }

    /**
     * Display the specified resource.
     *
     * @param Website $website
     * @return Application|Factory|Response|View
     */
    public function show(Website $website)
    {
        return view('dashboard.websites.show', [
            'website' => $website,
            'lastHourStats' => $website->hourlyStatistics()->latest()->first(),
            'lastDayStats' => $website->dailyStatistics()->latest()->first(),
            'lastWeekStats' => $website->weeklyStatistics()->latest()->first(),
            'lastMonthStats' => $website->monthlyStatistics()->latest()->first(),
            'lastYearStats' => $website->yearlyStatistics()->latest()->first(),
            'lastHourChecks' => $website->perMinuteStatistics()->latest()->limit(60)->get(),
            'lastEvents' => $website->websiteEvents()->latest()->limit(5)->get(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Website $website
     * @return Application|Factory|Response|View
     */
    public function edit(Website $website)
    {
        return view('dashboard.websites.edit', ['website' => $website, 'websiteUsers' => $website->users]);

    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param Website $website
     * @return RedirectResponse
     */
    public function update(Request $request, Website $website)
    {
        $request->validate([
            'name' => 'required|string',
            'url' => ['required', 'regex:' . Website::WEBSITE_URL_REG_EXP, new ValidWebsite],
            'notify_when_fail' => 'required_with:number_of_failures_before_notify',
            'number_of_failures_before_notify' => 'sometimes',
        ]);

        $website->update([
            'name' => $request->name,
            'url' => $request->url,
            'check_enabled' => $request->check_enabled,
            'notify_when_fail' => $request->notify_when_fail ?? $website->notify_when_fail,
            'number_of_failures_before_notify' => $request->number_of_failures_before_notify ??
                $website->number_of_failures_before_notify,
            'notes' => $request->notes,
            'resend_notification_after_tries' => $request->resend_notification_after_tries ??
                $website->resend_notification_after_tries,
        ]);

        if ($website->isFirstTimeEnabled()) $website->check();

        $website->users()->sync($request->users_ids);

        return redirect()->action('WebsiteController@index')->with(['status' => __("website successfully updated")]);

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Website $website
     * @return RedirectResponse
     * @throws Exception
     */
    public function destroy(Website $website)
    {
        $website->users()->sync([]);
        $website->delete();

        return redirect()->action('WebsiteController@index')->with(['status' => __("website successfully deleted")]);
    }

    /**
     * Check a single website
     *
     * @param Website $website
     * @return JsonResponse
     */
    public function checkApi(Website $website)
    {
        $result = $website->check();
        $website['lastWeekDailyStats'] = $website->dailyStatistics()->limit(7)->get();

        return response()->json([
            'result' => $result->toArray(),
            'website' => $website->load('hourlyStatistics'),
        ]);
    }
}
