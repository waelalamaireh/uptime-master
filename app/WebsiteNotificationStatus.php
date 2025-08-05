<?php


namespace App;

use App\Models\Website;
use App\Notifications\FailureNotification;
use App\Notifications\RecoveredNotification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Notification;

class WebsiteNotificationStatus
{
    private Website $website;
    private Collection $result;

    /**
     * WebsiteNotificationStatus constructor.
     * @param Website $website
     * @param Collection $result
     */
    public function __construct(Website $website, Collection $result)
    {
        $this->website = $website;
        $this->result = $result;
    }

    public function updateStatus()
    {
        if ($this->result->get('status') === Website::DOWN) {
            $this->website->increment('successive_failure_number');
            $this->website->decrement('resend_notification_countdown');
        }
        return $this;
    }

    public function notifyIfNeeded()
    {
        if ($this->shouldSendRecoveredNotification()) {
            $this->notifyRecovered();
        } elseif ($this->shouldSendFailureNotification()) {
            $this->notifyFailure();
        }
    }

    private function shouldSendRecoveredNotification()
    {
        return $this->website->status === Website::DOWN && $this->result->get('status') === Website::UP;
    }

    private function notifyRecovered()
    {
        $this->website->update(['successive_failure_number' => 0]);

        Notification::send($this->website->users, new RecoveredNotification($this->website));
    }

    private function shouldSendFailureNotification()
    {
        return $this->website->successive_failure_number >= $this->website->number_of_failures_before_notify
            && $this->website->resend_notification_countdown <= 0;
    }

    private function notifyFailure()
    {
        $this->website->update(['resend_notification_countdown' => $this->website->resend_notification_after_tries]);
        Notification::send($this->website->users, new FailureNotification($this->website));
    }


}
