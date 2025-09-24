<?php

namespace App\Jobs;

use App\Integrations\Bling\BlingEnum;
use App\Integrations\Bling\BlingIntegration;
use App\Models\Company;
use App\Models\TrafficCompany;
use App\Services\BlingProductService;
use Carbon\Carbon;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

class CaptureLastProductBling implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Model Company
     * 
     * @var \App\Models\Company $company
     */
    protected Company $company;

    /**
     * Model Traffic Company
     */
    protected TrafficCompany $traffic;

    /**
     * Number init page consulting bling!
     * 
     * @var int $page
     */
    protected int $page;

    /**
     * Create a new job instance.
     *
     * @param \App\Models\Company $company
     * @param \App\Models\TrafficCompany $traffic
     * @param int $page
     * @return void
     */
    public function __construct(Company $company, TrafficCompany $traffic, int $page = 1)
    {
        $this->company = $company;
        $this->traffic = $traffic;
        $this->page = $page;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        Log::channel('bling')->info('Start Job Last ['.BlingEnum::ROUTE_PRODUCT.']: '.$this->company->id.' - '.$this->company->company_name);

        $this->traffic->in_search = true;
        $this->traffic->save();
        $filter = [];

        if (!empty($this->traffic->last_search_at)) {
            $searchStart = Carbon::parse($this->traffic->last_search_at)->addMinutes(-2)->format('d/m/YH:i:s');
            $searchEnd = Carbon::now()->format('d/m/YH:i:s');
            $filter = ["dataAlteracao[".$searchStart."TO".$searchEnd."]"];
        }

        $blingProductService = new BlingProductService();
        $blingProductService->setCompanyId($this->company->id);

        try {
            $stop = false;
            $page = $this->page;
            while (!$stop) {
                $data = BlingIntegration::getProductsByPage($this->company->apiKey, $this->company->id, $page, $filter);

                if (!empty($data) && array_key_exists('erros', $data)) {
                    foreach ($data['erros'] as $error) {
                        if (!empty($error['cod'])) {
                            Log::channel('bling')->error("Company: ".$this->company->id." - ".$this->company->company_name.", (cod. ".$error['cod'].") - ".$error['msg']);
                            if ($error['cod'] == '16') //Empresa inativa
                                throw new Exception("Empresa inativada");
                        } else {
                            foreach ($error as $erro) {
                                Log::channel('bling')->error("Company: ".$this->company->id." - ".$this->company->company_name.", (cod. ".$erro['cod'].") - ".$erro['msg']);
                                if ($erro['cod'] == "18") {
                                    sleep(30);
                                    continue;
                                }
                            }
                        }
                    }
                    $stop = true;
                }

                if (!$stop) {
                    Log::channel('bling')->info('Company ['.BlingEnum::ROUTE_PRODUCT.']: '.$this->company->id.' - '.$this->company->company_name.', page: '.$page);
                    foreach ($data['produtos'] as $product) {
                        $product = $blingProductService->prepareDataProduct($product['produto']);
                        $product = $blingProductService->updateOrCreateProduct($product);
                    }
                }

                $page++;
            }

            $this->traffic->in_search = false;
            $this->traffic->last_search_at = Carbon::now();
            $this->traffic->save();

        } catch (Exception $exception) {
            $stop = true;
            $this->traffic->in_search = false;
            $this->traffic->last_search_at = Carbon::now();
            $this->traffic->save();
            Log::channel('bling')->error($exception->getMessage());
        }
    }

    /**
     * Handle a job failure.
     *
     * @param  \Throwable  $exception
     * @return void
     */
    public function failed(Exception $exception)
    {
        $this->traffic->in_search = false;
        $this->traffic->last_search_at = Carbon::now();
        $this->traffic->save();
        Log::channel('bling')->error($exception->getMessage());
    }
}
