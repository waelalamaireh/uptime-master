<?php

namespace App\Models;

use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Model;

class WebsiteEvent extends Model
{
    const SUCCESS = 'success';
    const FAIL = 'fail';

    protected $with = ['website'];

    protected $guarded = ['id'];

    protected $dates = [
        'start_date',
        'end_date',
    ];

    protected $appends = ['formatted_start_date'];

    public function getFormattedStartDateAttribute()
    {
        return Carbon::createFromFormat('Y-m-d H:i:s', $this->start_date)->toDateTimeString();
    }

    /**
     * @param $query
     * @return WebsiteEvent
     */
    public function scopeLastDownEvent($query)
    {
        return $query->whereType(WebsiteEvent::FAIL)->latest()->first();
    }

    public function endOrRefresh($result)
    {
        if ($this->website->status !== $result->get('status')) {
            $this->endCurrentEvent();
            $this->startNewEvent($result);
        } else {
            $this->refreshCurrentEvent();
        }
    }

    private function endCurrentEvent()
    {
        $this->update([
            'end_date' => now(),
            'duration' => $this->start_date->diff(now())->format('%H ساعة، %I دقيقة، %S ثانية')
        ]);
    }


    private function startNewEvent($result)
    {
        self::create([
            'website_id' => $this->website->id,
            'type' => $result->get('status') === Website::UP ? WebsiteEvent::SUCCESS : WebsiteEvent::FAIL,
            'start_date' => now(),
            'status' => $result->get('response_status'),
            'duration' => now()->diff(now())->format('%H ساعة، %I دقيقة، %S ثانية'),
        ]);
    }

    private function refreshCurrentEvent()
    {
        $this->update([
            'duration' => $this->start_date->diff(now())->format('%H ساعة، %I دقيقة، %S ثانية')
        ]);
    }


    public function website()
    {
        return $this->belongsTo(Website::class);
    }


}
