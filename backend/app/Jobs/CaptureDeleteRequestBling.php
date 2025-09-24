<?php

namespace App\Jobs;

use App\Models\Company;
use App\Models\Reports\ReportRequest;
use App\Services\BlingRequestDeleteService;
use App\Services\BlingRequestService;
use Carbon\Carbon;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class CaptureDeleteRequestBling implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $company;
    protected $page;

    public $tries = 1;
    public $timeout = 3600;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Company $company, Int $page = 1)
    {
        $this->company = $company;
        $this->page = $page;
    }

    public function uniqueId()
    {
        return $this->company->id;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(BlingRequestDeleteService $serviceBling)
    {
        Log::channel('bling')->info("Start Job Delete Request: ".$this->company->id." - ".$this->company->company_name);
        $serviceBling->setCompanyId($this->company->id);

        $traffic = $this->company->traffics_company->where('task', 'delete_request')->first();
        $traffic->in_search = true;
        $traffic->save();
        
        $page= $this->page;
        $stop = false;
        $requestExists = collect();
        try {
            while (!$stop) {
                $data = $serviceBling->getData($page, $this->company->apiKey);

                if (empty($data)) {
                    Log::channel('bling')->error("Company: ".$this->company->id." - ".$this->company->company_name.", Mensagem retornou vazia");
                    $stop = true;
                }
                if (!empty($data) && array_key_exists('erros', $data->toArray())) {
                    foreach ($data['erros'] as $error) {
                        if (!empty($error['cod'])) {
                            Log::channel('bling')->error("Company: ".$this->company->id." - ".$this->company->company_name.", (cod. ".$error['cod'].") - ".$error['msg']);
                            if ($error['cod'] == '16') //Empresa inativa
                                throw new Exception("Empresa inativada");
                        } else {
                            foreach ($error as $erro) {
                                Log::channel('bling')->error("Company: ".$this->company->id." - ".$this->company->company_name.", (cod. ".$erro['cod'].") - ".$erro['msg']);
                                if ($erro['cod'] == "18")
                                    throw new Exception("Muitas conexoes");
                            }
                        }
                    }
                    $stop = true;
                }

                if (!$stop) {
                    Log::channel('bling')->info("Company: ".$this->company->id." - ".$this->company->company_name.", page: ".$page);
                    $requestConsulting = collect($data['pedidos'])->pluck('pedido.numero');
                    $requestExists = $requestExists->merge($requestConsulting);
                }
                $page++;
            }

            $serviceBling->processDataDelete($requestExists);

            $traffic->in_search = false;
            $traffic->last_search_at = Carbon::now();
            $traffic->save();

        } catch (Exception $exception) {
            $traffic->in_search = false;
            $traffic->save();
            Log::channel('bling')->error($exception->getMessage());
        }
    }

    public function failed($exception = null)
    {
        $traffic = $this->company->traffics_company->where('task', 'delete_request')->first();
        $traffic->in_search = false;
        $traffic->save();
        Log::channel('bling')->error($exception);
    }
}
