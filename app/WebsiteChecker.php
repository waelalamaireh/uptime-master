<?php


namespace App;

use App\Events\PerMinuteCheckEvent;
use App\Models\Website;
use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Pool;
use GuzzleHttp\TransferStats;
use Illuminate\Support\Collection;
use Psr\Http\Message\ResponseInterface;

class WebsiteChecker
{

    private Collection $result;
    private Client $client;

    public function __construct()
    {
        $this->client = new Client();
        $this->result = collect([]);
    }

    /**
     * @note For refactoring, this method can be extracted to its own class in the future.
     * @param Collection $websites
     */
    public function perMinuteCheck(Collection $websites)
    {
        $this->sendRequests($websites);
    }

    /**
     * @param Collection $websites
     */
    private function sendRequests(Collection $websites)
    {
        (new Pool($this->client, $this->getRequests($websites), [
            'concurrency' => min($websites->count(), 50)
        ]))->promise()->wait();
    }

    /**
     * @param Collection $websites
     * @return array
     */
    private function getRequests(Collection $websites)
    {
        return $websites->map(fn($website) => fn() => $this->client->getAsync($website->url, [
            'on_stats' => fn(TransferStats $stats) => PerMinuteCheckEvent::dispatch($this->getResult($website, $stats)),
            'allow_redirects' => false,
            'http_errors' => false,
            'timeout' => Website::CHECK_TIMEOUT
        ]))->toArray();
    }

    /**
     * Check a single Website
     * @param Website $website
     * @return Collection
     */
    public function check(Website $website)
    {
        return $this->sendRequest($website);
    }

    /**
     * @param Website $website
     * @return Collection
     * @throws GuzzleException
     */
    private function sendRequest(Website $website)
    {
        try {
            $this->client->get($website->url, [
                'on_stats' => fn(TransferStats $stats) => $this->result = $this->getResult($website, $stats),
                'allow_redirects' => false,
                'http_errors' => false,
                'timeout' => Website::CHECK_TIMEOUT
            ]);

        } catch (Exception $exception) {
            $this->result = $this->getResult($website);
        }

        return $this->result;
    }

    /**
     * @param Website $website
     * @param TransferStats|null $transferStats
     * @return Collection
     */
    private function getResult(Website $website, TransferStats $transferStats = null)
    {
        if ($transferStats && $transferStats->hasResponse()) {
            $response = $transferStats->getResponse();
            return collect([
                'website' => $website,
                'status' => $this->isSuccessful($response) ? Website::UP : Website::DOWN,
                'response_status' => $response->getStatusCode(),
                'response_time' => round($transferStats->getTransferTime(), 3),
            ]);
        } else {
            return collect([
                'website' => $website,
                'status' => Website::DOWN,
                'response_status' => 'لا يمكن الوصول للموقع لسبب مجهول',
                'response_time' => 0,
            ]);
        }
    }

    /**
     * @param ResponseInterface $response
     * @return bool
     */
    private function isSuccessful(ResponseInterface $response)
    {
        $status = (int) $response->getStatusCode();
        return $status >= 200 && $status < 400;
    }

}


