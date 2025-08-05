<?php

namespace App\Console\Commands;

use App\Models\Website;
use App\WebsiteCertificate;
use Exception;
use Illuminate\Console\Command;

class CheckAllCertificates extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cert:check-all';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'check the certificates of all enabled websites';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        try {
            WebsiteCertificate::checkAllCertificates();
            $this->info('Certificates has been checked successfully');
            $this->info('Number of websites with valid certificates: ' .
                Website::whereCertStatus(Website::CERT_VALID)->count());
            $this->info('Number of websites with invalid certificates: ' .
                Website::whereCertStatus(Website::CERT_INVALID)->count());
        } catch (Exception $exception) {
            $this->error('Error occurred when checking certificates');
            $this->error('Error Message : ' . $exception->getMessage());
        }

    }
}
