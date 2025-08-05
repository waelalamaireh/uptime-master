<?php


namespace App;

use App\Models\Website;
use App\Notifications\CertExpiredNotification;
use App\Notifications\CertWillExpireNotification;
use Illuminate\Support\Facades\Notification;
use Spatie\SslCertificate\SslCertificate;

class WebsiteCertificate
{
    private Website $website;

    /**
     * WebsiteCertificate constructor.
     * @param Website $website
     */
    public function __construct(Website $website)
    {
        $this->website = $website;
    }

    public static function checkAllCertificates()
    {
        Website::certEnabledWebsites()
               ->get()
               ->each(fn($website) => (new WebsiteCertificate($website))->check());
    }

    public function check()
    {
        try {
            $certificate = SslCertificate::createForHostName($this->website->url);
            $result = collect([
                'cert_status' => $certificate->isValid($this->website->url)
                    ? Website::CERT_VALID
                    : Website::CERT_INVALID,

                'cert_expiration_date' => $certificate->expirationDate(),
                'cert_issuer' => $certificate->getIssuer(),
            ]);

        } catch (\Exception $exception) {

            $result = collect([
                'cert_status' => Website::CERT_INVALID,
                'cert_expiration_date' => null,
                'cert_issuer' => null,
                'cert_check_failure_reason' => $exception->getMessage(),
            ]);
        }

        $this->updateCertStatus($result);

        $this->notifyIfNeeded();
    }

    /**
     * @param $result
     */
    private function updateCertStatus($result)
    {
        $this->website->update([
            'cert_last_check_date' => now(),
            'cert_status' => $result->get('cert_status'),
            'cert_expiration_date' => $result->get('cert_expiration_date'),
            'cert_issuer' => $result->get('cert_issuer'),
            'cert_check_failure_reason' => $result->get('cert_check_failure_reason')
                ?? $this->website->cert_check_failure_reason
        ]);
    }

    private function notifyIfNeeded()
    {
        if (! $this->website->notify_cert_when_expire) return;

        if ($this->website->cert_expiration_date->isPast()) {
            Notification::send($this->website->users, new CertExpiredNotification($this->website));
        } elseif ($this->website->cert_expiration_date->isCurrentMonth()) {
            Notification::send($this->website->users, new CertWillExpireNotification($this->website));
        }
    }

}
