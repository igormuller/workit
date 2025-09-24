<?php

namespace App\Observers;

use App\Models\Company;
use App\Models\User;
use App\Models\UserCompany;
use App\Services\ScheduleService;
use App\Services\TrafficCompanyService;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\DB;

class CompanyObserver
{
    /**
     * Handle the Company "created" event.
     *
     * @param  \App\Models\Company  $company
     * @return void
     */
    public function created(Company $company)
    {
        $trafficService = new TrafficCompanyService($company->id);
        $trafficService->createTraffic('request');
        $trafficService->createTraffic('product');
        $trafficService->createTraffic('delete_request');


        $scheduleService = new ScheduleService();
        $scheduleService->createSchedule('command:last_request', $company->id);
        $scheduleService->createSchedule('command:last_product', $company->id);
        $scheduleService->createSchedule('command:delete_request', $company->id, '*/10 * * * *');
    }

    /**
     * Handle the Company "updated" event.
     *
     * @param  \App\Models\Company  $company
     * @return void
     */
    public function updated(Company $company)
    {
        $this->activateCustomer($company);
    }

    /**
     * Handle the Company "deleted" event.
     *
     * @param  \App\Models\Company  $company
     * @return void
     */
    public function deleted(Company $company)
    {
        //
    }

    /**
     * Handle the Company "restored" event.
     *
     * @param  \App\Models\Company  $company
     * @return void
     */
    public function restored(Company $company)
    {
        //
    }

    /**
     * Handle the Company "force deleted" event.
     *
     * @param  \App\Models\Company  $company
     * @return void
     */
    public function forceDeleted(Company $company)
    {
        //
    }

    public function activateCustomer($company): void
    {
        $company->users()->update(['active' => $company->active]);
        DB::update("UPDATE schedules SET status = " . $company->active . " WHERE model = 'company' AND model_id = " . $company->id);
    }
}
