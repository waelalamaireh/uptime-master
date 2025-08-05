<?php

namespace App\Notifications;

use App\Models\Website;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CertWillExpireNotification extends Notification
{
    use Queueable;

    /**
     * @var Website
     */
    private Website $website;

    /**
     * Create a new notification instance.
     *
     * @param Website $website
     */
    public function __construct(Website $website)
    {
        $this->website = $website;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return $notifiable->getPreferredNotificationRoutes();
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject(' ستنتهي قريبًا ' . $this->website->name . ' شهادة موقع ')
            ->line($this->website->cert_expiration_date->toDateTimeString() .
                ' ستنتهي في تاريخ ' .
                $this->website->name .
                ' شهادة موقع ')
            ->action('رابط الموقع', route('website.show', $this->website))
            ->line('نرجو تجديد الشهادة وشكرًا');
    }

    /**
     * Get the SMS representation of the notification.
     *
     * @param mixed $notifiable
     * @return MailMessage
     */
    public function toSMS($notifiable)
    {
        return (new MailMessage)
            ->subject(' ستنتهي قريبًا ' . $this->website->name . ' شهادة موقع ')
            ->line($this->website->cert_expiration_date->toDateTimeString() .
                ' ستنتهي في تاريخ ' .
                $this->website->name .
                ' شهادة موقع ')
            ->action('رابط الموقع', route('website.show', $this->website))
            ->line('نرجو تجديد الشهادة وشكرًا');
    }


    /**
     * Get the array representation of the notification.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
