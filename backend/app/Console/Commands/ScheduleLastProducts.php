<?php

namespace App\Console\Commands;

use App\Integrations\Bling\BlingEnum;
use App\Jobs\CaptureLastProductBling;
use Illuminate\Console\Command;
use App\Models\Company;
use App\Models\TrafficCompany;
use App\Services\Bling\LoggingService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ScheduleLastProducts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:last_product {company_id} {--page=1}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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
        LoggingService::configLogByApiKey($company, BlingEnum::ROUTE_PRODUCT, 'daily');
        
        if(!$company->active) {
            Log::channel('bling')->info("Job is inactivated for the customer: ".$company->id." - ".$company->company_name);
            return false;
        }

        Log::channel('bling')->info('Command schedule ['.BlingEnum::ROUTE_PRODUCT.'] by company - ' . $this->argument('company_id'));
        $traffic = $company->traffics_company->where('task', BlingEnum::ROUTE_PRODUCT)->first();

        $page = $this->option('page');

        if (empty($traffic))
        {
            $traffic = TrafficCompany::create([
                'company_id' => $company->id,
                'task' => BlingEnum::ROUTE_PRODUCT,
                'in_search' => false,
                'last_search_at' => Carbon::now()
            ]);
        }

        if ($traffic->in_search) {
            Log::channel('bling')->info('Job is already being searched ['.BlingEnum::ROUTE_PRODUCT.']: '.$company->id.' - '.$company->company_name);
            return Command::FAILURE;
        }

        CaptureLastProductBling::dispatch($company, $traffic, $page);

        return Command::SUCCESS;
    }
}
