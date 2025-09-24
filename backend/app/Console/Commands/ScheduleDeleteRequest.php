<?php

namespace App\Console\Commands;

use App\Integrations\Bling\BlingEnum;
use App\Jobs\CaptureDeleteRequestBling;
use App\Models\Company;
use App\Models\TrafficCompany;
use App\Services\Bling\LoggingService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ScheduleDeleteRequest extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:delete_request {company_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command search delete request';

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
     * @return int
     */
    public function handle()
    {
        $company = Company::find($this->argument('company_id'));
        LoggingService::configLogByApiKey($company, BlingEnum::ROUTE_DELETE_REQUEST, 'daily');

        if(!$company->active) {
            Log::channel('bling')->info("Job is inactivated for the customer. ".$company->id." - ".$company->company_name);
            return false;
        }

        Log::channel('bling')->info('Command schedule by company - ' . $this->argument('company_id'));
        $traffic = $company->traffics_company->where('task', 'delete_request')->first();
        if (empty($traffic)) {
            $traffic = TrafficCompany::create([
                'company_id' => $company->id,
                'task' => 'delete_request',
                'in_search' => false,
                'last_search_at' => Carbon::now()
            ]);
        }

        if ($traffic->in_search) {
            Log::channel('bling')->info("Job is already being searched: ".$company->id." - ".$company->company_name);
            return false;
        }
        CaptureDeleteRequestBling::dispatch($company);
        return true;
    }
}
